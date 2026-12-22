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

// seeker clicked the x on a saved job
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $jobId=$_POST["job_id"] ?? "";
    $db->unsaveJob($jobId, $username);
}

$saved=$db->getSavedJobs($username);
$mySkills=strtolower($db->getSeekerSkills($username));

for($i=0; $i<count($saved); $i++)
{
    // the job of this saved row
    $saved[$i]["job"]=$db->getJob($saved[$i]["job_id"]);

    // match %
    $skills=explode(",", $saved[$i]["job"]["skills"]);
    $have=0;

    foreach($skills as $skill)
    {
        if(str_contains($mySkills, strtolower(trim($skill))))
        {
            $have++;
        }
    }

    $saved[$i]["match"]=round($have / count($skills) * 100);
}
?>