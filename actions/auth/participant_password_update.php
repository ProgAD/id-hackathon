<?php
session_start();
require_once '../../config/db.php';


// ✅ 1. Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../participant/change-password.html");
    exit;
}

// ✅ 2. Get form data & trim spaces
$teamId            = trim($_POST['teamId'] ?? '');
$newPassword       = trim($_POST['newPassword'] ?? '');
$confirmNewPassword = trim($_POST['confirmNewPassword'] ?? '');

// ✅ 3. Check passwords match
if ($newPassword !== $confirmNewPassword) {
    header("Location: ../../participant/change-password.php?error=password_mismatch");
    exit;
}

// ✅ 4. Update password in teams table
$stmt = $conn->prepare("UPDATE teams SET password = ? WHERE id = ?");
$stmt->bind_param("si", $newPassword, $teamId);

if ($stmt->execute()) {
    // success
    header("Location: ../../participant/change-password.php?success=password_changed");
    exit;
} else {
    // failed
    header("Location: ../../participant/change-password.php?error=update_failed");
    exit;
}

$stmt->close();
$conn->close();
?>
