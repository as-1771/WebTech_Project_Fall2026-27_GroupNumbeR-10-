<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

$database = new Database();

$total_admin_count = $database->getTotalCount("admin_users");
$total_recruiter_count = $database->getTotalCount("recruiter_users");
$total_job_count = $database->getTotalCount("recruiter_jobs");
$total_seeker_count = $database->getTotalCount("seeker_usertb");
$total_user_count = $total_recruiter_count + $total_seeker_count;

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