<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";

if(mysqli_query($conn, $sql)){
    echo "Registration successful! <a href='index.php'>Login</a>";
} else {
    echo mysqli_error($conn);
}
?>