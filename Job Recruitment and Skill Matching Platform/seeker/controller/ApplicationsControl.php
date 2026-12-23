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

// all applications of this seeker
$apps=$db->getMyApplications($username);

for($i=0; $i<count($apps); $i++)
{
    // the job of this application
    $apps[$i]["job"]=$db->getJob($apps[$i]["job_id"]);

    // colour of the status label
    $status=$apps[$i]["status"];

    if($status=="Rejected")
    {
        $apps[$i]["label"]="label-red";
    }
    else if($status=="Applied")
    {
        $apps[$i]["label"]="label-grey";
    }
    else if($status=="Under review")
    {
        $apps[$i]["label"]="label-blue";
    }
    else
    {
        $apps[$i]["label"]="label-green";
    }
}
?>