<?php
session_start();

if (!isset($_SESSION["admin_username"])) {
    header("Location: ../View/Page/Login.php");
    exit();
}

require_once __DIR__ . "/../Model/db.php";

$database = new Database();

if (isset($_POST["remove_user"])) {
    if ($_POST["remove_role"] == "Job Seeker") {
        $database->deleteSeeker($_POST["remove_id"]);
    } else if ($_POST["remove_role"] == "Employer") {
        $database->deleteRecruiter($_POST["remove_id"], $_POST["remove_username"]);
    }
    header("Location: Dashboard.php");
    exit();
}

if (isset($_POST["remove_job"])) {
    $database->deleteJob($_POST["remove_job_id"]);
    header("Location: Dashboard.php");
    exit();
}

if (isset($_POST["update_profile"])) {
    $database->updateAdminProfile($_POST["old_username"], $_POST["profileFullName"], $_POST["profilePhone"], $_POST["profileEmail"], $_POST["profileGender"], $_POST["profileUsername"], $_POST["profilePassword"]);
    $_SESSION["admin_username"] = $_POST["profileUsername"];
    header("Location: Dashboard.php");
    exit();
}

$total_admin_count = $database->getTotalCount("admin_users");
$total_recruiter_count = $database->getTotalCount("recruiter_users");
$total_job_count = $database->getTotalCount("recruiter_jobs");
$total_seeker_count = $database->getTotalCount("seeker_usertb");
$total_user_count = $total_recruiter_count + $total_seeker_count;

$all_jobs = $database->getAllJobs();
$all_users = array();

foreach ($database->getAllSeekers() as $seeker) {
    $all_users[] = array(
        "id" => $seeker["id"],
        "username" => "",
        "role" => "Job Seeker",
        "name" => $seeker["fname"] . " " . $seeker["lname"],
        "email" => $seeker["email"],
        "phone" => $seeker["phone"],
        "location" => $seeker["location"],
        "about" => $seeker["about"],
        "degree" => $seeker["degree"],
        "institution" => $seeker["institution"],
        "passing_year" => $seeker["passing_year"],
        "cgpa" => $seeker["cgpa"],
        "experience" => $seeker["experience"],
        "skills" => $seeker["skills"],
        "created_at" => $seeker["created_at"]
    );
}

foreach ($database->getAllRecruiters() as $recruiter) {
    $all_users[] = array(
        "id" => $recruiter["id"],
        "username" => $recruiter["username"],
        "role" => "Employer",
        "name" => $recruiter["name"],
        "email" => $recruiter["email"],
        "phone" => $recruiter["phone"],
        "designation" => $recruiter["designation"]
    );
}

$admin_profile = $database->getUserByUsername($_SESSION["admin_username"]);
?>