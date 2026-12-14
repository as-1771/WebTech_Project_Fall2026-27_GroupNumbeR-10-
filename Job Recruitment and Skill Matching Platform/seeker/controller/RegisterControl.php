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



$degree=$otherdeg="";
$DegreeError="";
if(($_SERVER["REQUEST_METHOD"] ?? "")=="POST"){
    $degree=trim($_POST("degree") ?? "");
    $DegreeError=validateDegree($degree);

}

?>


