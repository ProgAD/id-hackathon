<?php
session_start();
require_once '../../config/db.php';


// ✅ 1. Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../admin/manage-admins.php");
    exit;
}

// ✅ 2. Get form data & trim spaces
$adminId            = trim($_POST['adminId'] ?? '');
$newPassword       = trim($_POST['newPassword'] ?? '');
$confirmNewPassword = trim($_POST['confirmNewPassword'] ?? '');

// ✅ 3. Check passwords match
if ($newPassword !== $confirmNewPassword) {
    header("Location: ../../admin/manage-admins.php?error=password_mismatch");
    exit;
}

// ✅ 4. Update password in teams table
$stmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
$stmt->bind_param("si", $newPassword, $adminId);

if ($stmt->execute()) {
    // success
    header("Location: ../../admin/manage-admins.php?success=password_changed");
    exit;
} else {
    // failed
    header("Location: ../../admin/manage-admins.php?error=update_failed");
    exit;
}

$stmt->close();
$conn->close();
?>
