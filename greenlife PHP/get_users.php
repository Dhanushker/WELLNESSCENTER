<?php
include "db.php";
$result = $conn->query("SELECT name, email, role, pic FROM users");
$users = [];
while ($row = $result->fetch_assoc()) {
    if ($row['pic']) {
        $row['pic'] = base64_encode($row['pic']);
    }
    $users[] = $row;
}
echo json_encode($users);
?>
