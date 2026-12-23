<?php
require_once __DIR__ . "/../model/dbquery.php";

session_start();

// only for logged in seekers
if(!isset($_SESSION["loged_in"]))
{
    echo "login";
    exit();
}

$username=$_SESSION["username"];
$jobId=$_POST["job_id"] ?? "";

$db=new DataBase();

// saved already -> remove it, not saved -> save it
if($db->isSaved($jobId, $username))
{
    $db->unsaveJob($jobId, $username);
    echo "removed";
}
else
{
    $db->saveJob($jobId, $username);
    echo "saved";
}
?>