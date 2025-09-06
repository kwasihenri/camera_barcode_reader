<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "erptestdb";

    $conn = mysqli_connect($host,$user,$pass,$dbname);
    if(!$conn){
        die("unable to connect db: ".mysqli_connect_error());
    }

?>