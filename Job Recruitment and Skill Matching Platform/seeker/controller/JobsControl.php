<?php
require_once __DIR__ . "/../model/dbquery.php";

session_start();

if(!isset($_SESSION["loged_in"]))
{
    header("Location: Login.php");
    exit();
}

$username=$_SESSION["username"];

$db=new DataBase();
$jobs=$db->getAllJobs();
$mySkills=strtolower($db->getSeekerSkills($username));

// match % of every job
for($i=0; $i<count($jobs); $i++)
{
    $skills=explode(",", $jobs[$i]["skills"]);
    $have=0;

    foreach($skills as $skill)
    {
        if(str_contains($mySkills, strtolower(trim($skill))))
        {
            $have++;
        }
    }

    $jobs[$i]["match"]=round($have / count($skills) * 100);
}
?>