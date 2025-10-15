<?php
include('../database/db_connect.php');
header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM tbl_faq ORDER BY id DESC");
$faqs = [];

while ($row = $result->fetch_assoc()) {
    $faqs[] = $row;
}

echo json_encode($faqs);
?>
