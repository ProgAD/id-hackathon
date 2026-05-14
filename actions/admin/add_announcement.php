<?php
require '../../config/db.php'; // adjust path if needed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    // Insert basic announcement to get ID
    $sql = "INSERT INTO announcement (title, description) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        header("Location: ../../admin/post-announcement.php?error=" . urlencode($conn->error));
        exit();
    }

    $stmt->bind_param("ss", $title, $description);

    if ($stmt->execute()) {
        $announcementId = $stmt->insert_id;

        // Folder name: yyMMdd-ID
        $datePrefix = date("ymd"); 
        $folderName = $datePrefix . "-" . $announcementId;
        $uploadDir = "../../assets/announcements/" . $folderName . "/";

        // create folder if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageName = null;
        $fileName = null;

        // Handle Image Upload (keep original filename)
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imageName = basename($_FILES['image']['name']); // original filename
            $targetPath = $uploadDir . $imageName;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imageName = null;
            }
        }

        // Handle File Upload (keep original filename)
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $fileName = basename($_FILES['file']['name']); // original filename
            $targetPath = $uploadDir . $fileName;
            if (!move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
                $fileName = null;
            }
        }

        // Update record with filenames
        $updateSql = "UPDATE announcement SET image = ?, attachment = ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("ssi", $imageName, $fileName, $announcementId);
        $updateStmt->execute();

        header("Location: ../../admin/post-announcement.php?success=1");
        exit();

    } else {
        header("Location: ../../admin/post-announcement.php?error=" . urlencode($stmt->error));
        exit();
    }
}
?>
