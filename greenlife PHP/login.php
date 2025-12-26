<?php
include "db.php";

$email = $_POST['email'];
$pass = $_POST['pass'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($pass, $user['pass'])) {
    echo json_encode($user); // send full user data to JS
} else {
    echo "❌ Invalid Credentials!";
}

$stmt->close();
$conn->close();
?>
