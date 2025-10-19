<?php
$host = "localhost";
$user = "root";   // default for XAMPP
$pass = "";
$dbname = "crud_demo";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
