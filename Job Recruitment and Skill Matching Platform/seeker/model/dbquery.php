<?php
require_once "config.php";

class DataBase()
{
   private $config;
   private $conn;

   public function __contruct()
   {
    $this->config=new config();
    $this->conn=$this->config->getConnection();
   }
    
}

  

?>