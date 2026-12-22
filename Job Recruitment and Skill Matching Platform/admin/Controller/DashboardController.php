<?php
session_start();

if (!isset($_SESSION["admin_username"])) {
    header("Location: ../View/Page/Login.php");
    exit();
}

require_once __DIR__ . "/../Model/db.php";

$database = new Database();

if (isset($_POST["remove_user"])) {
    $remove_id = $_POST["remove_id"];
    $remove_role = $_POST["remove_role"];
    $remove_username = $_POST["remove_username"];

    if ($remove_role == "Job Seeker") {
        $database->deleteSeeker($remove_id);
    } else if ($remove_role == "Employer") {
        $database->deleteRecruiter($remove_id, $remove_username);
    }

    header("Location: Dashboard.php");
    exit();
}

if (isset($_POST["remove_job"])) {
    $remove_job_id = $_POST["remove_job_id"];
    $database->deleteJob($remove_job_id);
    header("Location: Dashboard.php");
    exit();
}

$total_admin_count = $database->getTotalCount("admin_users");
$total_recruiter_count = $database->getTotalCount("recruiter_users");
$total_job_count = $database->getTotalCount("recruiter_jobs");
$total_seeker_count = $database->getTotalCount("seeker_usertb");
$total_user_count = $total_recruiter_count + $total_seeker_count;

$all_seekers = $database->getAllSeekers();
$all_recruiters = $database->getAllRecruiters();
$all_jobs = $database->getAllJobs();

$all_users = array();

foreach ($all_seekers as $seeker) {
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

foreach ($all_recruiters as $recruiter) {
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

$admin_profile = null;
if (isset($_SESSION["admin_username"])) {
    $admin_profile = $database->getUserByUsername($_SESSION["admin_username"]);
}

if (isset($_POST["update_profile"])) {
    $old_username = $_POST["old_username"];
    $profile_full_name = $_POST["profileFullName"];
    $profile_email = $_POST["profileEmail"];
    $profile_phone = $_POST["profilePhone"];
    $profile_gender = $_POST["profileGender"];
    $profile_username = $_POST["profileUsername"];
    $profile_password = $_POST["profilePassword"];

    $database->updateAdminProfile($old_username, $profile_full_name, $profile_phone, $profile_email, $profile_gender, $profile_username, $profile_password);

    $_SESSION["admin_username"] = $profile_username;
    header("Location: Dashboard.php");
    exit();
}
?>