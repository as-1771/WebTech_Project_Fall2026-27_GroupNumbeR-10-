<?php
class DataBase{
    private $host="localhost";
    private $user="root";
    private $password="";
    private $database="jrsdb";
    private $conn;
    public function _construct(){
        this->conn=new mysqli($this->host,$this->user,$this->password,$this->database);
        if($this->conn->connect_error)
            {
                die("Connection Failed".$this->conn->connect_error);
            }
            $this->conn->set_charset("utf8mb4");



    }

    public function getConnection(){
        return $this->conn;
    }
    public function _destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

}


?>