<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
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
        $sql = "SELECT id FROM admin_users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createuser($name, $phone, $email, $gender, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admin_users (full_name, phone, email, gender, username, password) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $phone, $email, $gender, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getUserByUsername($UserName)
    {
        $sql = "SELECT id, full_name, phone, email, gender, username FROM admin_users WHERE username = ?";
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
        $sql = "SELECT id, full_name, phone, email, gender, username, password FROM admin_users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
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

    public function getTotalCount($table_name)
    {
        $sql = "SELECT COUNT(*) AS total_count FROM $table_name";
        $result = $this->conn->query($sql);
        $row = $result->fetch_assoc();
        return $row["total_count"];
    }

    public function getAllSeekers()
    {
        $sql = "SELECT id, fname, lname, email, phone, location, about, degree, institution, passing_year, cgpa, experience, skills, created_at FROM seeker_usertb ORDER BY id ASC";
        $result = $this->conn->query($sql);
        $users = array();
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function getAllRecruiters()
    {
        $sql = "SELECT id, name, phone, email, designation, username FROM recruiter_users ORDER BY id ASC";
        $result = $this->conn->query($sql);
        $users = array();
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function deleteSeeker($id)
    {
        $sql = "DELETE FROM seeker_usertb WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteRecruiter($id, $username)
    {
        $sql = "DELETE FROM recruiter_jobs WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->close();

        $sql = "DELETE FROM recruiter_users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getAllJobs()
    {
        $sql = "SELECT id, username, title, location, salary, vacancy, experience, job_type, deadline, skills, description FROM recruiter_jobs ORDER BY id ASC";
        $result = $this->conn->query($sql);
        $jobs = array();
        while ($row = $result->fetch_assoc()) {
            $jobs[] = $row;
        }
        return $jobs;
    }

    public function deleteJob($id)
    {
        $sql = "DELETE FROM recruiter_jobs WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function updateAdminProfile($old_username, $name, $phone, $email, $gender, $username, $password)
    {
        if ($password == "") {
            $sql = "UPDATE admin_users SET full_name = ?, phone = ?, email = ?, gender = ?, username = ? WHERE username = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssss", $name, $phone, $email, $gender, $username, $old_username);
        } else {
            $hashpassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE admin_users SET full_name = ?, phone = ?, email = ?, gender = ?, username = ?, password = ? WHERE username = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssss", $name, $phone, $email, $gender, $username, $hashpassword, $old_username);
        }
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
}
?>