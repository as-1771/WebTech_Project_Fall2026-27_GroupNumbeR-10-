<?php
require_once __DIR__ . "/../model/dbquery.php";

session_start();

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

$username=$password=$message="";
$UsernameError=$PasswordError="";
$remember=false;

if(isset($_COOKIE["rem_user"]))
    {
        $username=$_COOKIE["rem_user"];
        $remember=true;
    }

if(($_SERVER["REQUEST_METHOD"]??"")=="POST")
 {
    $username=trim($_POST["username"]??"");
    $password=trim($_POST["password"]??"");
    $remember=isset($_POST["remember"]);
    $UsernameError=validateUsername($username);
    $PasswordError=validatePassword($password);

    if($UsernameError=="" && $PasswordError=="")
        {
            $db=new DataBase();
            $user=$db->LoginUser($username,$password);
            if($user)
            {
                session_regenerate_id(true);
                $_SESSION["loged_in"]=true;
                $_SESSION["username"]=$username;
                $message="Loged In Successfully";
                if($remember)
                {
                    setcookie("rem_user",$username,time()+(86400*30),"/");
                }
                else{
                    setcookie("rem_user","",time()-(86400*30),"/");
                }
                header("Location: seeker-dashboard.php");
                exit();
            }
            else{
                $UsernameError="Invalid Username";
                $PasswordError="Invalid Password";
            }
        }
 }
?>