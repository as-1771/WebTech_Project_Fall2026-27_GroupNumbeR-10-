<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] !== true)
    {
        header("Location: Login.php");
        exit();
    }

$loggedInUser = $_SESSION["username"] ?? "Recruiter";

// FIX: Profile er data localStorage theke na, DB theke anbo
$profileData = [
    "fullName" => "",
    "email" => "",
    "phone" => "",
    "designation" => "",
    "username" => $loggedInUser,
    "password" => ""
];
try {
    $db = new Database();
    $row = $db->getUserByUsername($loggedInUser);
    if ($row) {
        $profileData["fullName"] = $row["name"] ?? "";
        $profileData["email"] = $row["email"] ?? "";
        $profileData["phone"] = $row["phone"] ?? "";
        $profileData["designation"] = $row["designation"] ?? "";
        $profileData["username"] = $row["username"] ?? $loggedInUser;
    }
} catch (Throwable $e) { /* DB theke na pele khali thakbe */ }

$jobMessage = $_SESSION["jobMessage"] ?? "";
unset($_SESSION["jobMessage"]);
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["postJob"]) && trim($_POST["jobTitle"] ?? "") != "")
    {
        $db = new Database();
        $jobId = (int)($_POST["jobId"] ?? 0);
        if($jobId > 0)
            {
                $success = $db->updateJob($jobId, $loggedInUser, trim($_POST["jobTitle"]), trim($_POST["jobLocation"] ?? ""), trim($_POST["jobSalary"] ?? ""), (int)($_POST["jobVacancy"] ?? 0), trim($_POST["jobExperience"] ?? ""), trim($_POST["jobType"] ?? ""), trim($_POST["jobDeadline"] ?? ""), trim($_POST["jobSkills"] ?? ""), trim($_POST["jobDescription"] ?? ""));
                $_SESSION["jobMessage"] = $success ? "Job Edited Successfully" : "Job Edit Failed, try again";
            }
        else
            {
                $success = $db->createJob($loggedInUser, trim($_POST["jobTitle"]), trim($_POST["jobLocation"] ?? ""), trim($_POST["jobSalary"] ?? ""), (int)($_POST["jobVacancy"] ?? 0), trim($_POST["jobExperience"] ?? ""), trim($_POST["jobType"] ?? ""), trim($_POST["jobDeadline"] ?? ""), trim($_POST["jobSkills"] ?? ""), trim($_POST["jobDescription"] ?? ""));
                $_SESSION["jobMessage"] = $success ? "Job Posted Successfully" : "Job Post Failed, try again";
            }
        if(isset($_POST["ajax"])) { echo $_SESSION["jobMessage"]; unset($_SESSION["jobMessage"]); exit(); }
        header("Location: RecruiterDashboard.php");
        exit();
    }
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["deleteJob"]))
    {
        $db = new Database();
        $success = $db->deleteJob((int)$_POST["deleteJob"], $loggedInUser);
        $_SESSION["jobMessage"] = $success ? "Job Deleted Successfully" : "Job Delete Failed, try again";
        if(isset($_POST["ajax"])) { echo $_SESSION["jobMessage"]; unset($_SESSION["jobMessage"]); exit(); }
        header("Location: RecruiterDashboard.php");
        exit();
    }
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["updateProfile"]))
    {
        $db = new Database();
        $newUsername = trim($_POST["username"] ?? $loggedInUser);
        $success = $db->updateUser($loggedInUser, trim($_POST["fullName"] ?? ""), trim($_POST["phone"] ?? ""), trim($_POST["email"] ?? ""), trim($_POST["designation"] ?? ""), $newUsername, trim($_POST["password"] ?? ""));
        if($success) { $_SESSION["username"] = $newUsername; }
        echo $success ? "PROFILE UPDATED" : "PROFILE UPDATE FAILED";
        exit();
    }
$serverJobs = [];
try { $db = new Database(); $serverJobs = $db->getJobsByUsername($loggedInUser); } catch (Throwable $e) { if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["updateProfile"]))
    {
        $db = new Database();
        $newUsername = trim($_POST["username"] ?? $loggedInUser);
        $success = $db->updateUser($loggedInUser, trim($_POST["fullName"] ?? ""), trim($_POST["phone"] ?? ""), trim($_POST["email"] ?? ""), trim($_POST["designation"] ?? ""), $newUsername, trim($_POST["password"] ?? ""));
        if($success) { $_SESSION["username"] = $newUsername; }
        echo $success ? "PROFILE UPDATED" : "PROFILE UPDATE FAILED";
        exit();
    }
$serverJobs = []; }
?>
