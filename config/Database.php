<?php

class Database{
    protected $server_name = "localhost";
    protected $username = "root";
    protected $password = "";
    protected $db_name = "menaxhimi_produkteve";

    public $conn;

    public function __construct(){
        $this->conn = new mysqli($this->server_name,$this->username,$this->password,$this->db_name);

        if($this->conn->connect_error){
            die("Lidhja juaj me databaze deshtoi. Kjo eshte arsyeja: <br>".$this->conn->connect_error);
        }
    }
}