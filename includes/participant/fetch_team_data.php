<?php
require_once '../config/db.php'; // adjust path if needed

// fetch leader
$leaderSql = "SELECT * FROM participants WHERE team_id = ? AND role = 'leader' LIMIT 1";
$stmt = $conn->prepare($leaderSql);
$stmt->bind_param("i", $teamId);
$stmt->execute();
$leaderResult = $stmt->get_result();
$leader = $leaderResult->fetch_assoc();
$stmt->close();

// fetch members
$membersSql = "SELECT * FROM participants WHERE team_id = ? AND role = 'member'";
$stmt = $conn->prepare($membersSql);
$stmt->bind_param("i", $teamId);
$stmt->execute();
$membersResult = $stmt->get_result();

// store members in an array so it can be reused
$members = [];
while ($row = $membersResult->fetch_assoc()) {
    $members[] = $row;
}
$stmt->close();
$conn->close();
?>
