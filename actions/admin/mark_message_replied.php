<?php
require '../../config/db.php'; // adjust path as needed

header('Content-Type: application/json');

// Read JSON body
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['messageId'])) {
    $messageId = intval($data['messageId']);

    $sql = "UPDATE messages SET status = 'replied', updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $messageId);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "error" => "Invalid input"]);
}
?>
