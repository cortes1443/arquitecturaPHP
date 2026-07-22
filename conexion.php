<?php
class Conexion {
    private $host = "localhost:3306";
    private $db_name = "arquitecturepage";
    private $user = "root";
    private $password = "root";
   private $conn;
   
   public function connect(){
    $this->conn = null;

    try{
    $this->conn = new \PDO("mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4", $this->user, $this->password);
    $this->conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    } catch(\PDOException $e){
        echo "Error de conexión: " . $e->getMessage();  

    }
    return $this->conn;
    }
   }
?>