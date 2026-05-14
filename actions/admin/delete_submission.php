<?php
require '../../config/db.php';
header("Content-Type: application/json");

// Validate input
if (!isset($_POST['id'])) {
    echo json_encode(["success" => false, "message" => "Missing submission id"]);
    exit;
}

$id = intval($_POST['id']);

// Fetch current submission details
$stmt = $conn->prepare("SELECT status, team_id, round_no FROM submission WHERE id = ? AND delete_flag = 0");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($status, $team_id, $round_no);

if ($stmt->fetch()) {
    $stmt->close();

    $conn->begin_transaction();

    try {
        if ($status === "approved") {
            // Decrement round number in teams table (not below 1)
            $newRound = max(1, $round_no - 1);
            $stmt1 = $conn->prepare("UPDATE teams SET current_round = ?, updated_at = NOW() WHERE id = ?");
            $stmt1->bind_param("ii", $newRound, $team_id);
            if (!$stmt1->execute()) {
                throw new Exception("Failed to update team round");
            }
            $stmt1->close();

        } elseif ($status === "disqualified") {
            // Change team status to active
            $teamStatus = "active";
            $stmt1 = $conn->prepare("UPDATE teams SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt1->bind_param("si", $teamStatus, $team_id);
            if (!$stmt1->execute()) {
                throw new Exception("Failed to update team status");
            }
            $stmt1->close();
        }

        // Soft delete submission (set delete_flag = 1)
        $stmt2 = $conn->prepare("UPDATE submission SET delete_flag = 1, updated_at = NOW() WHERE id = ?");
        $stmt2->bind_param("i", $id);
        if (!$stmt2->execute()) {
            throw new Exception("Failed to delete submission");
        }
        $stmt2->close();

        $conn->commit();
        echo json_encode(["success" => true]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Submission not found"]);
    $stmt->close();
}

$conn->close();
