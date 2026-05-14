<?php
require '../config/db.php';

// $pageRound is predefined where this code is included
// Example: $pageRound = 1;

$sql = "
    SELECT 
        s.*, 
        t.name AS team_name,
        p.name AS leader_name,
        p.phone AS leader_phone,
        p.email AS leader_email
    FROM submission s
    INNER JOIN teams t ON s.team_id = t.id
    LEFT JOIN participants p ON p.team_id = t.id AND p.role = 'leader'
    WHERE s.round_no = ?
    ORDER BY s.created_at ASC

";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pageRound);
$stmt->execute();
$result = $stmt->get_result();

$submissions = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $submissions[] = $row;
    }
}
$stmt->close();
$conn->close();

// Example usage


?>
