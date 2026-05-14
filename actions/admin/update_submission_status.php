<?php
require '../../config/db.php';
header("Content-Type: application/json");

// Validate inputs
if (!isset($_POST['id'], $_POST['status'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing parameters"
    ]);
    exit;
}

$id = intval($_POST['id']);
$newStatus = trim($_POST['status']);

// Allowed statuses
$allowedStatuses = ["pending", "approved", "disqualified"];
if (!in_array($newStatus, $allowedStatuses)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid status"
    ]);
    exit;
}

// Fetch current status, team_id, round_no
$stmt = $conn->prepare("SELECT status, team_id, round_no FROM submission WHERE id = ? AND delete_flag = 0");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($currentStatus, $team_id, $round_no);

if ($stmt->fetch()) {
    $stmt->close();

    // Transition logic
    $updateSubmission = false;
    $updateTeam = false;
    $teamNewRound = null;
    $teamNewStatus = null;

    if ($currentStatus === "pending") {
        if ($newStatus === "approved") {
            $updateSubmission = true;
            $updateTeam = true;
            $teamNewRound = $round_no + 1;
        } elseif ($newStatus === "disqualified") {
            $updateSubmission = true;
            $updateTeam = true;
            $teamNewStatus = "disqualified";
        }
    } elseif ($currentStatus === "approved") {
        if ($newStatus === "disqualified") {
            $updateSubmission = true;
            $updateTeam = true;
            $teamNewRound = max(1, $round_no - 1); // avoid 0
            $teamNewStatus = "disqualified";
        }
    } elseif ($currentStatus === "disqualified") {
        if ($newStatus === "approved") {
            $updateSubmission = true;
            $updateTeam = true;
            $teamNewRound = $round_no + 1;
            $teamNewStatus = "active";
        }
    }

    // If no valid transition
    if (!$updateSubmission) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid status transition"
        ]);
        $conn->close();
        exit;
    }

    // Update submission status
    $stmt2 = $conn->prepare("UPDATE submission SET status = ?, updated_at = NOW() WHERE id = ?");
    $stmt2->bind_param("si", $newStatus, $id);
    if (!$stmt2->execute()) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to update submission"
        ]);
        $stmt2->close();
        $conn->close();
        exit;
    }
    $stmt2->close();

    // Update team if required
    if ($updateTeam) {
        if ($teamNewRound !== null && $teamNewStatus !== null) {
            $stmt3 = $conn->prepare("UPDATE teams SET current_round = ?, status = ?, updated_at = NOW() WHERE id = ?");
            $stmt3->bind_param("isi", $teamNewRound, $teamNewStatus, $team_id);
        } elseif ($teamNewRound !== null) {
            $stmt3 = $conn->prepare("UPDATE teams SET current_round = ?, updated_at = NOW() WHERE id = ?");
            $stmt3->bind_param("ii", $teamNewRound, $team_id);
        } elseif ($teamNewStatus !== null) {
            $stmt3 = $conn->prepare("UPDATE teams SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt3->bind_param("si", $teamNewStatus, $team_id);
        }

        if (!$stmt3->execute()) {
            echo json_encode([
                "success" => false,
                "message" => "Failed to update team"
            ]);
            $stmt3->close();
            $conn->close();
            exit;
        }
        $stmt3->close();
    }

    echo json_encode(["success" => true]);

} else {
    echo json_encode([
        "success" => false,
        "message" => "Submission not found"
    ]);
    $stmt->close();
}

$conn->close();
