<?php
// পোর্ট নম্বরসহ সঠিক কানেকশন কোড
$conn = mysqli_connect("localhost:8000", "root", "", "users_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>