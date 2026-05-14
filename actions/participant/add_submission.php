<?php
require '../../config/db.php';

// Ensure POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request.");
}

$roundNo     = intval($_POST['round_no'] ?? 0);
$teamId      = intval($_POST['team_id'] ?? 0);
$description = trim($_POST['submission_description'] ?? '');
$url         = trim($_POST['submission_url'] ?? '');

if ($roundNo <= 0 || $teamId <= 0 || empty($description)) {
    die("Missing required fields.");
}

// Step 1: Insert the base submission record
$stmt = $conn->prepare("
    INSERT INTO submission (round_no, team_id, description, url)
    VALUES (?, ?, ?, ?)
");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("iiss", $roundNo, $teamId, $description, $url);
$stmt->execute();

if ($stmt->affected_rows <= 0) {
    die("Failed to insert submission: " . $stmt->error);
}

$submissionId = $stmt->insert_id;
$stmt->close();

// Step 2: Handle file upload if available
$attachment = null;
if (!empty($_FILES['submission_file']['name'])) {
    $uploadDir = '../../assets/submissions/';

    $originalName = $_FILES['submission_file']['name'];
    $fileTmp      = $_FILES['submission_file']['tmp_name'];
    $fileSize     = $_FILES['submission_file']['size'];
    $fileError    = $_FILES['submission_file']['error'];

    if ($fileError === UPLOAD_ERR_OK) {
        if ($fileSize > 10 * 1024 * 1024) {
            die("File too large. Max 10MB allowed.");
        }

        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // ✅ Allowed extensions (images + documents + archives)
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'doc', 'docx', 'ppt', 'pptx', 'pdf', 'zip', 'rar'];

        if (!in_array($ext, $allowed)) {
            die("Invalid file format. Allowed: " . implode(", ", $allowed));
        }

        // Rename: roundNo-teamId-id-submission.ext
        $newName = "{$roundNo}-{$teamId}-{$submissionId}-submission.{$ext}";
        $destination = $uploadDir . $newName;

        if (move_uploaded_file($fileTmp, $destination)) {
            $attachment = $newName;
        } else {
            die("Failed to save uploaded file.");
        }
    } else {
        die("Upload error code: " . $fileError);
    }
}

// Step 3: Update submission with attachment if uploaded
if ($attachment) {
    $stmt = $conn->prepare("UPDATE submission SET attachment = ? WHERE id = ?");
    $stmt->bind_param("si", $attachment, $submissionId);
    $stmt->execute();
    $stmt->close();
}

// ✅ Success
header("Location: ../../participant/dashboard.php?success=submission_saved");
exit;
?>
