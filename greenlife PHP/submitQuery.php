<?php
include "db.php";

$user_email = $_POST['user_email'];
$text = $_POST['text'];

$stmt = $conn->prepare("INSERT INTO queries (user_email, text) VALUES (?, ?)");
$stmt->bind_param("ss", $user_email, $text);

if ($stmt->execute()) {
    echo "✅ Query Submitted!";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
