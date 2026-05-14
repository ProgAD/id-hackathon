<?php
require '../config/db.php';

// Get today's date
$today = date('Y-m-d');

// Query the current round number
$sql = "SELECT round_no FROM rounds WHERE start_date <= ? AND end_date >= ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $today, $today);
$stmt->execute();
$result = $stmt->get_result();

$currentRound = 0; // Default if no round is running
if ($row = $result->fetch_assoc()) {
    $currentRound = (int)$row['round_no']; // Store the current round number
}

$stmt->close();
$conn->close();

?>
