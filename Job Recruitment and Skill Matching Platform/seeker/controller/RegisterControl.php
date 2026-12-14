<?php
session_start();
require once "db.php";

function validateDegree($degree){

    if(degree)
    if($DegreeError!=""){
    $_SESSION["DegreeError"]=$DegreeError;
    $_SESSION["degree"]=$degree;
    $_SESSION["otherdeg"]=$otherdeg;
    header("Location:Register.php");
    exit;
}

if($degree=="Other"){
    $degree=$otherdeg;
}

}

$fname = $lname = $email = $phone = $place = $about = $degree = $otherdeg = $Institution = $PassingYear = $CGPA = $expr = $otherskills = $Username = $Password = $ConfirmPassword = "";
$skill = [];

$FnameError = $LnameError = $EmailError = $PhoneError = $LocError = $AboutError = $DegreeError = $InstitutionError = $PassingYearError = $CgpaError = $ExperienceError = $SkillError = $UsernameError = $PasswordError = $ConfirmPasswordError = "";

if(($_SERVER["REQUEST_METHOD"]?? "")=="POST")
    {
        $fname=trim($_POST["fname"]?? "");
        $lname=trim($_POST["lname"]?? "");
        $email=trim($_POST["email"]?? "");



    }
?>


