<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

$Username = "";
$UserError = "";
$PassError = "";
$LoginError = "";
$RememberChecked = false;

if (isset($_COOKIE["remember_user"])) {
    $Username = $_COOKIE["remember_user"];
    $RememberChecked = true;
}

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

            if ($RememberChecked) {
                setcookie("remember_user", $user["username"], time() + (86400 * 30), "/");
            } else {
                setcookie("remember_user", "", time() - 3600, "/");
            }

            header("Location: Dashboard.php");
            exit();
        } else {
            $LoginError = "Invalid username or password!";
        }
    }
}
?>