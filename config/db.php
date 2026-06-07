<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "food_ordering";

$conn = mysqli_connect($host,$user,$pass,$dbname);

if(!$conn){
    die("Connection Failed");
}

?>