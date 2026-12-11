<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "admin_db";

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
        $sql = "SELECT id FROM admins WHERE Username = ? OR Email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    // Sir er ta te designation chilo, tor form e Gender ache tai designation er jaygay gender bosano
    public function createuser($name, $phone, $email, $gender, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (FullName, Phone, Email, Gender, Username, Password) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $phone, $email, $gender, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getUserByUsername($UserName)
    {
        $sql = "SELECT id, FullName, Phone, Email, Gender, Username FROM admins WHERE Username = ?";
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
        $sql = "SELECT id, FullName, Phone, Email, Gender, Username, Password FROM admins WHERE Username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["Password"]))
            {
                return $user;
            }
        return null;
    }
}
?>