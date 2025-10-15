<?php
include('../database/db_connect.php');
header('Content-Type: application/json');

$user_id = $_GET['user_id'] ?? 'guest';

$result = $conn->query("SELECT * FROM tbl_chat_history WHERE user_id='$user_id' ORDER BY timestamp DESC");
$history = [];

while ($row = $result->fetch_assoc()) {
    $history[] = $row;
}

echo json_encode($history);
?>
