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

$fname = $lname = $email = $phone = $place = $about = $degree = $otherdeg = $institution = $passingyear = $cgpa = $expr = $otherskills = $username = $password = $confirmpass = "";
$skill = [];

$FnameError = $LnameError = $EmailError = $PhoneError = $LocError = $AboutError = $DegreeError = $InstitutionError = $PassingYearError = $CgpaError = $ExperienceError = $SkillError = $UsernameError = $PasswordError = $ConfirmPasswordError = "";


if(($_SERVER["REQUEST_METHOD"]?? "")=="POST")
    {
        $fname=trim($_POST["fname"]?? "");
        $lname=trim($_POST["lname"]?? "");
        $email=trim($_POST["email"]?? "");
        $phone=trim($_POST["phone"]?? "");
        $place=$_POST["place"]?? "";
        $about=trim($_POST["about"]?? "");
        $degree=$_POST["degree"]?? "";
        $otherdeg=trim($_POST["otherdeg"]?? "");
        $institution=trim($_POST["institution"]?? "");
        $passingyear=trim($_POST["passingyear"]?? "");
        $cgpa=trim($_POST["cgpa"]?? "");
        $expr=$_POST["expr"]?? "";
        $skill=$_POST["skill"]?? [];
        $otherskills=trim($_POST["otherskills"]?? "");
        $username=trim($_POST["username"]?? "");
        $password=$_POST["password"]?? "";
        $confirmpass=$_POST["confirmpass"]?? "";





    }
?>


