<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../actions/auth/logout.php");
    exit();
}

$adminId = intval($_SESSION['id']);
$email = $_SESSION['email'];
$role = $_SESSION['role'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Teams & Participants - ID Hackathon 2025</title>
  <meta name="description" content="Teams and participants management for ID Hackathon 2025" />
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
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
      flex-wrap: wrap;
      gap: 1rem;
    }
    
    .page-title {
      font-size: 2rem;
      font-weight: 700;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 0;
    }
    
    /* Filters Section */
    .filters-section {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 1.5rem;
      margin-bottom: 2rem;
      backdrop-filter: blur(10px);
    }
    
    .filters-row {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr 2fr auto;
      gap: 1rem;
      align-items: center;
      min-width: 700px;
    }
    
    .filter-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }
    
    .filter-label {
      font-size: 0.875rem;
      font-weight: 500;
      color: #cbd5e1;
    }
    
    .filter-select {
      background: rgba(30, 41, 59, 0.8);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 0.5rem;
      padding: 0.75rem;
      color: #f1f5f9;
      font-size: 0.875rem;
    }
    
    .filter-select:focus {
      outline: none;
      border-color: #22d3ee;
    }
    
    .search-group {
      display: flex;
      gap: 0.5rem;
    }
    
    .search-input {
      background: rgba(30, 41, 59, 0.8);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 0.5rem;
      padding: 0.75rem;
      color: #f1f5f9;
      font-size: 0.875rem;
      flex: 1;
    }
    
    .search-input:focus {
      outline: none;
      border-color: #22d3ee;
    }
    
    .search-input::placeholder {
      color: #94a3b8;
    }
    
    /* Responsive Filters Container */
    .filters-container {
      overflow-x: auto;
      overflow-y: hidden;
    }
    
    .filters-container::-webkit-scrollbar {
      height: 6px;
    }
    
    .filters-container::-webkit-scrollbar-track {
      background: rgba(15, 23, 42, 0.5);
      border-radius: 3px;
    }
    
    .filters-container::-webkit-scrollbar-thumb {
      background: rgba(34, 211, 238, 0.6);
      border-radius: 3px;
    }
    
    .filters-container::-webkit-scrollbar-thumb:hover {
      background: rgba(34, 211, 238, 0.8);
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
      overflow-x: auto;
      overflow-y: hidden;
    }
    
    .table-container::-webkit-scrollbar {
      height: 8px;
    }
    
    .table-container::-webkit-scrollbar-track {
      background: rgba(15, 23, 42, 0.5);
      border-radius: 4px;
    }
    
    .table-container::-webkit-scrollbar-thumb {
      background: rgba(34, 211, 238, 0.6);
      border-radius: 4px;
    }
    
    .table-container::-webkit-scrollbar-thumb:hover {
      background: rgba(34, 211, 238, 0.8);
    }
    
    .table {
      width: 100%;
      border-collapse: collapse;
      min-width: 800px;
    }
    
    .table th {
      background: rgba(30, 41, 59, 0.8);
      padding: 1rem;
      text-align: left;
      font-weight: 600;
      color: #f1f5f9;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .table td {
      padding: 1rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .table tr:nth-child(even) {
      background: rgba(15, 23, 42, 0.3);
    }
    
    .table tr:hover {
      background: rgba(34, 211, 238, 0.05);
    }
    
    /* Status Badges */
    .badge {
      padding: 0.25rem 0.75rem;
      border-radius: 1rem;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    .badge-success {
      background: rgba(16, 185, 129, 0.2);
      color: #10b981;
    }
    
    .badge-danger {
      background: rgba(239, 68, 68, 0.2);
      color: #ef4444;
    }
    
    /* Action Buttons */
    .action-buttons {
      display: flex;
      gap: 0.5rem;
    }
    
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 0.375rem;
      font-weight: 500;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.2s ease;
      font-size: 0.75rem;
      position: relative;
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
    }
    
    .btn-sm {
      padding: 0.375rem 0.75rem;
      font-size: 0.75rem;
    }
    
    .btn-icon {
      padding: 0.375rem;
      width: 2rem;
      height: 2rem;
      justify-content: center;
    }
    
    /* Tooltip */
    .tooltip {
      position: relative;
    }
    
    .tooltip::before {
      content: attr(data-tooltip);
      position: absolute;
      bottom: 120%;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(30, 41, 59, 0.95);
      color: #f1f5f9;
      padding: 0.375rem 0.75rem;
      border-radius: 0.375rem;
      font-size: 0.75rem;
      white-space: nowrap;
      opacity: 0;
      visibility: hidden;
      transition: all 0.2s ease;
      z-index: 1000;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .tooltip::after {
      content: '';
      position: absolute;
      bottom: 112%;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 0;
      border-left: 4px solid transparent;
      border-right: 4px solid transparent;
      border-top: 4px solid rgba(30, 41, 59, 0.95);
      opacity: 0;
      visibility: hidden;
      transition: all 0.2s ease;
    }
    
    .tooltip:hover::before,
    .tooltip:hover::after {
      opacity: 1;
      visibility: visible;
    }
    
    /* Mobile Cards */
    .mobile-cards {
      display: none;
    }
    
    .team-card {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 1.5rem;
      margin-bottom: 1rem;
      backdrop-filter: blur(10px);
    }
    
    .team-card-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1rem;
    }
    
    .team-name {
      font-size: 1.125rem;
      font-weight: 600;
      margin: 0;
    }
    
    .team-leader {
      font-size: 0.875rem;
      color: #94a3b8;
      margin-top: 0.25rem;
    }
    
    .team-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
      margin-bottom: 1rem;
    }
    
    .team-info-item {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    
    .team-info-label {
      font-size: 0.75rem;
      color: #94a3b8;
      font-weight: 500;
    }
    
    .team-info-value {
      font-size: 0.875rem;
      font-weight: 500;
    }
    
    /* Modal */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.8);
      z-index: 2000;
      align-items: center;
      justify-content: center;
    }
    
    .modal.open {
      display: flex;
    }
    
    .modal-content {
      background: rgba(30, 41, 59, 0.95);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 1rem;
      padding: 2rem;
      max-width: 400px;
      width: 90%;
      backdrop-filter: blur(20px);
      text-align: center;
    }
    
    .modal-title {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 1rem;
      color: #ef4444;
    }
    
    .modal-text {
      margin-bottom: 2rem;
      color: #cbd5e1;
    }
    
    .modal-buttons {
      display: flex;
      gap: 1rem;
      justify-content: center;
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
      
      .page-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .filters-section {
        padding: 1rem;
      }
      
      .filter-label {
        font-size: 0.75rem;
      }
      
      .filter-select, .search-input {
        padding: 0.5rem;
        font-size: 0.8rem;
      }
      
      .table-container {
        display: none;
      }
      
      .mobile-cards {
        display: block;
      }
      
      .team-info {
        grid-template-columns: 1fr;
      }
      
      .action-buttons {
        justify-content: center;
      }
      
      .action-buttons .btn {
        padding: 0.5rem;
        width: 2.5rem;
        height: 2.5rem;
        justify-content: center;
      }
      
      .action-buttons .btn span {
        display: none;
      }
    }
    
    @media (max-width: 480px) {
      .main-content {
        padding: 0.5rem;
        margin-top: 80px;
      }
      
      .page-title {
        font-size: 1.5rem;
      }
      
      .team-card {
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
    
    /* Hidden rows */
    .hidden {
      display: none !important;
    }
  </style>
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/navigation.css">
</head>
<body>
  <!-- Navigation - Sidebar + Mobile view-->
  <?php $cpage = 'teams-participants.php'; include '../includes/admin_navigation.php'; ?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Header -->
      <div class="page-header fade-in">
        <h1 class="page-title">Teams & Participants Management</h1>
        <button class="btn btn-primary" onclick="downloadCSV()">
          📥 Download CSV
        </button>
      </div>

      <!-- Filters Section -->
      <div class="filters-section fade-in">
        <div class="filters-container">
          <div class="filters-row">
            <div class="filter-group">
              <label class="filter-label">Round Filter</label>
              <select class="filter-select" id="roundFilter" onchange="filterTeams()">
                <option value="all">All Rounds</option>
                <option value="round1">Round 1</option>
                <option value="round2">Round 2</option>
                <option value="round3">Round 3</option>
              </select>
            </div>
            
            <div class="filter-group">
              <label class="filter-label">Status Filter</label>
              <select class="filter-select" id="statusFilter" onchange="filterTeams()">
                <option value="all">All Status</option>
                <option value="active">Active</option>
                <option value="disqualified">Disqualified</option>
              </select>
            </div>
            
            <div class="filter-group">
              <label class="filter-label">Team Size</label>
              <select class="filter-select" id="sizeFilter" onchange="filterTeams()">
                <option value="all">All Sizes</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
              </select>
            </div>
            
            <div class="filter-group">
              <label class="filter-label">Search</label>
              <div class="search-group">
                <input type="text" class="search-input" id="searchInput" placeholder="Search by Team Name / Member Name" onkeyup="filterTeams()">
                <button class="btn btn-secondary btn-sm" onclick="filterTeams()">🔍</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Table Container -->
      <div class="table-container fade-in">
        <table class="table" id="teamsTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>Team Name</th>
              <th>Leader</th>
              <th>Team Size</th>
              <th>Registration Date</th>
              <th>Current Round</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php include '../includes/admin/teams-participants-data.php'; ?>

            <?php foreach ($teams as $teamId => $team): ?>
            <tr data-round="round<?= $team['round_no'] ?>" 
                data-status="<?= strtolower($team['status']) ?>" 
                data-size="<?= $team['team_size'] ?? 0 ?>" 
                data-name="<?= htmlspecialchars($team['team_name']) ?>" 
                data-leader="<?= htmlspecialchars($team['leader_name']) ?>" > <!-- you can fill members later -->
                <td><?= $teamId ?></td>
                <td><strong><?= htmlspecialchars($team['team_name']) ?></strong></td>
                <td><?= htmlspecialchars($team['leader_name']) ?></td>
                <td><?= $team['team_size'] ?? 0 ?></td>
                <td><?= date('M d, Y', strtotime($team['created_at'])) ?></td>
                <td>Round <?= $team['round_no'] ?></td>
                <td>
                  <span class="badge <?= strtolower($team['status']) === 'active' ? 'badge-success' : 'badge-danger' ?>"><?= ucfirst(strtolower($team['status'])) ?></span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="view-team.php?teamId=<?= $teamId ?>" target="_blank" class="btn btn-primary btn-sm tooltip" data-tooltip="View Team">👁️</a>
                        <a href="#" class="btn btn-secondary btn-sm tooltip" data-tooltip="Edit Team" onclick="navigateTo('team-edit.html')" style="display: none;">✏️</a>
                        <button class="btn btn-danger btn-sm tooltip" data-tooltip="Delete Team" onclick="confirmDelete(this)" style="display: none;">🗑️</button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="mobile-cards fade-in">
        <!-- Card 1 -->
        <?php foreach ($teams as $teamId => $team): ?>
        <div class="team-card" data-round="round<?= $team['round_no'] ?>" data-status="<?= strtolower($team['status']) ?>" data-size="<?= $team['team_size'] ?? 0 ?>" data-name="<?= htmlspecialchars($team['team_name']) ?>" data-leader="<?= htmlspecialchars($team['leader_name']) ?>">
          <div class="team-card-header">
            <div>
              <h3 class="team-name"><?= htmlspecialchars($team['team_name']) ?></h3>
              <div class="team-leader">👤 <?= htmlspecialchars($team['leader_name']) ?></div>
            </div>
            <span class="badge badge-<?= strtolower($team['status']) === 'active' ? 'success' : 'danger' ?>"><?= ucfirst(strtolower($team['status'])) ?></span>
          </div>
          <div class="team-info">
            <div class="team-info-item">
              <span class="team-info-label">Team Size</span>
              <span class="team-info-value"><?= $team['team_size'] ?? 0 ?> members</span>
            </div>
            <div class="team-info-item">
              <span class="team-info-label">Registration</span>
              <span class="team-info-value"><?= date('M d, Y', strtotime($team['created_at'])) ?></span>
            </div>
            <div class="team-info-item">
              <span class="team-info-label">Current Round</span>
              <span class="team-info-value">Round <?= $team['round_no'] ?></span>
            </div>
          </div>
          <div class="action-buttons">
            <a href="view-team.php?teamId=<?= $team['id'] ?>" target="_blank" class="btn btn-primary btn-icon tooltip" data-tooltip="View Team">👁️</a>

            <a href="#" class="btn btn-secondary btn-icon tooltip" data-tooltip="Edit Team" onclick="navigateTo('team-edit.php?id=<?= $teamId ?>' )" style="display: none;">✏️</a>
            <button class="btn btn-danger btn-icon tooltip" data-tooltip="Delete Team" onclick="confirmDeleteTeam(<?= $teamId ?>)" style="display: none;">🗑️</button>
          </div>
        </div>
        <?php endforeach; ?>


      </div>
    </div>
  </main>

  <!-- Delete Confirmation Modal -->
  <div class="modal" id="deleteModal">
    <div class="modal-content">
      <h3 class="modal-title">⚠️ Delete Team</h3>
      <p class="modal-text">Are you sure you want to delete this team? This action cannot be undone.</p>
      <div class="modal-buttons">
        <button class="btn btn-secondary" onclick="cancelDelete()">Cancel</button>
        <button class="btn btn-danger" onclick="confirmDeleteAction()">Yes, Delete</button>
      </div>
    </div>
  </div>

  <script>
    let deleteTarget = null;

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

    // Mobile filters toggle - NO LONGER NEEDED
    function toggleMobileFilters() {
      // This function is no longer needed as we removed mobile filters
    }

    // Sync mobile and desktop filters - SIMPLIFIED
    function syncFilters() {
      // No longer needed as we use the same filters for both
      filterTeams();
    }

    // Navigation function
    function navigateTo(page) {
      console.log('Navigating to:', page);
      alert('Navigating to: ' + page);
    }

    // Download CSV function
    function downloadCSV() {
      const table = document.getElementById('teamsTable');
      const rows = table.querySelectorAll('tr');
      let csvContent = '';
      
      rows.forEach((row, index) => {
        const cells = row.querySelectorAll(index === 0 ? 'th' : 'td');
        const rowData = [];
        
        // Skip the last column (Actions)
        for (let i = 0; i < cells.length - 1; i++) {
          let cellText = cells[i].textContent.trim();
          // Escape quotes and wrap in quotes if contains comma
          if (cellText.includes(',') || cellText.includes('"')) {
            cellText = '"' + cellText.replace(/"/g, '""') + '"';
          }
          rowData.push(cellText);
        }
        
        csvContent += rowData.join(',') + '\n';
      });
      
      // Create and download file
      const blob = new Blob([csvContent], { type: 'text/csv' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'teams_participants.csv';
      a.click();
      window.URL.revokeObjectURL(url);
    }

    // Filter teams function
    function filterTeams() {
      const roundFilter = document.getElementById('roundFilter').value;
      const statusFilter = document.getElementById('statusFilter').value;
      const sizeFilter = document.getElementById('sizeFilter').value;
      const searchInput = document.getElementById('searchInput').value.toLowerCase();

      // Filter table rows
      const tableRows = document.querySelectorAll('#teamsTable tbody tr');
      const mobileCards = document.querySelectorAll('.team-card');

      // Filter table rows
      tableRows.forEach(row => {
        const round = row.dataset.round;
        const status = row.dataset.status;
        const size = row.dataset.size;
        const name = row.dataset.name;
        const leader = row.dataset.leader;
        const members = row.dataset.members;

        const roundMatch = roundFilter === 'all' || round === roundFilter;
        const statusMatch = statusFilter === 'all' || status === statusFilter;
        const sizeMatch = sizeFilter === 'all' || size === sizeFilter;
        const searchMatch = searchInput === '' || 
                           name.includes(searchInput) || 
                           leader.includes(searchInput) ||
                           members.includes(searchInput);

        if (roundMatch && statusMatch && sizeMatch && searchMatch) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });

      // Filter mobile cards
      mobileCards.forEach(card => {
        const round = card.dataset.round;
        const status = card.dataset.status;
        const size = card.dataset.size;
        const name = card.dataset.name;
        const leader = card.dataset.leader;
        const members = card.dataset.members;

        const roundMatch = roundFilter === 'all' || round === roundFilter;
        const statusMatch = statusFilter === 'all' || status === statusFilter;
        const sizeMatch = sizeFilter === 'all' || size === sizeFilter;
        const searchMatch = searchInput === '' || 
                           name.includes(searchInput) || 
                           leader.includes(searchInput) ||
                           members.includes(searchInput);

        if (roundMatch && statusMatch && sizeMatch && searchMatch) {
          card.style.display = '';
        } else {
          card.style.display = 'none';
        }
      });

      // Update mobile filters to match desktop - NO LONGER NEEDED
      // Removed as we now use the same filter system
    }

    // Delete confirmation functions
    function confirmDelete(button) {
      deleteTarget = button.closest('tr') || button.closest('.team-card');
      document.getElementById('deleteModal').classList.add('open');
    }

    function cancelDelete() {
      deleteTarget = null;
      document.getElementById('deleteModal').classList.remove('open');
    }

    function confirmDeleteAction() {
      if (deleteTarget) {
        deleteTarget.classList.add('hidden');
        deleteTarget = null;
      }
      document.getElementById('deleteModal').classList.remove('open');
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', (e) => {
      if (e.target === document.getElementById('deleteModal')) {
        cancelDelete();
      }
    });

    // Close dropdowns when clicking outside - SIMPLIFIED
    document.addEventListener('click', (event) => {
      const submissionsDropdown = document.getElementById('submissionsDropdown');
      const submissionsToggle = document.querySelector('.nav-dropdown-toggle');

      if (submissionsToggle && !submissionsToggle.contains(event.target)) {
        submissionsDropdown.classList.remove('open');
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

    // Search on Enter key
    document.getElementById('searchInput').addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        filterTeams();
      }
    });

    // Removed mobile-specific event listeners as they're no longer needed

    // Removed sync event listeners as we now use unified filters
  </script>
</body>
</html>