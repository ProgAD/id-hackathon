<?php
require_once '../../config/db.php'; // adjust path if needed
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['round_no'], $_POST['round_title'], $_POST['round_desc'], $_POST['start_date'], $_POST['end_date'])) {
        header("Location: ../../admin/round-details.php?error=" . urlencode("❌ Missing required fields."));
        exit;
    }

    $roundNo     = intval($_POST['round_no']);
    $title       = trim($_POST['round_title']);
    $description = trim($_POST['round_desc']);
    $startDate   = $_POST['start_date'];
    $endDate     = $_POST['end_date'];

    if ($endDate <= $startDate) {
        header("Location: ../../admin/round-details.php?error=" . urlencode("❌ End date must be after start date."));
        exit;
    }

    // ---- Validation with previous round ----
    if ($roundNo > 1) {
        $sqlPrev = "SELECT end_date FROM rounds WHERE round_no = ?";
        $stmtPrev = $conn->prepare($sqlPrev);
        $roundNoMinusOne = $roundNo - 1;
        $stmtPrev->bind_param("i", $roundNoMinusOne);
        $stmtPrev->execute();
        $stmtPrev->bind_result($prevEndDate);
        if ($stmtPrev->fetch()) {
            if ($startDate <= $prevEndDate) {
                $stmtPrev->close();
                header("Location: ../../admin/round-details.php?error=" . urlencode("❌ Start date of Round $roundNo must be after End date of Round " . ($roundNo - 1) . "."));
                exit;
            }
        }
        $stmtPrev->close();
    }

    // ---- Validation with next round ----
    $sqlNext = "SELECT start_date FROM rounds WHERE round_no = ?";
    $stmtNext = $conn->prepare($sqlNext);
    $roundNoPlusOne = $roundNo + 1;
    $stmtNext->bind_param("i", $roundNoPlusOne);
    $stmtNext->execute();
    $stmtNext->bind_result($nextStartDate);
    if ($stmtNext->fetch()) {
        if ($endDate >= $nextStartDate) {
            $stmtNext->close();
            header("Location: ../../admin/round-details.php?error=" . urlencode("❌ End date of Round $roundNo must be before Start date of Round " . ($roundNo + 1) . "."));
            exit;
        }
    }
    $stmtNext->close();

    // ---- Perform Update ----
    $sql = "UPDATE rounds 
            SET title = ?, description = ?, start_date = ?, end_date = ? 
            WHERE round_no = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        header("Location: ../../admin/round-details.php?error=" . urlencode("❌ Prepare failed: " . $conn->error));
        exit;
    }

    $stmt->bind_param("ssssi", $title, $description, $startDate, $endDate, $roundNo);

    if ($stmt->execute()) {
        header("Location: ../../admin/round-details.php?success=" . urlencode("✅ Round $roundNo updated successfully."));
    } else {
        header("Location: ../../admin/round-details.php?error=" . urlencode("❌ Update failed: " . $stmt->error));
    }

    $stmt->close();
    $conn->close();

    exit;
} else {
    header("Location: ../../admin/round-details.php?error=" . urlencode("❌ Invalid request method."));
    exit;
}
?>
