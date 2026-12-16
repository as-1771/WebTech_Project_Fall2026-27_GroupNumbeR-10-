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
        // admins table theke check
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->bind_param("s", $Username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            // jodi password hash kora thake taile password_verify, naile direct compare
            if (password_verify($Password, $row["password"]) || $Password == $row["password"]) {
                $_SESSION["admin"] = $Username;
                header("Location: Dashboard.php");
                exit();
            } else {
                $LoginError = "Wrong password!";
            }
        } else {
            $LoginError = "Admin not found!";
        }
    }
}
?>