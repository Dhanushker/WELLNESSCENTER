<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
$role = $_POST['role'];
$pic = null;

if (isset($_FILES['pic']) && $_FILES['pic']['tmp_name']) {
    $pic = file_get_contents($_FILES['pic']['tmp_name']);
}

$stmt = $conn->prepare("INSERT INTO users (name, email, pass, role, pic) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $pass, $role, $pic);

if ($stmt->execute()) {
    echo "✅ Registered Successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
