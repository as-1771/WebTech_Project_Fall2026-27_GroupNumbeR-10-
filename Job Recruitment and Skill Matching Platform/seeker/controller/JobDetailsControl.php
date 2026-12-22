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

$ApplyMessage="";
$ApplyError="";

// which job? it comes from the link: job-details.php?id=12
$jobId=$_GET["id"] ?? "";

// seeker clicked "Apply now"
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $jobId=$_POST["job_id"] ?? "";

    if($db->hasApplied($jobId, $username))
    {
        $ApplyError="You already applied for this job";
    }
    else if($db->applyJob($jobId, $username))
    {
        $ApplyMessage="Application sent to the recruiter";
    }
    else
    {
        $ApplyError="Could not apply, please try again";
    }
}

// load the job
$job=$db->getJob($jobId);

if(!$job)
{
    header("Location: seeker-dashboard.php");
    exit();
}

$applied=$db->hasApplied($jobId, $username);

// skill match, same idea as the dashboard
$mySkills=strtolower($db->getSeekerSkills($username));
$jobSkills=explode(",", $job["skills"]);
$have=0;

foreach($jobSkills as $skill)
{
    if(str_contains($mySkills, strtolower(trim($skill))))
    {
        $have++;
    }
}

$match=round($have / count($jobSkills) * 100);
?>