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

// seeker skills, e.g. "html, css, code"
$mySkills=strtolower($db->getSeekerSkills($username));

$best=null;

for($i=0; $i<count($jobs); $i++)
{
    $jobSkills=explode(",", $jobs[$i]["skills"]);
    $have=0;

    foreach($jobSkills as $skill)
    {
        if(str_contains($mySkills, strtolower(trim($skill))))
        {
            $have++;
        }
    }

    $jobs[$i]["match"]=round($have / count($jobSkills) * 100);

    if($best==null || $jobs[$i]["match"] > $best["match"])
    {
        $best=$jobs[$i];
    }
}
?>