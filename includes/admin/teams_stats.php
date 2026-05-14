<?php
require '../config/db.php';

//current round calculate

// Get today's date
$today = date('Y-m-d');
$currentRound = 0;
// Query the current round number
$sql = "SELECT round_no FROM rounds WHERE start_date <= ? AND end_date >= ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $today, $today);
$stmt->execute();
$result = $stmt->get_result();


if ($row = $result->fetch_assoc()) {
    $currentRound = (int)$row['round_no']; // Store the current round number
}

$stmt->close();

// Get total number of teams
$totalTeams = 0;
$sql = "SELECT COUNT(*) AS total FROM teams";
$result = $conn->query($sql);
if ($row = $result->fetch_assoc()) {
    $totalTeams = (int)$row['total'];
}

// Get total number of participants
$totalParticipants = 0;
$sql = "SELECT COUNT(*) AS total FROM participants";
$result = $conn->query($sql);
if ($row = $result->fetch_assoc()) {
    $totalParticipants = (int)$row['total'];
}

// Assume $currentRound is already set
// If $currentRound is null, set currentTeams and currentParticipants to 0
$currentParticipants = 0;
$currentTeams = 0;

if ($currentRound > 0) {
    // Count teams in the current round
    $sql = "SELECT id FROM teams WHERE current_round >= ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $currentRound);
    $stmt->execute();
    $result = $stmt->get_result();

    $currentTeams = $result->num_rows;

    // Collect team IDs to count participants
    $teamIds = [];
    while ($row = $result->fetch_assoc()) {
        $teamIds[] = $row['id'];
    }
    $stmt->close();

    if (!empty($teamIds)) {
        // Prepare IN clause dynamically
        $placeholders = implode(',', array_fill(0, count($teamIds), '?'));
        $types = str_repeat('i', count($teamIds));

        $sql = "SELECT COUNT(*) AS total FROM participants WHERE team_id IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$teamIds);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $currentParticipants = (int)$row['total'];
        }
        $stmt->close();
    }
}

$conn->close();

// Example usage
// echo "Total Teams: $totalTeams, Total Participants: $totalParticipants, Current Teams: $currentTeams, Current Participants: $currentParticipants";
?>
