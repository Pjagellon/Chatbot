<?php
include('../database/db_connect.php');
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$user_id = $data['user_id'] ?? 'guest';
$message = strtolower(trim($data['message'] ?? ''));

$response = "I'm sorry, I didn’t understand that. Try asking about our services or orders.";

$faqQuery = $conn->prepare("SELECT answer FROM tbl_faq WHERE LOWER(question) LIKE CONCAT('%', ?, '%') LIMIT 1");
$faqQuery->bind_param("s", $message);
$faqQuery->execute();
$result = $faqQuery->get_result();

if ($row = $result->fetch_assoc()) {
    $response = $row['answer'];
}

$conn->query("INSERT INTO tbl_chat_history (user_id, message, response) VALUES ('$user_id', '$message', '$response')");

echo json_encode(["response" => $response]);
?>
