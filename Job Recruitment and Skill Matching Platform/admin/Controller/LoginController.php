<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

$Username = "";
$UserError = "";
$PassError = "";
$LoginError = "";
$RememberChecked = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Username = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $RememberChecked = isset($_POST["RememberMe"]);

    if ($Username == "") {
        $UserError = "Username Required";
    }
    if ($Password == "") {
        $PassError = "Password Required";
    }

    if ($UserError == "" && $PassError == "") {
        $db = new Database();
        $user = $db->loginUser($Username, $Password);

        if ($user) {
            $_SESSION["admin_username"] = $user["username"];
            header("Location: Dashboard.php");
            exit();
        } else {
            $LoginError = "Invalid username or password!";
        }
    }
}