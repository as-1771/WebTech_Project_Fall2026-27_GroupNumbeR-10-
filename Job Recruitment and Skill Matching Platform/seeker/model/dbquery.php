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
    public function getSeeker($username)
    {
        $sql="SELECT * FROM seeker_usertb WHERE username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $result=$stmt->get_result();
        $seeker=$result->fetch_assoc();
        $stmt->close();

        return $seeker;
    }

    public function updateSeeker($fname, $lname, $phone, $place, $about, $degree, $institution, $passingyear, $cgpa, $expr, $skills, $username)
    {
        $sql="UPDATE seeker_usertb SET fname=?, lname=?, phone=?, location=?, about=?, degree=?, institution=?, passing_year=?, cgpa=?, experience=?, skills=? WHERE username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("sssssssidsss", $fname, $lname, $phone, $place, $about, $degree, $institution, $passingyear, $cgpa, $expr, $skills, $username);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }
    public function getJob($jobId)
    {
        $sql="SELECT * FROM recruiter_jobs WHERE id=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("i",$jobId);
        $stmt->execute();
        $result=$stmt->get_result();
        $job=$result->fetch_assoc();
        $stmt->close();

        return $job;
    }

    public function hasApplied($jobId, $username)
    {
        $sql="SELECT id FROM seeker_job_applications WHERE job_id=? AND seeker_username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("is",$jobId,$username);
        $stmt->execute();
        $stmt->store_result();
        $applied=$stmt->num_rows>0;
        $stmt->close();

        return $applied;
    }

    public function applyJob($jobId, $username)
    {
        $sql="INSERT INTO seeker_job_applications(job_id, seeker_username) VALUES (?, ?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("is",$jobId,$username);
        $success=$stmt->execute();
        $stmt->close();

        return $success;
    }
    public function getMyApplications($username)
    {
        $sql="SELECT * FROM seeker_job_applications WHERE seeker_username=? ORDER BY id DESC";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $result=$stmt->get_result();

        $apps=[];
        while($app=$result->fetch_assoc())
        {
            $apps[]=$app;
        }
        $stmt->close();

        return $apps;
    }

    public function isSaved($jobId, $username)
    {
        $sql="SELECT id FROM seeker_saved_jobs WHERE job_id=? AND seeker_username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("is",$jobId,$username);
        $stmt->execute();
        $stmt->store_result();
        $saved=$stmt->num_rows>0;
        $stmt->close();

        return $saved;
    }

    public function saveJob($jobId, $username)
    {
        $sql="INSERT INTO seeker_saved_jobs(job_id, seeker_username) VALUES (?, ?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("is",$jobId,$username);
        $success=$stmt->execute();
        $stmt->close();

        return $success;
    }

    public function unsaveJob($jobId, $username)
    {
        $sql="DELETE FROM seeker_saved_jobs WHERE job_id=? AND seeker_username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("is",$jobId,$username);
        $success=$stmt->execute();
        $stmt->close();

        return $success;
    }

    public function getSavedJobs($username)
    {
        $sql="SELECT * FROM seeker_saved_jobs WHERE seeker_username=? ORDER BY id DESC";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $result=$stmt->get_result();

        $saved=[];
        while($row=$result->fetch_assoc())
        {
            $saved[]=$row;
        }
        $stmt->close();

        return $saved;
    }

    public function updateResume($fileName, $username)
    {
        $sql="UPDATE seeker_usertb SET resume=? WHERE username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("ss",$fileName,$username);
        $success=$stmt->execute();
        $stmt->close();

        return $success;
    }

    public function updateSkills($skills, $username)
    {
        $sql="UPDATE seeker_usertb SET skills=? WHERE username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("ss",$skills,$username);
        $success=$stmt->execute();
        $stmt->close();

        return $success;
    }
}

  

?>