<?php
require_once __DIR__ . "/../model/dbquery.php";

session_start();

if(!isset($_SESSION["loged_in"]))
{
    header("Location: Login.php");
    exit();
}

$username=$_SESSION["username"];
$db=new DataBase();

$ResumeError="";
$ResumeMessage="";

// folder where the PDF files are kept: seeker/uploads
$uploadFolder=__DIR__ . "/../uploads/";
if(!is_dir($uploadFolder))
{
    mkdir($uploadFolder);
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    // "Upload" button
    if(isset($_POST["upload"]))
    {
        $file=$_FILES["resume"];
        $type=strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        if($file["error"]!=0)
        {
            $ResumeError="Please choose a PDF file";
        }
        else if($type!="pdf")
        {
            $ResumeError="Only PDF files are allowed";
        }
        else if($file["size"] > 5*1024*1024)
        {
            $ResumeError="PDF must be 5 MB or less";
        }
        else
        {
            $fileName=$username . "_resume.pdf";
            move_uploaded_file($file["tmp_name"], $uploadFolder . $fileName);
            $db->updateResume($fileName, $username);
            $ResumeMessage="Resume uploaded";
        }
    }

    // "Save to profile" button
    if(isset($_POST["saveskills"]))
    {
        $skills=trim($_POST["skills"] ?? "");

        if($skills=="")
        {
            $ResumeError="Keep at least one skill";
        }
        else
        {
            $db->updateSkills($skills, $username);
            $ResumeMessage="Skills saved to your profile";
        }
    }
}

// load the seeker: skills and resume come from seeker_usertb
$seeker=$db->getSeeker($username);
$skillList=explode(",", $seeker["skills"]);
$resume=$seeker["resume"];
?>