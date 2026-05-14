<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../actions/auth/logout.php");
    exit();
}

if (!isset($_GET['subId'])) {
    header("Location: dashboard.php");
    exit();
}

$subId = intval($_GET['subId']);


$adminId = intval($_SESSION['id']);
$email = $_SESSION['email'];
$role = $_SESSION['role'];



require '../config/db.php';

// Fetch submission details
$sql = "SELECT * FROM submission WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $subId);
$stmt->execute();
$submission = $stmt->get_result()->fetch_assoc();

if (!$submission) {
    die("Submission not found");
}

$teamId = $submission['team_id'];

// Fetch team details
$sql = "SELECT * FROM teams WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teamId);
$stmt->execute();
$team = $stmt->get_result()->fetch_assoc();

// Fetch team leader (assuming leader is stored in participants with role = 'leader')
$sql = "SELECT * FROM participants WHERE team_id = ? AND role = 'leader' LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $team['id']);
$stmt->execute();
$leader = $stmt->get_result()->fetch_assoc();

$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Submission - ID Hackathon 2025</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #020617;
            color: #f1f5f9;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Background effects */
        body::before {
            content: '';
            position: fixed;
            top: -300px;
            left: -300px;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
            animation: float 20s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -300px;
            right: -300px;
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
            animation: float 25s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        /* Container */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(34, 211, 238, 0.1), rgba(37, 99, 235, 0.1));
            border: 1px solid rgba(34, 211, 238, 0.3);
            border-radius: 1rem;
            backdrop-filter: blur(10px);
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #22d3ee, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        /* Card Styles */
        .card {
            background: rgba(51, 65, 85, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .card:hover {
            background: rgba(51, 65, 85, 0.8);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #22d3ee, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Info Display Styles */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .info-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #22d3ee;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-value {
            font-size: 1rem;
            color: #f1f5f9;
            font-weight: 500;
            padding: 0.75rem 0;
        }

        /* Description Styles */
        .description-content {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.75rem;
            padding: 1.5rem;
            line-height: 1.7;
            color: #e2e8f0;
            font-size: 0.95rem;
            white-space: pre-wrap;
        }

        /* Files and Video Section */
        .files-video-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .file-item, .video-item {
            text-align: center;
        }

        .file-item h3, .video-item h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #22d3ee, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.875rem;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #22d3ee, #2563eb);
            color: #0f172a;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(34, 211, 238, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #f1f5f9;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.3);
            transform: translateY(-1px);
        }

        /* Action dropdown */
        .action-dropdown {
            position: relative;
            display: inline-block;
        }

        .action-select {
            padding: 0.75rem 1rem;
            background: rgba(245, 158, 11, 0.2);
            border: 1px solid rgba(245, 158, 11, 0.3);
            border-radius: 0.5rem;
            color: #f59e0b;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            appearance: none;
            min-width: 180px;
        }

        .action-select:hover {
            background: rgba(245, 158, 11, 0.3);
        }

        .action-select:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        /* Actions section */
        .actions-section {
            background: rgba(51, 65, 85, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 2rem;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .actions-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #22d3ee, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .actions-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Link styling */
        .submission-link {
            color: #22d3ee;
            text-decoration: none;
            word-break: break-all;
            padding: 0.75rem 1rem;
            background: rgba(34, 211, 238, 0.1);
            border: 1px solid rgba(34, 211, 238, 0.2);
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            display: inline-block;
            font-size: 0.9rem;
        }

        .submission-link:hover {
            background: rgba(34, 211, 238, 0.2);
            text-decoration: underline;
            transform: translateY(-1px);
        }

        /* Status Badge */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }

        .badge-pending {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .badge-approved {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-disqualified {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .badge-deleted {
      background: rgba(156, 163, 175, 0.2);
      color: #9ca3af;
    }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 2rem;
            max-width: 400px;
            width: 90%;
            text-align: center;
            backdrop-filter: blur(20px);
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #ef4444;
        }

        .modal-text {
            margin-bottom: 1.5rem;
            color: #cbd5e1;
            line-height: 1.5;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Success Modal */
        .modal-title.success {
            color: #10b981;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .card {
                padding: 1.5rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .files-video-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .actions-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }

            .action-select {
                width: 100%;
                max-width: 300px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0.5rem;
            }

            .card {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .description-content {
                padding: 1rem;
                font-size: 0.9rem;
            }
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .fade-in.appear {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Page Header -->
        <div class="page-header fade-in">
            <h1 class="page-title">ID Hackathon 2025</h1>
        </div>

        <div class="card fade-in">
            <h2 class="card-title">Submission Details</h2>
            <div class="info-grid">
                <div class="info-item"><div class="info-label">Submission ID</div><div class="info-value"><?= htmlspecialchars($submission['id']) ?></div></div>
                <div class="info-item"><div class="info-label">Team ID</div><div class="info-value"><?= htmlspecialchars($team['id']) ?></div></div>
                <div class="info-item"><div class="info-label">Round No</div><div class="info-value">Round <?= htmlspecialchars($submission['round_no']) ?></div></div>

                <div class="info-item"><div class="info-label">Team Name</div><div class="info-value"><?= htmlspecialchars($team['name']) ?></div></div>
                <div class="info-item"><div class="info-label">Team Leader Name</div><div class="info-value"><?= htmlspecialchars($leader['name'] ?? 'N/A') ?></div></div>
                <div class="info-item"><div class="info-label">Team Size</div><div class="info-value"><?= htmlspecialchars($team['team_size']) ?> members</div></div>
                <div class="info-item"><div class="info-label">Team Email</div><div class="info-value"><?= htmlspecialchars($leader['email']) ?></div></div>
                <div class="info-item"><div class="info-label">Team Phone</div><div class="info-value"><?= htmlspecialchars($leader['phone']) ?></div></div>
                <div class="info-item"><div class="info-label">Current Status</div>
                    <div class="info-value">
                        <span class="status-badge badge-<?= $submission['delete_flag'] == 1 ? 'deleted' : strtolower($submission['status']) ?>" id="statusBadge">
                            <?= $submission['delete_flag'] == 1 ? 'Deleted' : ucfirst(htmlspecialchars($submission['status'])) ?>
                        </span>
                    </div>
                </div>
                <div class="info-item"><div class="info-label">Submission Date</div><div class="info-value"><?= date("M d, Y", strtotime($submission['created_at'])) ?></div></div>
            </div>
        </div>

        <!-- Project Description Card -->
        <div class="card fade-in">
            <h2 class="card-title">Project Description</h2>
            <div class="description-content">
                <?= nl2br(htmlspecialchars($submission['description'])) ?>
            </div>
        </div>

        <!-- Files and Video Section -->
        <div class="card fade-in">
            <div class="files-video-grid">
                <!-- Attachment Section -->
                <div class="file-item">
                    <h3>Project Attachment</h3>
                    <?php if (!empty($submission['attachment'])): ?>
                        <a href="../assets/submissions/<?= htmlspecialchars($submission['attachment']) ?>" target="_blank" class="btn btn-primary">
                            📎 View Attachment
                        </a>
                        <div style="margin-top: 0.5rem; color: #94a3b8; font-size: 0.85rem;">
                            <?= htmlspecialchars($submission['attachment']) ?>
                        </div>
                    <?php else: ?>
                        <div>No attachment provided</div>
                    <?php endif; ?>
                </div>

                <!-- Video Demo Section -->
                <div class="video-item">
                    <h3>Video Demonstration</h3>
                    <?php if (!empty($submission['video_url'])): ?>
                        <a href="<?= htmlspecialchars($submission['video_url']) ?>" 
                        target="_blank" 
                        class="submission-link">
                            🎥 Watch Demo Video
                        </a>
                        <div style="margin-top: 0.5rem; color: #94a3b8; font-size: 0.75rem;">Opens in new tab</div>
                    <?php else: ?>
                        <div>No video link provided</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>



        <!-- Actions Section -->
        <div class="actions-section fade-in" style="display: none">
            <h2 class="actions-title">Admin Actions</h2>
            <div class="actions-buttons">
                <div class="action-dropdown">
                    <select class="action-select" id="actionSelect" onchange="handleAction()">
                        <option value="">⚡ Take Action</option>
                        <option value="approved">✅ Approve Submission</option>
                        <option value="disqualified">❌ Disqualify Submission</option>
                    </select>
                </div>
                <button class="btn btn-danger" onclick="confirmDelete()">
                    🗑️ Delete Submission
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h3 class="modal-title">⚠️ Confirm Delete</h3>
            <p class="modal-text">Are you sure you want to delete this submission? This action cannot be undone and will permanently remove all submission data.</p>
            <div class="modal-buttons">
                <button class="btn btn-secondary" onclick="cancelDelete()">Cancel</button>
                <button class="btn btn-danger" onclick="executeDelete()">Yes, Delete</button>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <h3 class="modal-title success">✅ Success!</h3>
            <p class="modal-text" id="successMessage">Action completed successfully.</p>
            <div class="modal-buttons">
                <button class="btn btn-primary" onclick="closeSuccessModal()">OK</button>
            </div>
        </div>
    </div>

    <script>
       
        // Initialize page
        document.addEventListener('DOMContentLoaded', () => {
            // Trigger fade-in animations
            setTimeout(() => {
                document.querySelectorAll('.fade-in').forEach(el => {
                    el.classList.add('appear');
                });
            }, 100);
        });

        // View attachment function
        function viewAttachment() {
            // In real implementation, this would open the actual file
            window.open(submissionData.attachmentUrl, '_blank');
        }

        // Handle action dropdown change
        function handleAction() {
            const select = document.getElementById('actionSelect');
            const selectedAction = select.value;
            
            if (selectedAction) {
                updateSubmissionStatus(selectedAction);
                select.value = ''; // Reset dropdown
            }
        }

        // Update submission status
        function updateSubmissionStatus(newStatus) {
            // In real implementation, this would make an API call
            console.log(`Updating submission status to: ${newStatus}`);
            
            // Update the status badge
            const statusBadge = document.getElementById('statusBadge');
            statusBadge.textContent = newStatus === 'approved' ? 'Approved' : 'Disqualified';
            statusBadge.className = `status-badge badge-${newStatus}`;
            
            // Update local data
            submissionData.status = newStatus;
            
            // Show success message
            const actionText = newStatus === 'approved' ? 'approved' : 'disqualified';
            showSuccessMessage(`Submission has been ${actionText} successfully!`);
            
            // Here you would typically make an AJAX call to update the database
            // fetch('/api/submissions/update-status', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: submissionData.id, status: newStatus })
            // });
        }

        // Confirm delete
        function confirmDelete() {
            document.getElementById('deleteModal').classList.add('show');
        }

        // Cancel delete
        function cancelDelete() {
            document.getElementById('deleteModal').classList.remove('show');
        }

        // Execute delete
        function executeDelete() {
            // In real implementation, this would make an API call to delete the submission
            console.log('Deleting submission:', submissionData.id);
            
            // Close delete modal
            document.getElementById('deleteModal').classList.remove('show');
            
            // Show success message
            showSuccessMessage('Submission has been deleted successfully!');
            
            // In real implementation, you might redirect back to submissions list
            setTimeout(() => {
                // window.location.href = 'round-submissions.php';
            }, 2000);
            
            // Here you would typically make an AJAX call to delete from database
            // fetch('/api/submissions/delete', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: submissionData.id })
            // });
        }

        // Show success message
        function showSuccessMessage(message) {
            document.getElementById('successMessage').textContent = message;
            document.getElementById('successModal').classList.add('show');
        }

        // Close success modal
        function closeSuccessModal() {
            document.getElementById('successModal').classList.remove('show');
        }

        // Close modals when clicking outside
        document.addEventListener('click', (event) => {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('show');
            }
        });

        // Handle escape key to close modals
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal.show').forEach(modal => {
                    modal.classList.remove('show');
                });
            }
        });

        // Handle back button / browser navigation
        window.addEventListener('beforeunload', (event) => {
            // Optional: Add confirmation if there are unsaved changes
        });
    </script>
</body>
</html>