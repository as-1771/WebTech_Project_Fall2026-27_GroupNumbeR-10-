<?php
require_once "db.php";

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

function validateEmail($email)
{
    if(!preg_match("/^[a-zA-Z0-9._+-]+@([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/", $email))
        {
            return "Enter a valid email (e.g. name@example.com)";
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

function validateSkill($skill, $otherskills)
{
    if(empty($skill))
        {
            return "Select at least one skill";
        }
    if(in_array("Others", $skill) && !preg_match("/^[a-zA-Z][a-zA-Z0-9 ,.+#-]{0,49}$/", $otherskills))
        {
            return "Enter a valid skill";
        }
    return "";
}

function validateUsername($username)
{
    if(!preg_match("/^[a-zA-Z][a-zA-Z0-9_]{3,19}$/", $username))
        {
            return "Username must contain 4-20 letters, numbers or underscores";
        }
    return "";
}

function validatePassword($password)
{
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z0-9]).{8,}$/", $password))
        {
            return "Password needs 8+ characters with uppercase, lowercase, number and symbol";
        }
    return "";
}

function validateConfirmPassword($password, $confirmpass)
{
    if($password !== $confirmpass)
        {
            return "Passwords do not match";
        }
    return "";
}

$fname = $lname = $email = $phone = $place = $about = $degree = $otherdeg = $institution = $passingyear = $cgpa = $expr = $otherskills = $username = $password = $confirmpass = "";
$skill = [];

$FnameError = $LnameError = $EmailError = $PhoneError = $LocError = $AboutError = $DegreeError = $InstitutionError = $PassingYearError = $CgpaError = $ExperienceError = $SkillError = $UsernameError = $PasswordError = $ConfirmPasswordError = "";
$RegisterError="";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $fname = trim($_POST["fname"] ?? "");
        $lname = trim($_POST["lname"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $place = $_POST["place"] ?? "";
        $about = trim($_POST["about"] ?? "");
        $degree = $_POST["degree"] ?? "";
        $otherdeg = trim($_POST["otherdeg"] ?? "");
        $institution = trim($_POST["institution"] ?? "");
        $passingyear = trim($_POST["passingyear"] ?? "");
        $cgpa = trim($_POST["cgpa"] ?? "");
        $expr = $_POST["expr"] ?? "";
        $skill = $_POST["skill"] ?? [];
        $otherskills = trim($_POST["otherskills"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirmpass = $_POST["confirmpass"] ?? "";

        $FnameError = validateFname($fname);
        $LnameError = validateLname($lname);
        $EmailError = validateEmail($email);
        $PhoneError = validatePhone($phone);
        $LocError = validateLocation($place);
        $AboutError = validateAbout($about);
        $DegreeError = validateDegree($degree, $otherdeg);
        $InstitutionError = validateInstitution($institution);
        $PassingYearError = validatePassingYear($passingyear);
        $CgpaError = validateCgpa($cgpa);
        $ExperienceError = validateExperience($expr);
        $SkillError = validateSkill($skill, $otherskills);
        $UsernameError = validateUsername($username);
        $PasswordError = validatePassword($password);
        $ConfirmPasswordError = validateConfirmPassword($password, $confirmpass);

        if($FnameError == "" && $LnameError == "" && $EmailError == "" && $PhoneError == "" && $LocError == "" && $AboutError == "" && $DegreeError == "" && $InstitutionError == "" && $PassingYearError == "" && $CgpaError == "" && $ExperienceError == "" && $SkillError == "" && $UsernameError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
        {
            if($degree == "Other")
            {
                $degree = $otherdeg;
            }

            if(in_array("Others", $skill))
            {
                $skill[array_search("Others", $skill)] = $otherskills;
            }
            $skills = implode(", ", $skill);

            // database insert goes here
             $db=new DataBase();
            if($db->UserExist($username, $email)) 
                {
                    $UserNameError="User Already Exist";
                }
            else if($db->CreateUser($fname, $lname, $email, $phone, $place, $about, $degree, $institution, $passingyear, $cgpa, $expr, $skills, $username, $password))
                {
                    header("Location:login.html");
                    exit();
                }
            else{
                $RegisterError="Registration Failed, Please try again!!!";
                
            }

            header("Location: ../login.html");
            exit;
        }
    }
?>