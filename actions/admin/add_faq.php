<?php
require_once '../../config/db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question'] ?? '');
    $answer   = trim($_POST['answer'] ?? '');

    if (!empty($question) && !empty($answer)) {
        // Insert FAQ
        $stmt = $conn->prepare("INSERT INTO faqs (question, answer) VALUES (?, ?)");
        $stmt->bind_param("ss", $question, $answer);

        if ($stmt->execute()) {
            // ✅ Success → redirect with success message
            header("Location: ../../admin/faqs.php?success=1");
            exit;
        } else {
            // ❌ Failure → redirect with error message
            header("Location: ../../admin/faqs.php?error=1");
            exit;
        }
    } else {
        // ❌ Empty input
        header("Location: ../../admin/faqs.php?error=empty");
        exit;
    }
}

// If request is not POST
header("Location: ../../admin/faqs.php?error=invalid");
exit;
