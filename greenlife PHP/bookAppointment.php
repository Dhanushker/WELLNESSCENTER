<?php
include "db.php";

$user_email = $_POST['user_email'];
$name = $_POST['name'];
$age = $_POST['age'];
$date = $_POST['date'];
$time = $_POST['time'];
$token = $_POST['token'];
$service = $_POST['service'];

$stmt = $conn->prepare("INSERT INTO appointments (user_email, name, age, date, time, token, service) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssissss", $user_email, $name, $age, $date, $time, $token, $service);

if ($stmt->execute()) {
    echo "✅ Appointment Booked!";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
