<?php
$host = "localhost";
$user = "root"; // default in XAMPP
$pass = "";     // default is empty
$dbname = "greenlife";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
