<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "users_db"; // আপনার স্ক্রিনশট অনুযায়ী নাম

$conn = mysqli_connect($host, $user, $pass, $db_name);

if(!$conn){
    die("Database not connected: " . mysqli_connect_error());
}
?>