<?php
require_once __DIR__ . "/../model/dbquery.php";

session_start();

if(!isset($_SESSION["loged_in"]))
{
    header("Location: Login.php");
    exit();
}

function validateFname($fname)
{
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{1,29}$/", $fname))
        {
            return "First Name must contain only letters, spaces or dots (2-30 characters)";
        }
    return "";
}

function validateLname($lname)
{
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{1,29}$/", $lname))
        {
            return "Last Name must contain only letters, spaces or dots (2-30 characters)";
        }
    return "";
}

function validatePhone($phone)
{
    if(!preg_match("/^01[3-9]\d{8}$/", $phone))
        {
            return "Enter a valid phone number (e.g. 01712345678)";
        }
    return "";
}

function validateLocation($place)
{
    if($place == "")
        {
            return "Select a location";
        }
    return "";
}

function validateAbout($about)
{
    if(!preg_match("/^.{10,500}$/s", $about))
        {
            return "About must be 10-500 characters";
        }
    return "";
}

function validateDegree($degree, $otherdeg)
{
    if($degree == "")
        {
            return "Select a degree";
        }
    if($degree == "Other" && !preg_match("/^[a-zA-Z][a-zA-Z .]{1,49}$/", $otherdeg))
        {
            return "Enter a valid degree name";
        }
    return "";
}

function validateInstitution($institution)
{
    if(!preg_match("/^[a-zA-Z][a-zA-Z .,'()&-]{2,99}$/", $institution))
        {
            return "Enter a valid institution name";
        }
    return "";
}

function validatePassingYear($passingyear)
{
    if(!preg_match("/^\d{4}$/", $passingyear) || $passingyear < 1980 || $passingyear > date("Y"))
        {
            return "Enter a valid passing year";
        }
    return "";
}

function validateCgpa($cgpa)
{
    if(!preg_match("/^(?:[0-3](?:\.\d{1,2})?|4(?:\.0{1,2})?)$/", $cgpa))
        {
            return "Enter a valid CGPA (0.00 - 4.00)";
        }
    return "";
}

function validateExperience($expr)
{
    if($expr == "")
        {
            return "Select your experience";
        }
    return "";
}

function validateSkills($skills)
{
    if(!preg_match("/^[a-zA-Z][a-zA-Z0-9 ,.+#-]{0,254}$/", $skills))
        {
            return "Enter your skills separated by commas (e.g. HTML, CSS, SQL)";
        }
    return "";
}



$FnameError = $LnameError = $PhoneError = $LocError = $AboutError = $DegreeError = $InstitutionError = $PassingYearError = $CgpaError = $ExperienceError = $SkillError = "";
$ProfileError = "";
$ProfileSuccess = "";
$username=$_SESSION["username"];
$db=new DataBase();

// load the seeker data from the database
$seeker=$db->getSeeker($username);

$fname = $seeker["fname"];
$lname = $seeker["lname"];
$email = $seeker["email"];
$phone = $seeker["phone"];
$place = $seeker["location"];
$about = $seeker["about"];
$degree = $seeker["degree"];
$otherdeg = "";
$institution = $seeker["institution"];
$passingyear = $seeker["passing_year"];
$cgpa = $seeker["cgpa"];
$expr = $seeker["experience"];
$skills = $seeker["skills"];

// a degree that is not in the list was typed in "Other"
if($degree!="BSc in CSE" && $degree!="BSc in SWE" && $degree!="BSc in EEE" && $degree!="BBA")
{
    $otherdeg = $degree;
    $degree = "Other";
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $fname = trim($_POST["fname"] ?? "");
        $lname = trim($_POST["lname"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $place = $_POST["place"] ?? "";
        $about = trim($_POST["about"] ?? "");
        $degree = $_POST["degree"] ?? "";
        $otherdeg = trim($_POST["otherdeg"] ?? "");
        $institution = trim($_POST["institution"] ?? "");
        $passingyear = trim($_POST["passingyear"] ?? "");
        $cgpa = trim($_POST["cgpa"] ?? "");
        $expr = $_POST["expr"] ?? "";
        $skills = trim($_POST["skills"] ?? "");

        $FnameError = validateFname($fname);
        $LnameError = validateLname($lname);
        $PhoneError = validatePhone($phone);
        $LocError = validateLocation($place);
        $AboutError = validateAbout($about);
        $DegreeError = validateDegree($degree, $otherdeg);
        $InstitutionError = validateInstitution($institution);
        $PassingYearError = validatePassingYear($passingyear);
        $CgpaError = validateCgpa($cgpa);
        $ExperienceError = validateExperience($expr);
        $SkillError = validateSkills($skills);

        if($FnameError == "" && $LnameError == "" && $PhoneError == "" && $LocError == "" && $AboutError == "" && $DegreeError == "" && $InstitutionError == "" && $PassingYearError == "" && $CgpaError == "" && $ExperienceError == "" && $SkillError == "")
        {
            $saveDegree = $degree;
            if($degree == "Other")
            {
                $saveDegree = $otherdeg;
            }

            if($db->updateSeeker($fname, $lname, $phone, $place, $about, $saveDegree, $institution, $passingyear, $cgpa, $expr, $skills, $username))
            {
                $ProfileSuccess = "Profile saved";
            }
            else
            {
                $ProfileError = "Profile could not be saved, please try again";
            }
        }
    }
?>