<?php
require '../../config/db.php'; // adjust path if needed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = !empty($_POST['phone']) ? trim($_POST['phone']) : null;
    $message = trim($_POST['message']);

    $sql = "INSERT INTO messages (sender_name, email, phone, message)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $name, $email, $phone, $message);
        if ($stmt->execute()) {
            // ✅ Success → redirect with success flag
            header("Location: ../../index.php?success=1");
            exit();
        } else {
            // ❌ Failure → redirect with error message
            header("Location: ../../index.php?error=" . urlencode($stmt->error));
            exit();
        }
    } else {
        // ❌ SQL preparation error
        header("Location: ../../index.php?error=" . urlencode($conn->error));
        exit();
    }
}
?>
