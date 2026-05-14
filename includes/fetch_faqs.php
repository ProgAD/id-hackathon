<?php
require '../config/db.php';

// Allow access from anywhere (CORS) – optional but useful
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$sql = "SELECT * FROM faqs ORDER BY created_at DESC";
$result = $conn->query($sql);

$faqs = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $faqs[] = [
            "id" => $row['id'],
            "question" => $row['question'],
            "answer" => $row['answer'],
            "created_at" => $row['created_at'],
            "updated_at" => $row['updated_at']
        ];
    }
}

echo json_encode([
    "status" => "success",
    "data" => $faqs
]);

$conn->close();
?>