<?php
require '../config/db.php';

// Fetch all teams along with their leader participant data
$sql = "
    SELECT 
        t.*, 
        p.name AS leader_name,
        p.email AS leader_email
    FROM teams t
    LEFT JOIN participants p 
        ON p.team_id = t.id AND p.role = 'leader'
    ORDER BY t.id ASC
";

$result = $conn->query($sql);

$teams = [];

while ($row = $result->fetch_assoc()) {
    $teamId = $row['id'];
    $teams[$teamId] = [
        'id' => $row['id'],
        'team_name' => $row['name'],
        'team_size' => $row['team_size'],
        'round_no' => $row['current_round'],
        'status' => $row['status'],
        'created_at' => $row['join_date'],
        'leader_name' => $row['leader_name'],
        'leader_email' => $row['leader_email'],
    ];
}
// print_r($teams);

$conn->close();
?>
