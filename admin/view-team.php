<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../actions/auth/logout.php");
    exit();
}

if (!isset($_GET['teamId'])) {
    header("Location: dashboard.php");
    exit();
}

$teamId = intval($_GET['teamId']);


$adminId = intval($_SESSION['id']);
$email = $_SESSION['email'];
$role = $_SESSION['role'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Hackathon 2025</title>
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


        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
            text-align: center;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #22d3ee, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            margin-bottom: 1rem;
        }

        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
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

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            background: linear-gradient(135deg, #22d3ee, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
        }

        /* Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #cbd5e1;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.5rem;
            color: #f1f5f9;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #22d3ee;
            background: rgba(30, 41, 59, 0.8);
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
        }

        .form-input:disabled {
            background: rgba(15, 23, 42, 0.6);
            color: #94a3b8;
            cursor: not-allowed;
        }

        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.5rem;
            color: #f1f5f9;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            outline: none;
            cursor: pointer;
        }

        .form-select:focus {
            border-color: #22d3ee;
            background: rgba(30, 41, 59, 0.8);
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
        }

        .form-select:disabled {
            background: rgba(15, 23, 42, 0.6);
            color: #94a3b8;
            cursor: not-allowed;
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

        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.75rem;
        }

        /* Status Badge */
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }

        .status-badge.disqualified {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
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

        .modal.open {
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

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .card {
                padding: 1.5rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .card-actions {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0.5rem;
            }

            .card {
                padding: 1rem;
            }

            .btn {
                font-size: 0.75rem;
                padding: 0.5rem 1rem;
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

        /* Hidden elements */
        .hidden {
            display: none !important;
        }

        /* Team size highlight */
        .team-size {
            font-weight: 600;
            color: #22d3ee;
        }

        /* Other department input */
        .other-input {
            margin-top: 0.5rem;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="page-header fade-in">
            <h1 class="page-title">ID Hackathon 2025</h1>
        </div>


        <!-- Team Details Card -->
        <div class="card fade-in">
            <div class="card-header">
                <h2 class="card-title">Team Information</h2>
                <div class="card-actions" style="display: none;">
                    <button class="btn btn-primary btn-sm" id="editTeamBtn" onclick="toggleEditTeamName()">Edit Team Name</button>
                    <button class="btn btn-success btn-sm hidden" id="saveTeamBtn" onclick="saveTeamName()">Save</button>
                    <button class="btn btn-secondary btn-sm hidden" id="cancelTeamBtn" onclick="cancelEditTeamName()">Cancel</button>
                </div>
            </div>
            <?php
                require '../config/db.php';

                // Make sure $teamId is set
                if (!isset($teamId)) {
                    die("Team ID not provided.");
                }

                // Fetch team details
                $stmt = $conn->prepare("SELECT id, name, problemId, team_size, current_round, status, join_date 
                                        FROM teams 
                                        WHERE id = ?");
                $stmt->bind_param("i", $teamId);
                $stmt->execute();
                $result = $stmt->get_result();
                $team = $result->fetch_assoc();
                $stmt->close();

                // If no team found
                if (!$team) {
                    echo "<p>Team not found.</p>";
                    exit;
                }

                // Format values
                $teamIdVal  = $team['id']; 
                $teamName   = htmlspecialchars($team['name']);
                $teamSize   = $team['team_size'] . " members";
                $currentRnd = "Round " . $team['current_round'];
                $status     = ucfirst($team['status']); // Active / Disqualified
                $joinDate   = date("M d, Y", strtotime($team['join_date']));

                // Find Problem statement
                $pstmt = $conn->prepare("SELECT id, title FROM problems WHERE id = ?");
                $pstmt->bind_param("i", $team['problemId']);
                $pstmt->execute();
                $result = $pstmt->get_result();
                $problem = $result->fetch_assoc();
                $pstmt->close();
                ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Team ID</label>
                        <input type="text" class="form-input" value="<?= $teamIdVal ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Team Name</label>
                        <input type="text" class="form-input" id="teamNameInput" value="<?= $teamName ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Team Size</label>
                        <input type="text" class="form-input team-size" id="teamSizeInput" value="<?= $teamSize ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Current Round</label>
                        <input type="text" class="form-input" value="<?= $currentRnd ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <span class="status-badge"><?= $status ?></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Registration Date</label>
                        <input type="text" class="form-input" value="<?= $joinDate ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Problem Statement ID</label>
                        <input type="text" class="form-input" value="<?= $problem['id'] ?? 'Not assigned' ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Problem Statement Title</label>
                        <input type="text" class="form-input" value="<?= htmlspecialchars($problem['title'] ?? 'Not assigned') ?>" disabled>
                    </div>
                </div>

        </div>

        <!-- Team Leader Card -->
        <?php
            require '../config/db.php';

            // Ensure $teamId is set
            if (!isset($teamId)) {
                die("Team ID not provided.");
            }

            // Fetch team leader details
            $stmt = $conn->prepare("SELECT id, name, email, phone, college, year, department, role 
                                    FROM participants 
                                    WHERE team_id = ? AND role = 'leader' 
                                    LIMIT 1");
            $stmt->bind_param("i", $teamId);
            $stmt->execute();
            $result = $stmt->get_result();
            $leader = $result->fetch_assoc();
            $stmt->close();

            // If no leader found
            if (!$leader) {
                echo "<p>No leader assigned for this team.</p>";
                exit;
            }

            // Format values
            $leaderName  = htmlspecialchars($leader['name']);
            $leaderEmail = htmlspecialchars($leader['email']);
            $leaderPhone = htmlspecialchars($leader['phone']);
            $leaderCollege = htmlspecialchars($leader['college']);
            $leaderYear  = (int) $leader['year'];
            $leaderDept  = htmlspecialchars($leader['department']);

            
            ?>

            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="card-title">Team Leader - Member 1</h2>
                    <div class="card-actions" style="display: none;">
                        <button class="btn btn-primary btn-sm" id="editLeaderBtn" onclick="toggleEditLeader()">Edit</button>
                        <button class="btn btn-success btn-sm hidden" id="saveLeaderBtn" onclick="saveLeader()">Save</button>
                        <button class="btn btn-secondary btn-sm hidden" id="cancelLeaderBtn" onclick="cancelEditLeader()">Cancel</button>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-input leader-field" value="<?= $leaderName ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input leader-field" value="<?= $leaderEmail ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-input leader-field" value="<?= $leaderPhone ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">College</label>
                        <input type="text" class="form-input leader-field" value="<?= $leaderCollege ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Year</label>
                        <select class="form-select leader-field" disabled>
                            <option value="1" <?= $leaderYear == 1 ? 'selected' : '' ?>>1st Year</option>
                            <option value="2" <?= $leaderYear == 2 ? 'selected' : '' ?>>2nd Year</option>
                            <option value="3" <?= $leaderYear == 3 ? 'selected' : '' ?>>3rd Year</option>
                            <option value="4" <?= $leaderYear == 4 ? 'selected' : '' ?>>4th Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Department</label>
                        <select class="form-select leader-field department-select" data-role="leader" disabled>
                            <?php
                            $departments = ["AI&DS","CSE","AI&ML","CCE","CSBS","ECE","VLSI","BIOTECH","MECH","Other"];
                            foreach ($departments as $dept) {
                                $selected = ($leaderDept === $dept) ? 'selected' : '';
                                echo "<option value='$dept' $selected>$dept</option>";
                            }
                            ?>
                        </select>
                        <input type="text" class="form-input other-input <?= $leaderDept === 'Other' ? '' : 'hidden' ?>" 
                            data-role="leader" 
                            placeholder="Please specify department" 
                            value="<?= $leaderDept !== 'Other' ? '' : htmlspecialchars($leader['department']) ?>" 
                            disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-input" value="Leader" disabled>
                    </div>
                </div>
            </div>


        <!-- Team Member Cards -->
            <?php
            // Fetch members of the team
            $membersQuery = "SELECT * FROM participants WHERE team_id = ? AND role = 'member'";
            $stmt = $conn->prepare($membersQuery);
            $stmt->bind_param("i", $teamId);
            $stmt->execute();
            $membersResult = $stmt->get_result();

            $memberIndex = 2;
            while ($member = $membersResult->fetch_assoc()) {
            ?>
                <div class="card fade-in member-card" data-member="<?php echo $memberIndex; ?>">
                    <div class="card-header">
                        <h2 class="card-title">Member <?php echo $memberIndex; ?></h2>
                        <div class="card-actions" style="display: none;">
                            <button class="btn btn-primary btn-sm" onclick="toggleEditMember(<?php echo $memberIndex; ?>)">Edit</button>
                            <button class="btn btn-success btn-sm hidden" id="saveMember<?php echo $memberIndex; ?>Btn" onclick="saveMember(<?php echo $memberIndex; ?>)">Save</button>
                            <button class="btn btn-secondary btn-sm hidden" id="cancelMember<?php echo $memberIndex; ?>Btn" onclick="cancelEditMember(<?php echo $memberIndex; ?>)">Cancel</button>
                            <button class="btn btn-danger btn-sm" onclick="confirmDeleteMember(<?php echo $memberIndex; ?>, <?php echo $member['id']; ?>)">Delete Member</button>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-input member-field" data-member="<?php echo $memberIndex; ?>" value="<?php echo htmlspecialchars($member['name']); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input member-field" data-member="<?php echo $memberIndex; ?>" value="<?php echo htmlspecialchars($member['email']); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-input member-field" data-member="<?php echo $memberIndex; ?>" value="<?php echo htmlspecialchars($member['phone']); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">College</label>
                            <input type="text" class="form-input member-field" data-member="<?php echo $memberIndex; ?>" value="<?php echo htmlspecialchars($member['college']); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Year</label>
                            <select class="form-select member-field" data-member="<?php echo $memberIndex; ?>" disabled>
                                <option value="1" <?php echo $member['year']==1 ? 'selected' : ''; ?>>1st Year</option>
                                <option value="2" <?php echo $member['year']==2 ? 'selected' : ''; ?>>2nd Year</option>
                                <option value="3" <?php echo $member['year']==3 ? 'selected' : ''; ?>>3rd Year</option>
                                <option value="4" <?php echo $member['year']==4 ? 'selected' : ''; ?>>4th Year</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <select class="form-select member-field department-select" data-member="<?php echo $memberIndex; ?>" data-role="member" disabled>
                                <?php 
                                $departments = ["AI&DS", "CSE", "AI&ML", "CCE", "CSBS", "ECE", "VLSI", "BIOTECH", "MECH", "Other"];
                                foreach ($departments as $dept) {
                                    $selected = ($member['department'] == $dept) ? "selected" : "";
                                    echo "<option value='$dept' $selected>$dept</option>";
                                }
                                ?>
                            </select>
                            <input type="text" class="form-input other-input <?php echo ($member['department'] == 'Other') ? '' : 'hidden'; ?>" 
                                data-member="<?php echo $memberIndex; ?>" 
                                data-role="member" 
                                value="<?php echo ($member['department'] == 'Other') ? htmlspecialchars($member['department']) : ''; ?>" 
                                placeholder="Please specify department" 
                                disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-input" value="Member" disabled>
                        </div>
                    </div>
                </div>
            <?php
                $memberIndex++;
            }
            $stmt->close();
            $conn->close();
            ?>


    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h3 class="modal-title">⚠️ Delete Member</h3>
            <p class="modal-text">Are you sure you want to delete this team member? This action cannot be undone and will update the team size.</p>
            <div class="modal-buttons">
                <button class="btn btn-secondary" onclick="cancelDelete()">Cancel</button>
                <button class="btn btn-danger" onclick="confirmDelete()">Yes, Delete</button>
            </div>
        </div>
    </div>

    <script>
        let deleteTarget = null;
        let originalTeamName = '';
        let originalLeaderData = {};
        let originalMemberData = {};
        let currentTeamSize = 4;

        // Initialize animations
        setTimeout(() => {
            document.querySelectorAll('.fade-in').forEach(el => {
                el.classList.add('appear');
            });
        }, 100);

        // Initialize department change handlers
        document.addEventListener('DOMContentLoaded', function() {
            const departmentSelects = document.querySelectorAll('.department-select');
            departmentSelects.forEach(select => {
                select.addEventListener('change', handleDepartmentChange);
            });
        });

        // Handle department change
        function handleDepartmentChange(event) {
            const select = event.target;
            const role = select.getAttribute('data-role');
            const member = select.getAttribute('data-member');
            
            let otherInput;
            if (role === 'leader') {
                otherInput = document.querySelector('.other-input[data-role="leader"]');
            } else {
                otherInput = document.querySelector(`.other-input[data-member="${member}"][data-role="member"]`);
            }

            if (select.value === 'Other') {
                otherInput.classList.remove('hidden');
                if (!select.disabled) {
                    otherInput.disabled = false;
                    otherInput.focus();
                }
            } else {
                otherInput.classList.add('hidden');
                otherInput.disabled = true;
                otherInput.value = '';
            }
        }

        // Team Name Edit Functions
        function toggleEditTeamName() {
            const input = document.getElementById('teamNameInput');
            const editBtn = document.getElementById('editTeamBtn');
            const saveBtn = document.getElementById('saveTeamBtn');
            const cancelBtn = document.getElementById('cancelTeamBtn');

            originalTeamName = input.value;
            input.disabled = false;
            input.focus();
            
            editBtn.classList.add('hidden');
            saveBtn.classList.remove('hidden');
            cancelBtn.classList.remove('hidden');
        }

        function saveTeamName() {
            const input = document.getElementById('teamNameInput');
            const editBtn = document.getElementById('editTeamBtn');
            const saveBtn = document.getElementById('saveTeamBtn');
            const cancelBtn = document.getElementById('cancelTeamBtn');

            if (input.value.trim() === '') {
                alert('Team name cannot be empty');
                return;
            }

            input.disabled = true;
            editBtn.classList.remove('hidden');
            saveBtn.classList.add('hidden');
            cancelBtn.classList.add('hidden');

            console.log('Team name saved:', input.value);
            alert('Team name updated successfully!');
        }

        function cancelEditTeamName() {
            const input = document.getElementById('teamNameInput');
            const editBtn = document.getElementById('editTeamBtn');
            const saveBtn = document.getElementById('saveTeamBtn');
            const cancelBtn = document.getElementById('cancelTeamBtn');

            input.value = originalTeamName;
            input.disabled = true;
            editBtn.classList.remove('hidden');
            saveBtn.classList.add('hidden');
            cancelBtn.classList.add('hidden');
        }

        // Team Leader Edit Functions
        function toggleEditLeader() {
            const fields = document.querySelectorAll('.leader-field');
            const editBtn = document.getElementById('editLeaderBtn');
            const saveBtn = document.getElementById('saveLeaderBtn');
            const cancelBtn = document.getElementById('cancelLeaderBtn');
            const otherInput = document.querySelector('.other-input[data-role="leader"]');

            // Store original values
            originalLeaderData = {};
            fields.forEach((field, index) => {
                originalLeaderData[index] = field.value;
                field.disabled = false;
            });

            // Store other input value
            originalLeaderData['other'] = otherInput.value;

            // Check if department is "Other" and enable other input if needed
            const departmentSelect = document.querySelector('.department-select[data-role="leader"]');
            if (departmentSelect.value === 'Other') {
                otherInput.disabled = false;
            }

            fields[0].focus();
            editBtn.classList.add('hidden');
            saveBtn.classList.remove('hidden');
            cancelBtn.classList.remove('hidden');
        }

        function saveLeader() {
            const fields = document.querySelectorAll('.leader-field');
            const editBtn = document.getElementById('editLeaderBtn');
            const saveBtn = document.getElementById('saveLeaderBtn');
            const cancelBtn = document.getElementById('cancelLeaderBtn');
            const departmentSelect = document.querySelector('.department-select[data-role="leader"]');
            const otherInput = document.querySelector('.other-input[data-role="leader"]');

            // Validate required fields
            let isValid = true;
            fields.forEach(field => {
                if (field.type !== 'select-one' && field.value.trim() === '') {
                    isValid = false;
                }
            });

            // Check if "Other" is selected and other input is filled
            if (departmentSelect.value === 'Other' && otherInput.value.trim() === '') {
                alert('Please specify the department');
                return;
            }

            if (!isValid) {
                alert('Please fill in all required fields');
                return;
            }

            // Email validation
            const emailField = fields[1];
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.value)) {
                alert('Please enter a valid email address');
                return;
            }

            fields.forEach(field => {
                field.disabled = true;
            });
            otherInput.disabled = true;

            editBtn.classList.remove('hidden');
            saveBtn.classList.add('hidden');
            cancelBtn.classList.add('hidden');

            console.log('Leader details saved');
            alert('Leader details updated successfully!');
        }

        function cancelEditLeader() {
            const fields = document.querySelectorAll('.leader-field');
            const editBtn = document.getElementById('editLeaderBtn');
            const saveBtn = document.getElementById('saveLeaderBtn');
            const cancelBtn = document.getElementById('cancelLeaderBtn');
            const otherInput = document.querySelector('.other-input[data-role="leader"]');
            const departmentSelect = document.querySelector('.department-select[data-role="leader"]');

            fields.forEach((field, index) => {
                field.value = originalLeaderData[index];
                field.disabled = true;
            });

            // Restore other input
            otherInput.value = originalLeaderData['other'] || '';
            otherInput.disabled = true;

            // Show/hide other input based on department selection
            if (departmentSelect.value === 'Other') {
                otherInput.classList.remove('hidden');
            } else {
                otherInput.classList.add('hidden');
            }

            editBtn.classList.remove('hidden');
            saveBtn.classList.add('hidden');
            cancelBtn.classList.add('hidden');
        }

        // Team Member Edit Functions
        function toggleEditMember(memberNum) {
            const fields = document.querySelectorAll(`.member-field[data-member="${memberNum}"]`);
            const editBtn = document.querySelector(`[onclick="toggleEditMember(${memberNum})"]`);
            const saveBtn = document.getElementById(`saveMember${memberNum}Btn`);
            const cancelBtn = document.getElementById(`cancelMember${memberNum}Btn`);
            const otherInput = document.querySelector(`.other-input[data-member="${memberNum}"][data-role="member"]`);

            // Store original values
            if (!originalMemberData[memberNum]) {
                originalMemberData[memberNum] = {};
            }
            
            fields.forEach((field, index) => {
                originalMemberData[memberNum][index] = field.value;
                field.disabled = false;
            });

            // Store other input value
            originalMemberData[memberNum]['other'] = otherInput.value;

            // Check if department is "Other" and enable other input if needed
            const departmentSelect = document.querySelector(`.department-select[data-member="${memberNum}"][data-role="member"]`);
            if (departmentSelect.value === 'Other') {
                otherInput.disabled = false;
            }

            fields[0].focus();
            editBtn.classList.add('hidden');
            saveBtn.classList.remove('hidden');
            cancelBtn.classList.remove('hidden');
        }

        function saveMember(memberNum) {
            const fields = document.querySelectorAll(`.member-field[data-member="${memberNum}"]`);
            const editBtn = document.querySelector(`[onclick="toggleEditMember(${memberNum})"]`);
            const saveBtn = document.getElementById(`saveMember${memberNum}Btn`);
            const cancelBtn = document.getElementById(`cancelMember${memberNum}Btn`);
            const departmentSelect = document.querySelector(`.department-select[data-member="${memberNum}"][data-role="member"]`);
            const otherInput = document.querySelector(`.other-input[data-member="${memberNum}"][data-role="member"]`);

            // Validate required fields
            let isValid = true;
            fields.forEach(field => {
                if (field.type !== 'select-one' && field.value.trim() === '') {
                    isValid = false;
                }
            });

            // Check if "Other" is selected and other input is filled
            if (departmentSelect.value === 'Other' && otherInput.value.trim() === '') {
                alert('Please specify the department');
                return;
            }

            if (!isValid) {
                alert('Please fill in all required fields');
                return;
            }

            // Email validation
            const emailField = fields[1];
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.value)) {
                alert('Please enter a valid email address');
                return;
            }

            fields.forEach(field => {
                field.disabled = true;
            });
            otherInput.disabled = true;

            editBtn.classList.remove('hidden');
            saveBtn.classList.add('hidden');
            cancelBtn.classList.add('hidden');

            console.log(`Member ${memberNum} details saved`);
            alert(`Member ${memberNum} details updated successfully!`);
        }

        function cancelEditMember(memberNum) {
            const fields = document.querySelectorAll(`.member-field[data-member="${memberNum}"]`);
            const editBtn = document.querySelector(`[onclick="toggleEditMember(${memberNum})"]`);
            const saveBtn = document.getElementById(`saveMember${memberNum}Btn`);
            const cancelBtn = document.getElementById(`cancelMember${memberNum}Btn`);
            const otherInput = document.querySelector(`.other-input[data-member="${memberNum}"][data-role="member"]`);
            const departmentSelect = document.querySelector(`.department-select[data-member="${memberNum}"][data-role="member"]`);

            fields.forEach((field, index) => {
                field.value = originalMemberData[memberNum][index];
                field.disabled = true;
            });

            // Restore other input
            otherInput.value = originalMemberData[memberNum]['other'] || '';
            otherInput.disabled = true;

            // Show/hide other input based on department selection
            if (departmentSelect.value === 'Other') {
                otherInput.classList.remove('hidden');
            } else {
                otherInput.classList.add('hidden');
            }

            editBtn.classList.remove('hidden');
            saveBtn.classList.add('hidden');
            cancelBtn.classList.add('hidden');
        }

        // Delete Member Functions
        function confirmDeleteMember(memberNum) {
            deleteTarget = memberNum;
            document.getElementById('deleteModal').classList.add('open');
        }

        function cancelDelete() {
            deleteTarget = null;
            document.getElementById('deleteModal').classList.remove('open');
        }

        function confirmDelete() {
            if (deleteTarget) {
                const memberCard = document.querySelector(`[data-member="${deleteTarget}"]`);
                if (memberCard) {
                    // Remove the card from DOM
                    memberCard.remove();
                    
                    // Update team size
                    currentTeamSize--;
                    updateTeamSize();
                    
                    console.log(`Member ${deleteTarget} deleted`);
                    alert(`Member ${deleteTarget} has been deleted successfully!`);
                }
                deleteTarget = null;
            }
            document.getElementById('deleteModal').classList.remove('open');
        }

        function updateTeamSize() {
            const teamSizeInput = document.getElementById('teamSizeInput');
            teamSizeInput.value = `${currentTeamSize} members`;
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('deleteModal')) {
                cancelDelete();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('deleteModal');
                if (modal.classList.contains('open')) {
                    cancelDelete();
                }
            }
        });
    </script>
</body>
</html>