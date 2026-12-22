<?php
require_once __DIR__ . "/Config.php";

class DataBase
{
   private $config;
   private $conn;

   public function __construct()
   {
    $this->config=new Config();
    $this->conn=$this->config->getConnection();
   }

   public function UserExist($username,$email)
   {
    $sql="SELECT id FROM seeker_usertb WHERE username=? OR email=?";
    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param("ss",$username,$email);
    $stmt->execute();
    $stmt->store_result();
    $exist=$stmt->num_rows>0;
    $stmt->close();

    return $exist;

   }

    public function createuser($fname, $lname, $email, $phone, $place, $about,$degree, $institution, $passingyear, $cgpa,$expr, $skills, $username, $password) 
    {
        $hashedPassword=password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO seeker_usertb(fname, lname, email, phone, location, about, degree, institution,passing_year, cgpa, experience, skills, username, password)VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("ssssssssidssss",$fname, $lname, $email, $phone, $place, $about, $degree, $institution, $passingyear, $cgpa, $expr, $skills, $username, $hashedPassword);
        $success=$stmt->execute();
        $stmt->close();
        return $success;

    }
    public function LoginUser($username,$password)
    {
        $sql="SELECT id,username, password FROM seeker_usertb WHERE username = ?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $result=$stmt->get_result();
        $user=$result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($password,$user["password"]))
            {
                return $user;
            }
        return null;
    }


     public function getAllJobs()
    {
        $sql="SELECT * FROM recruiter_jobs ORDER BY id DESC";
        $result=$this->conn->query($sql);

        $jobs=[];
        while($job=$result->fetch_assoc())
        {
            $jobs[]=$job;
        }

        return $jobs;
    }
    public function getSeekerSkills($username)
    {
        $sql="SELECT skills FROM seeker_usertb WHERE username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $result=$stmt->get_result();
        $row=$result->fetch_assoc();
        $stmt->close();

        if($row)
        {
            return $row["skills"];
        }
        return "";
    }
}

  

?>