
<?php

    class Database {
        static public function connection(){
            $conn = new mysqli('localhost','root','','php_ajax_pizza_project');
            return $conn;
        }
    }

?>