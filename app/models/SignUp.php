<?php

    require_once 'config/dbconnection.php';
    
    // Model For Signup
    class SignUp{
   
        private $conn;

        //Calling database connectio from dbcoonnection.php
        public function __construct(){
            $this-> conn = Database::connection();
        }

        //Function create account
        public function create($username, $email, $password){
            $stmt = $this -> conn-> prepare('INSERT INTO `users`( `name`, `email`, `password`) VALUES(?,?,?)');
            $stmt-> bind_param("sss", $username, $email, $password);
            $result = $stmt-> execute();

            $stmt -> close();
            return $result;
        }
    }
?>