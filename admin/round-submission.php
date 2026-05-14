<?php
$round = isset($_GET['round']) ? (int)$_GET['round'] : 0;
  if ($round == 0) {
      header("Location: submission.php");
      exit();
  }
$pageRound = $round;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Round 1 Submissions - ID Hackathon 2025</title>
  <meta name="description" content="Manage Round 1 submissions for ID Hackathon 2025" />
  <meta name="theme-color" content="#0ea5e9" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    /* Main Content */
    .main-content {
      margin-left: 280px;
      min-height: 100vh;
      padding: 2rem;
    }
    
    /* Page Header */
    .page-header {
      background: linear-gradient(135deg, rgba(34, 211, 238, 0.1), rgba(37, 99, 235, 0.1));
      border: 1px solid rgba(34, 211, 238, 0.3);
      border-radius: 1rem;
      padding: 2rem;
      margin-bottom: 2rem;
      backdrop-filter: blur(10px);
    }
    
    .page-title {
      font-size: 2rem;
      font-weight: 700;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 0 0 0.5rem 0;
    }
    
    .page-subtitle {
      font-size: 1rem;
      color: #cbd5e1;
      margin: 0;
    }
    
    /* Controls Section */
    .controls-section {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
      gap: 1rem;
    }
    
    .filter-container {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .filter-label {
      font-weight: 600;
      color: #cbd5e1;
    }
    
    .filter-dropdown {
      padding: 0.75rem 1rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 0.5rem;
      background: rgba(255, 255, 255, 0.1);
      color: #f1f5f9;
      font-size: 0.875rem;
      cursor: pointer;
      transition: all 0.2s ease;
      min-width: 150px;
    }
    
    .filter-dropdown:focus {
      outline: none;
      border-color: #22d3ee;
      box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
    }
    
    /* Mobile Navigation */
    .mobile-nav {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: rgba(30, 41, 59, 0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1rem;
      z-index: 1001;
      justify-content: space-between;
      align-items: center;
    }
    
    .hamburger {
      background: none;
      border: none;
      color: #f1f5f9;
      font-size: 1.5rem;
      cursor: pointer;
      padding: 0.5rem;
      border-radius: 0.5rem;
      transition: background 0.2s ease;
    }
    
    .hamburger:hover {
      background: rgba(255, 255, 255, 0.1);
    }
    
    .mobile-menu {
      display: none;
      position: fixed;
      top: 80px;
      left: 0;
      right: 0;
      background: rgba(30, 41, 59, 0.98);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1rem;
      z-index: 1000;
      max-height: calc(100vh - 80px);
      overflow-y: auto;
    }
    
    .mobile-menu.open {
      display: block;
    }
    
    .mobile-menu .nav-item {
      display: block;
      padding: 0.75rem 1rem;
      margin: 0.25rem 0;
      border-radius: 0.5rem;
      border-left: none;
    }
    
    /* Table Styles */
    .table-container {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      backdrop-filter: blur(10px);
      overflow: hidden;
    }
    
    .table {
      width: 100%;
      border-collapse: collapse;
    }
    
    .table thead {
      background: rgba(30, 41, 59, 0.8);
    }
    
    .table th,
    .table td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .table th {
      font-weight: 600;
      color: #22d3ee;
      font-size: 0.875rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    
    .table td {
      color: #cbd5e1;
    }
    
    .table tbody tr:hover {
      background: rgba(255, 255, 255, 0.05);
    }
    
    .table tbody tr:last-child td {
      border-bottom: none;
    }
    
    /* Status Badges */
    .badge {
      padding: 0.25rem 0.75rem;
      border-radius: 1rem;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
    }
    
    .badge-pending {
      background: rgba(245, 158, 11, 0.2);
      color: #f59e0b;
    }
    
    .badge-approved {
      background: rgba(16, 185, 129, 0.2);
      color: #10b981;
    }
    
    .badge-disqualified {
      background: rgba(239, 68, 68, 0.2);
      color: #ef4444;
    }
    
    .badge-deleted {
      background: rgba(156, 163, 175, 0.2);
      color: #9ca3af;
    }
    
    /* Action Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      padding: 0.5rem 0.75rem;
      border: none;
      border-radius: 0.375rem;
      font-weight: 500;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.2s ease;
      font-size: 0.75rem;
      margin: 0.125rem;
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      color: #0f172a;
    }
    
    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(34, 211, 238, 0.2);
    }
    
    .btn-secondary {
      background: rgba(255, 255, 255, 0.1);
      color: #f1f5f9;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .btn-secondary:hover {
      background: rgba(255, 255, 255, 0.2);
    }
    
    .btn-success {
      background: rgba(16, 185, 129, 0.2);
      color: #10b981;
      border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .btn-success:hover {
      background: rgba(16, 185, 129, 0.3);
    }
    
    .btn-danger {
      background: rgba(239, 68, 68, 0.2);
      color: #ef4444;
      border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .btn-danger:hover {
      background: rgba(239, 68, 68, 0.3);
    }
    
    .btn-warning {
      background: rgba(245, 158, 11, 0.2);
      color: #f59e0b;
      border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .btn-warning:hover {
      background: rgba(245, 158, 11, 0.3);
    }
    
    .action-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 0.25rem;
    }
    
    /* Action Dropdown */
    .action-dropdown {
      position: relative;
      display: inline-block;
    }
    
    .action-select {
      padding: 0.5rem 0.75rem;
      border: 1px solid rgba(245, 158, 11, 0.3);
      border-radius: 0.375rem;
      background: rgba(245, 158, 11, 0.2);
      color: #f59e0b;
      font-size: 0.75rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s ease;
      appearance: none;
    }
    
    .action-select:hover {
      background: rgba(245, 158, 11, 0.3);
    }
    
    .action-select:focus {
      outline: none;
      border-color: #f59e0b;
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    
    /* Mobile Cards */
    .mobile-cards {
      display: none;
    }
    
    .submission-card {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 0.75rem;
      padding: 1.5rem;
      margin-bottom: 1rem;
      backdrop-filter: blur(10px);
    }
    
    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1rem;
    }
    
    .card-title {
      font-weight: 600;
      font-size: 1.125rem;
      margin-bottom: 0.5rem;
    }
    
    .card-subtitle {
      color: #94a3b8;
      font-size: 0.875rem;
    }
    
    .card-details {
      margin-bottom: 1rem;
    }
    
    .detail-row {
      display: flex;
      justify-content: space-between;
      padding: 0.5rem 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .detail-row:last-child {
      border-bottom: none;
    }
    
    .detail-label {
      font-weight: 500;
      color: #cbd5e1;
    }
    
    .detail-value {
      color: #f1f5f9;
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
      backdrop-filter: blur(4px);
      z-index: 2000;
      justify-content: center;
      align-items: center;
    }
    
    .modal.show {
      display: flex;
    }
    
    .modal-content {
      background: rgba(30, 41, 59, 0.95);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 2rem;
      max-width: 400px;
      width: 90%;
      text-align: center;
    }
    
    .modal-title {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 1rem;
      color: #f1f5f9;
    }
    
    .modal-message {
      color: #cbd5e1;
      margin-bottom: 2rem;
      line-height: 1.5;
    }
    
    .modal-actions {
      display: flex;
      gap: 1rem;
      justify-content: center;
    }
    
    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      color: #94a3b8;
    }
    
    .empty-icon {
      font-size: 3rem;
      margin-bottom: 1rem;
    }
    
    .empty-title {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }
    
    .empty-message {
      font-size: 0.875rem;
    }
    
    /* Hidden elements */
    .hidden {
      display: none !important;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      
      .sidebar.open {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
        margin-top: 80px;
        padding: 1rem;
      }
      
      .mobile-nav {
        display: flex;
      }
      
      .page-title {
        font-size: 1.5rem;
      }
      
      .page-header {
        padding: 1.5rem;
      }
      
      .controls-section {
        flex-direction: column;
        align-items: stretch;
      }
      
      .filter-container {
        margin-bottom: 1rem;
      }
      
      .filter-dropdown {
        width: 100%;
      }
      
      .table-container {
        display: none;
      }
      
      .mobile-cards {
        display: block;
      }
      
      .action-buttons {
        justify-content: center;
      }
    }
    
    @media (max-width: 480px) {
      .main-content {
        padding: 0.5rem;
      }
      
      .page-header {
        padding: 1rem;
      }
      
      .page-title {
        font-size: 1.25rem;
      }
      
      .submission-card {
        padding: 1rem;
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
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/navigation.css">
</head>
<body>
  <!-- Navigation - Sidebar + Mobile view-->
  <?php
  $cpage = 'round-submission.php';
  include '../includes/admin_navigation.php';
  ?>


  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Header -->
      <section class="page-header fade-in">
        <h1 class="page-title">Round <?php echo $pageRound;?> Submissions</h1>
        <p class="page-subtitle">Manage and review all submissions from Round <?php echo $pageRound;?>.</p>
      </section>

      <!-- Controls Section -->
      <section class="controls-section fade-in">
        <button class="btn btn-primary" onclick="downloadCSV()">
          📥 Download CSV
        </button>
        
        <div class="filter-container">
          <label class="filter-label">Filter:</label>
          <select class="filter-dropdown" id="statusFilter" onchange="filterSubmissions()">
            <option value="all">All</option>
            <option value="pending" selected>Pending</option>
            <option value="approved">Approved</option>
            <option value="disqualified">Disqualified</option>
            <option value="deleted">Deleted</option>
          </select>
        </div>
      </section>

      <!-- Desktop Table -->
      <section class="table-container fade-in">
        <table class="table" id="submissionsTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>Date</th>
              <th>Team Name</th>
              <th>Team Leader</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <?php include '../includes/admin/fetch_submissions.php'; ?>
            <?php foreach ($submissions as $submission): ?>
              <?php 
                  // Format date nicely
                  $dateFormatted = date("d M Y", strtotime($submission['created_at']));

                  // Badge class based on status
                  $badgeClass = "badge-pending";
                  if ($submission['status'] === "approved") {
                      $badgeClass = "badge-approved";
                  } elseif ($submission['status'] === "disqualified") {
                      $badgeClass = "badge-disqualified";
                  }
              ?>
              <tr class="submission-row" data-status="<?= ($submission['delete_flag'] == 1) ? 'deleted' : htmlspecialchars($submission['status']) ?>" data-id="<?= $submission['id'] ?>">
                  <td><?= $submission['id'] ?></td>
                  <td><?= $dateFormatted ?></td>
                  <td><?= htmlspecialchars($submission['team_name']) ?></td>
                  <td><?= htmlspecialchars($submission['leader_name']) ?></td>
                  <td><span class="badge <?= ($submission['delete_flag'] == 1) ? 'badge-deleted' : $badgeClass ?>"><?= ($submission['delete_flag'] == 1) ? 'Deleted' : ucfirst($submission['status']) ?></span></td>
                  <td>
                      <div class="action-buttons">
                          <button class="btn btn-secondary" onclick="window.open('view-submission.php?subId=<?= $submission['id'] ?>', '_blank')">👁️ View</button>
                          <div class="action-dropdown" <?php if($submission['delete_flag'] == 1): ?>style="display: none;"<?php endif; ?>>
                              <select class="action-select" onchange="handleActionChange(this, <?= $submission['id'] ?>)">
                                  <option value="">⚡ Take Action</option>
                                  <option value="approved">✅ Approve</option>
                                  <option value="disqualified">❌ Disqualify</option>
                              </select>
                          </div>
                          <button class="btn btn-danger" onclick="deleteSubmission(<?= $submission['id'] ?>)" <?php if($submission['delete_flag'] == 1): ?>style="display: none;"<?php endif; ?>>🗑️ Delete</button>
                      </div>
                  </td>
              </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <div class="empty-state" id="emptyState" <?php echo $submissions ? 'style="display: none;"' : ''; ?>>
          <div class="empty-icon">📄</div>
          <div class="empty-title">No submissions found</div>
          <div class="empty-message">No submissions match the current filter.</div>
        </div>
      </section>

      <!-- Mobile Cards -->
      <section class="mobile-cards fade-in" id="mobileCards">
        <?php foreach ($submissions as $submission): ?>
          <?php 
              // Format date
              $dateFormatted = date("d M Y", strtotime($submission['created_at']));

              // Badge class based on status
              $badgeClass = "badge-pending";
              if ($submission['status'] === "approved") {
                  $badgeClass = "badge-approved";
              } elseif ($submission['status'] === "disqualified") {
                  $badgeClass = "badge-disqualified";
              }
          ?>
          <div class="submission-card" data-status="<?= ($submission['delete_flag'] == 1) ? 'deleted' : htmlspecialchars($submission['status']) ?>" data-id="<?= $submission['id'] ?>">
              <div class="card-header">
                  <div>
                      <div class="card-title"><?= htmlspecialchars($submission['team_name']) ?></div>
                      <div class="card-subtitle">ID: <?= $submission['id'] ?></div>
                  </div>
                  <span class="badge <?= ($submission['delete_flag'] == 1) ? 'badge-deleted' : $badgeClass ?>"><?= ($submission['delete_flag'] == 1) ? 'Deleted' : ucfirst($submission['status']) ?></span>
              </div>

              <div class="card-details">
                  <div class="detail-row">
                      <span class="detail-label">Date:</span>
                      <span class="detail-value"><?= $dateFormatted ?></span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">Team Leader:</span>
                      <span class="detail-value"><?= htmlspecialchars($submission['leader_name']) ?></span>
                  </div>
              </div>

              <div class="action-buttons">
                  <button class="btn btn-secondary" onclick="window.open('view-submission.php?subId=<?= $submission['id'] ?>', '_blank')">👁️ View</button>
                  <div class="action-dropdown" <?php if($submission['delete_flag'] == 1): ?>style="display: none;"<?php endif; ?>>
                      <select class="action-select" onchange="handleActionChange(this, <?= $submission['id']?>)">
                          <option value="">⚡ Take Action</option>
                          <option value="approved">✅ Approve</option>
                          <option value="disqualified">❌ Disqualify</option>
                      </select>
                  </div>
                  <button class="btn btn-danger" onclick="deleteSubmission(<?= $submission['id'] ?>)" <?php if($submission['delete_flag'] == 1): ?>style="display: none;"<?php endif; ?>>🗑️ Delete</button>
              </div>
          </div>
      <?php endforeach; ?>

      <div class="empty-state" id="emptyStateMobile" <?php echo $submissions ? 'style="display: none;"' : ''; ?>>
          <div class="empty-icon">📄</div>
          <div class="empty-title">No submissions found</div>
          <div class="empty-message">No submissions match the current filter.</div>
      </div>
      </section>
    </div>
  </main>

  <!-- Delete Confirmation Modal -->
  <div class="modal" id="deleteModal">
    <div class="modal-content">
      <div class="modal-title">⚠️ Confirm Delete</div>
      <div class="modal-message">Are you sure you want to delete this submission? This action cannot be undone.</div>
      <div class="modal-actions">
        <button class="btn btn-danger" onclick="confirmDelete()">Delete</button>
        <button class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
      </div>
    </div>
  </div>

  <!-- Success Modal -->
  <div class="modal" id="successModal">
    <div class="modal-content">
      <div class="modal-title">✅ Success!</div>
      <div class="modal-message" id="successMessage">Action completed successfully.</div>
      <div class="modal-actions">
        <button class="btn btn-primary" onclick="closeModal('successModal')">OK</button>
      </div>
    </div>
  </div>

  <script>
    let currentFilter = 'pending';
    let submissionToDelete = null;

    // Mobile menu toggle
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('sidebar');

    hamburger.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
      sidebar.classList.toggle('open');
    });

    // Submissions dropdown toggle
    function toggleDropdown() {
      const dropdown = document.getElementById('submissionsDropdown');
      dropdown.classList.toggle('open');
    }
    
    // Initialize page
    document.addEventListener('DOMContentLoaded', () => {
      filterSubmissions();
    });

    // Filter submissions based on status
    function filterSubmissions() {
      const filter = document.getElementById('statusFilter').value;
      currentFilter = filter;
      
      // Get all submission rows and cards
      const tableRows = document.querySelectorAll('.submission-row');
      const mobileCards = document.querySelectorAll('.submission-card');
      const emptyState = document.getElementById('emptyState');
      const emptyStateMobile = document.getElementById('emptyStateMobile'); // Now this will exist
      
      let visibleCount = 0;
      let visibleMobileCount = 0;
      
      // Filter table rows
      tableRows.forEach(row => {
        const status = row.getAttribute('data-status');
        let shouldShow = filter === 'all' ? status !== 'deleted' : status === filter;
        
        if (shouldShow) {
          row.classList.remove('hidden');
          visibleCount++;
        } else {
          row.classList.add('hidden');
        }
      });
      
      // Filter mobile cards
      mobileCards.forEach(card => {
        const status = card.getAttribute('data-status');
        let shouldShow = filter === 'all' ? status !== 'deleted' : status === filter;
        
        if (shouldShow) {
          card.classList.remove('hidden');
          visibleMobileCount++;
        } else {
          card.classList.add('hidden');
        }
      });
      
      // Show/hide empty states
      emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
      if (emptyStateMobile) {
        emptyStateMobile.style.display = visibleMobileCount === 0 ? 'block' : 'none';
      }
    }

    // Handle action dropdown change
    function handleActionChange(selectElement, submissionId) {
      const selectedAction = selectElement.value;
      console.log(selectedAction);
      if (selectedAction) {
        updateStatus(submissionId, selectedAction);
        selectElement.value = ''; // Reset dropdown
      }
    }


    // Update submission status
    function updateStatus(id, newStatus) {
      // Find the submission row and card
      fetch("../actions/admin/update_submission_status.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "id=" + encodeURIComponent(id) + "&status=" + encodeURIComponent(newStatus)

        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Success → reload the page
                location.reload();
            } else {
                alert("Failed to update submission: " + (data.message || "Unknown error"));
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Something went wrong. Please try again.");
        });
    }

    // Update action buttons based on status
    function updateActionButtons(element, id, status) {
      const actionButtons = element.querySelector('.action-buttons');
      
      let buttonsHTML = `<button class="btn btn-secondary" onclick="viewSubmission(${id})">👁️ View</button>`;
      
      if (status === 'deleted') {
        // Only view button for deleted submissions
        actionButtons.innerHTML = buttonsHTML;
        return;
      }
      
      if (status === 'pending') {
        // Pending: Take Action dropdown + Delete
        buttonsHTML += `
          <div class="action-dropdown">
            <select class="action-select" onchange="handleActionChange(this, ${id})">
              <option value="">⚡ Take Action</option>
              <option value="approved">✅ Approve</option>
              <option value="disqualified">❌ Disqualify</option>
            </select>
          </div>
          <button class="btn btn-danger" onclick="deleteSubmission(${id})">🗑️ Delete</button>
        `;
      } else if (status === 'approved') {
        // Approved: Disqualify + Delete
        buttonsHTML += `
          <button class="btn btn-warning" onclick="updateStatus(${id}, 'disqualified')">❌ Disqualify</button>
          <button class="btn btn-danger" onclick="deleteSubmission(${id})">🗑️ Delete</button>
        `;
      } else if (status === 'disqualified') {
        // Disqualified: Approve + Delete
        buttonsHTML += `
          <button class="btn btn-success" onclick="updateStatus(${id}, 'approved')">✅ Approve</button>
          <button class="btn btn-danger" onclick="deleteSubmission(${id})">🗑️ Delete</button>
        `;
      }
      
      actionButtons.innerHTML = buttonsHTML;
    }

    // Delete submission
    function deleteSubmission(id) {
      submissionToDelete = id;
      document.getElementById('deleteModal').classList.add('show');
    }

    // Confirm delete
    function confirmDelete() {
      if (submissionToDelete) {
        // delete action ----------------------
        fetch("../actions/admin/delete_submission.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "id=" + encodeURIComponent(submissionToDelete)

        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Success → reload the page
                location.reload();
            } else {
                alert("Failed to update submission: " + (data.message || "Unknown error"));
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Something went wrong. Please try again.");
        });

        // Reset the variable

        submissionToDelete = null;
        closeModal('deleteModal');
      }
    }

    // Download CSV
    function downloadCSV() {
      const filter = currentFilter;
      const rows = [];
      
      // Get visible submissions based on current filter
      const submissions = document.querySelectorAll('.submission-row');
      submissions.forEach(row => {
        const status = row.getAttribute('data-status');
        let shouldInclude = false;
        
        if (filter === 'all') {
          shouldInclude = status !== 'deleted';
        } else {
          shouldInclude = status === filter;
        }
        
        if (shouldInclude) {
          const cells = row.querySelectorAll('td');
          const rowData = [
            cells[0].textContent, // ID
            `"${cells[1].textContent}"`, // Date
            `"${cells[2].textContent}"`, // Team Name
            `"${cells[3].textContent}"`, // Team Leader
            cells[4].textContent.replace(/\s+/g, ' ').trim() // Status (clean up whitespace)
          ];
          rows.push(rowData.join(','));
        }
      });
      
      if (rows.length === 0) {
        alert('No data to export for the current filter.');
        return;
      }
      
      // Create CSV content
      const headers = ['Submission ID', 'Submission Date', 'Team Name', 'Team Leader', 'Status'];
      const csvContent = [headers.join(','), ...rows].join('\n');
      
      // Create and download file
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      const url = URL.createObjectURL(blob);
      
      link.setAttribute('href', url);
      link.setAttribute('download', `round1_submissions_${filter}_${new Date().toISOString().split('T')[0]}.csv`);
      link.style.visibility = 'hidden';
      
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      
      showSuccessModal('CSV file downloaded successfully!');
    }

    // Modal functions
    function showSuccessModal(message) {
      document.getElementById('successMessage').textContent = message;
      document.getElementById('successModal').classList.add('show');
    }

    function closeModal(modalId) {
      document.getElementById(modalId).classList.remove('show');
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

    // Simple fade-in animation on scroll
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('appear');
        }
      });
    }, observerOptions);

    // Observe all fade-in elements
    document.querySelectorAll('.fade-in').forEach(el => {
      observer.observe(el);
    });

    // Auto-trigger animations for elements in view on page load
    setTimeout(() => {
      document.querySelectorAll('.fade-in').forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
          el.classList.add('appear');
        }
      });
    }, 100);

    // Add keyboard shortcuts
    document.addEventListener('keydown', (event) => {
      // Ctrl/Cmd + D for download CSV
      if ((event.ctrlKey || event.metaKey) && event.key === 'd') {
        event.preventDefault();
        downloadCSV();
      }
      
      // Ctrl/Cmd + F to focus on filter
      if ((event.ctrlKey || event.metaKey) && event.key === 'f') {
        event.preventDefault();
        document.getElementById('statusFilter').focus();
      }
    });
  </script>
</body>
</html>