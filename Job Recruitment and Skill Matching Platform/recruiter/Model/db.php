<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    // TOR DB ER NAM EKHANE BOSAO - sir er ta chilo "section_t"
    private $dbname = "jrsdb";

    private $conn;
    public function __construct()
    {
       $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
       if($this->conn->connect_error)
        {
            die("database connection failed" .$this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }
    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    public function userExist($username, $email)
    {
        $sql = "SELECT id  FROM recruiter_users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    // Sir er ta te designation chilo na, tor form e ache tai 1 ta param barano
    public function createuser($name, $phone, $email, $designation, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO recruiter_users (name, phone, email, designation, username, password) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $phone, $email, $designation, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }


    public function getUserByUsername($UserName)
    {
        $sql = "SELECT id, name, phone, email, designation, username FROM recruiter_users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, name, phone, email, designation, username, password FROM recruiter_users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s",$UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["password"]))
            {
                return $user;
            }
        return null;
    }

    public function createJob($username, $title, $location, $salary, $vacancy, $experience, $jobType, $deadline, $skills, $description)
    {
        $sql = "INSERT INTO recruiter_jobs (username, title, location, salary, vacancy, experience, job_type, deadline, skills, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssisssss", $username, $title, $location, $salary, $vacancy, $experience, $jobType, $deadline, $skills, $description);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getJobsByUsername($username)
    {
        $sql = "SELECT id, title, location, salary, vacancy, experience, job_type AS jobType, deadline, skills, description FROM recruiter_jobs WHERE username = ? ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobs = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $jobs;
    }
    public function updateJob($id, $username, $title, $location, $salary, $vacancy, $experience, $jobType, $deadline, $skills, $description)
    {
        $sql = "UPDATE recruiter_jobs SET title = ?, location = ?, salary = ?, vacancy = ?, experience = ?, job_type = ?, deadline = ?, skills = ?, description = ? WHERE id = ? AND username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssisssssis", $title, $location, $salary, $vacancy, $experience, $jobType, $deadline, $skills, $description, $id, $username);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteJob($id, $username)
    {
        $sql = "DELETE FROM recruiter_jobs WHERE id = ? AND username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $id, $username);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    public function updateUser($username, $name, $phone, $email, $designation, $newUsername, $password)
    {
        if($password != "")
            {
                $hashpassword = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE recruiter_users SET name = ?, phone = ?, email = ?, designation = ?, username = ?, password = ? WHERE username = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("sssssss", $name, $phone, $email, $designation, $newUsername, $hashpassword, $username);
            }
        else
            {
                $sql = "UPDATE recruiter_users SET name = ?, phone = ?, email = ?, designation = ?, username = ? WHERE username = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ssssss", $name, $phone, $email, $designation, $newUsername, $username);
            }
        $success = $stmt->execute();
        $stmt->close();
        if($success && $newUsername != $username)
            {
                $sql = "UPDATE recruiter_jobs SET username = ? WHERE username = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ss", $newUsername, $username);
                $stmt->execute();
                $stmt->close();
            }
        return $success;
    }
}
?>
