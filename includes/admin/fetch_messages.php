<?php
require '../config/db.php';

// Fetch all messages
$sql = "SELECT * FROM messages ORDER BY created_at DESC";
$result = $conn->query($sql);

$notRepliedMessages = [];
$repliedMessages = [];
$countNotReplied = 0;
$countReplied = 0;


if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($row['status'] === 'not_replied') {
            $notRepliedMessages[] = $row;
            $countNotReplied++;
        } else {
            $repliedMessages[] = $row;
            $countReplied++;
        }
    }
}



$conn->close();
?>