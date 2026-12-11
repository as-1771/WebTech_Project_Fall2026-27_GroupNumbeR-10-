<?php
require_once __DIR__ . "/../Model/db.php";

function validateName($Name)
{
    if ($Name == "") {
        return "Name Required";
    }
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name)) {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validatePhone($Phone)
{
    if ($Phone == "") {
        return "Phone Number Required";
    }
    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone)) {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateEmail($Email)
{
    if ($Email == "") {
        return "Email Is Required";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a Valid Email Address";
    }
    return "";
}

function validateGender($Gender)
{
    if ($Gender == "") {
        return "Please select gender";
    }
    return "";
}

function validateUserName($UserName)
{
    if ($UserName == "") {
        return "Username Is Required";
    }
    if (!preg_match("/^[a-zA-Z0-9_]{4,15}$/", $UserName)) {
        return "Username Must be 4-15 characters (letters, numbers, underscore)";
    }
    return "";
}

function validatePassword($Password)
{
    if ($Password == "") {
        return "Password Is Required";
    }
    if (strlen($Password) < 8) {
        return "Password Must be at least 8 characters";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if ($ConfirmPassword == "") {
        return "Please confirm your password";
    }
    if ($ConfirmPassword !== $Password) {
        return "Passwords do not match";
    }
    return "";
}

// EI LINE GULA NA THAKLEI UNDEFINED VARIABLE ERROR ASBE
// POST na holeo jeno variable gula khali thake
$FullName = $Email = $Phone = $Gender = $Username = "";
$Password = $ConfirmPassword = "";
$NameError = $PhoneError = $EmailError = $GenderError = $UserError = $PassError = $ConfirmPassError = "";
$DBError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $FullName = trim($_POST["FullName"] ?? "");
    $Email = trim($_POST["AdminEmail"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Gender = $_POST["gender"] ?? "";
    $Username = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

    $NameError = validateName($FullName);
    $PhoneError = validatePhone($Phone);
    $EmailError = validateEmail($Email);
    $GenderError = validateGender($Gender);
    $UserError = validateUserName($Username);
    $PassError = validatePassword($Password);
    $ConfirmPassError = validateConfirmPassword($Password, $ConfirmPassword);

    if ($NameError == "" && $PhoneError == "" && $EmailError == "" && $GenderError == "" && $UserError == "" && $PassError == "" && $ConfirmPassError == "") {

        $db = new Database();

        if ($db->userExist($Username, $Email)) {
            $DBError = "Username or Email already exists!";
        } else {
            $success = $db->createuser($FullName, $Phone, $Email, $Gender, $Username, $Password);
            if ($success) {
                header("Location: Login.php");
                exit();
            } else {
                $DBError = "Registration Failed. Try again.";
            }
        }
    }
}
?>