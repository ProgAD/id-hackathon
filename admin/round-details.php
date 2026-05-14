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
  <title>Rounds Details - ID Hackathon 2025</title>
  <meta name="description" content="Manage hackathon rounds for ID Hackathon 2025" />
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
    
    /* Cards */
    .card {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 1.5rem;
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
      margin-bottom: 1.5rem;
    }
    
    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    /* Round Cards */
    .round-card {
      position: relative;
    }
    
    .round-card.editing {
      border-color: #22d3ee;
      background: rgba(34, 211, 238, 0.05);
    }
    
    .round-number {
      position: absolute;
      top: -0.75rem;
      left: 1.5rem;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      color: #0f172a;
      padding: 0.25rem 0.75rem;
      border-radius: 1rem;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    /* Form Elements */
    .form-group {
      margin-bottom: 1.5rem;
    }
    
    .form-label {
      display: block;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: #f1f5f9;
    }
    
    .form-input, .form-textarea, .form-date {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 0.5rem;
      background: rgba(255, 255, 255, 0.1);
      color: #f1f5f9;
      font-size: 0.875rem;
      transition: all 0.2s ease;
      box-sizing: border-box;
    }
    
    .form-input:focus, .form-textarea:focus, .form-date:focus {
      outline: none;
      border-color: #22d3ee;
      box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
    }
    
    .form-input:disabled, .form-textarea:disabled, .form-date:disabled {
      background: rgba(255, 255, 255, 0.05);
      border-color: rgba(255, 255, 255, 0.1);
      color: #94a3b8;
    }
    
    .form-textarea {
      resize: vertical;
      min-height: 100px;
    }
    
    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 0.5rem;
      font-weight: 600;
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
      box-shadow: 0 10px 25px rgba(34, 211, 238, 0.2);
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
    
    .btn-success {
      background: rgba(16, 185, 129, 0.2);
      color: #10b981;
      border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .btn-success:hover {
      background: rgba(16, 185, 129, 0.3);
    }
    
    .btn-sm {
      padding: 0.5rem 1rem;
      font-size: 0.75rem;
    }
    
    /* Button Groups */
    .btn-group {
      display: flex;
      gap: 0.5rem;
      margin-top: 1rem;
    }
    
    .round-actions {
      display: flex;
      justify-content: flex-end;
      gap: 0.5rem;
      margin-top: 1.5rem;
    }
    
    /* Grid Layout */
    .grid {
      display: grid;
      gap: 1.5rem;
    }
    
    .grid-2 {
      grid-template-columns: repeat(2, 1fr);
    }
    
    /* Add New Round Section */
    .add-round-section {
      background: rgba(34, 211, 238, 0.1);
      border: 1px solid rgba(34, 211, 238, 0.3);
      border-radius: 1rem;
      padding: 2rem;
      margin-top: 2rem;
    }
    
    .add-round-title {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 1.5rem;
      color: #22d3ee;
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
    
    /* Typography */
    .heading-2 {
      font-size: 1.875rem;
      font-weight: 700;
      margin: 0 0 1rem;
    }
    
    .heading-3 {
      font-size: 1.25rem;
      font-weight: 600;
      margin: 0 0 0.5rem;
    }
    
    /* Spacing */
    .mb-4 { margin-bottom: 1rem; }
    .mb-8 { margin-bottom: 2rem; }
    .mt-4 { margin-top: 1rem; }
    .mt-8 { margin-top: 2rem; }
    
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
      
      .grid-2 {
        grid-template-columns: 1fr;
      }
      
      .card {
        padding: 1rem;
      }
      
      .page-title {
        font-size: 1.5rem;
      }
      
      .page-header {
        padding: 1.5rem;
      }
      
      .round-actions {
        flex-direction: column;
      }
      
      .btn-group {
        flex-direction: column;
      }
    }
    
    @media (max-width: 480px) {
      .main-content {
        padding: 0.5rem;
        margin-top: 80px;
      }
      
      .page-title {
        font-size: 1.25rem;
      }
      
      .page-header {
        padding: 1rem;
      }
      
      .modal-content {
        padding: 1.5rem;
        margin: 1rem;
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
    
    .pulse {
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.7; }
    }
  </style>
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/navigation.css">
</head>
<body>
  <!-- Navigation - Sidebar + Mobile view-->
  <?php $cpage = 'round-details.php'; include '../includes/admin_navigation.php'; ?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Header -->
      <section class="page-header fade-in">
        <h1 class="page-title">Manage Rounds</h1>
        <p class="page-subtitle">Create, edit, and manage hackathon rounds.</p>
      </section>

      <!-- Rounds Section -->
      <section class="fade-in" id="roundsContainer">
        <?php
          require_once '../config/db.php';

          $sql = "SELECT id, round_no, title, description, start_date, end_date FROM rounds ORDER BY round_no ASC";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $roundId     = $row['id'];
                  $roundNo     = $row['round_no'];
                  $title       = htmlspecialchars($row['title']);
                  $description = htmlspecialchars($row['description']);
                  $startDate   = $row['start_date'];
                  $endDate     = $row['end_date'];
                  ?>
                  
                  <div class="card round-card" data-round="<?php echo $roundNo; ?>">
                    <div class="round-number">Round <?php echo $roundNo; ?></div>
                    <form class="round-form" id="round-form-<?php echo $roundId; ?>" method="POST" action="../actions/admin/update_round.php">
                      
                      <input type="hidden" name="round_no" value="<?php echo $roundNo; ?>">

                      <div class="grid grid-2">
                        <div class="form-group">
                          <label class="form-label">Round Title</label>
                          <input type="text" class="form-input" name="round_title" value="<?php echo $title; ?>" disabled data-field="title">

                        </div>
                        <div class="form-group">
                          <label class="form-label">Start Date</label>
                          <input type="date" class="form-date" value="<?php echo $startDate; ?>" name="start_date" disabled data-field="startDate">

                        </div>
                      </div>
                      <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea class="form-textarea" name="round_desc" disabled data-field="description"><?php echo $description; ?></textarea>
                      </div>
                      <div class="form-group">
                        <label class="form-label">End Date</label>
                        <input type="date" class="form-date" value="<?php echo $endDate; ?>" name="end_date" disabled data-field="endDate">
                      </div>
                      <div class="round-actions">
                        <button type="button" class="btn btn-primary btn-sm edit-btn" onclick="editRound(<?php echo $roundId; ?>)">✏️ Edit</button>
                        <!-- <button type="button" class="btn btn-danger btn-sm" onclick="deleteRound(<?php echo $roundId; ?>)">🗑️ Delete</button> -->
                      </div>
                      <div class="btn-group edit-actions" id="edit-actions-<?php echo $roundId; ?>" style="display: none;">
                        <button type="submit" class="btn btn-success btn-sm">💾 Save</button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="cancelEdit(<?php echo $roundId; ?>)">❌ Cancel</button>
                      </div>
                    </form>
                  </div>

                  <?php
              }
          } else {
              echo "<p>No rounds available yet.</p>";
          }

          $conn->close();
          ?>

        
      </section>

      <!-- Add New Round Section -->
      <section class="add-round-section fade-in" style="display:none;">
        <h2 class="add-round-title">➕ Add New Round</h2>
        <form id="addRoundForm">
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Round Title</label>
              <input type="text" class="form-input" placeholder="Enter round title" required id="newRoundTitle">
            </div>
            <div class="form-group">
              <label class="form-label">Start Date</label>
              <input type="date" class="form-date" required id="newRoundStartDate">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea class="form-textarea" placeholder="Enter round description" required id="newRoundDescription"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">End Date</label>
            <input type="date" class="form-date" required id="newRoundEndDate">
          </div>
          <button type="submit" class="btn btn-primary">✨ Add Round</button>
        </form>
      </section>
    </div>
  </main>

  <!-- Success Modal -->
  <div class="modal" id="successModal">
    <div class="modal-content">
      <div class="modal-title">✅ Success!</div>
      <div class="modal-message" id="successMessage">Operation completed successfully.</div>
      <div class="modal-actions">
        <button class="btn btn-primary" onclick="closeModal('successModal')">OK</button>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal" id="deleteModal">
    <div class="modal-content">
      <div class="modal-title">⚠️ Confirm Delete</div>
      <div class="modal-message">Are you sure you want to delete this round? This action cannot be undone.</div>
      <div class="modal-actions">
        <button class="btn btn-danger" onclick="confirmDelete()">Delete</button>
        <button class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
      </div>
    </div>
  </div>

  <script>
    let editingRound = null;
    let originalData = {};
    let roundToDelete = null;
    let nextRoundNumber = 4;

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

    // Edit round function
    function editRound(roundNumber) {
      if (editingRound && editingRound !== roundNumber) {
        cancelEdit(editingRound);
      }

      editingRound = roundNumber;
      const roundCard = document.querySelector(`[data-round="${roundNumber}"]`);
      const inputs = roundCard.querySelectorAll('[data-field]');
      
      // Store original data
      originalData[roundNumber] = {};
      inputs.forEach(input => {
        originalData[roundNumber][input.dataset.field] = input.value;
        input.disabled = false;
      });

      // Show/hide buttons
      roundCard.querySelector('.round-actions').style.display = 'none';
      roundCard.querySelector('.edit-actions').style.display = 'flex';
      roundCard.classList.add('editing');
    }

    // Save round function
    function saveRound(roundNumber) {
      const roundCard = document.querySelector(`[data-round="${roundNumber}"]`);
      const inputs = roundCard.querySelectorAll('[data-field]');
      
      // Validate form
      let isValid = true;
      inputs.forEach(input => {
        if (!input.value.trim()) {
          isValid = false;
        }
      });

      if (!isValid) {
        alert('Please fill in all fields.');
        return;
      }

      // Validate dates
      const startDate = roundCard.querySelector('[data-field="startDate"]').value;
      const endDate = roundCard.querySelector('[data-field="endDate"]').value;
      
      if (new Date(startDate) >= new Date(endDate)) {
        alert('End date must be after start date.');
        return;
      }

      // Disable inputs
      inputs.forEach(input => {
        input.disabled = true;
      });

      // Show/hide buttons
      roundCard.querySelector('.round-actions').style.display = 'flex';
      roundCard.querySelector('.edit-actions').style.display = 'none';
      roundCard.classList.remove('editing');

      editingRound = null;
      delete originalData[roundNumber];

      // Show success message
      showSuccessModal('Round updated successfully!');
    }

    // Cancel edit function
    function cancelEdit(roundNumber) {
      const roundCard = document.querySelector(`[data-round="${roundNumber}"]`);
      const inputs = roundCard.querySelectorAll('[data-field]');
      
      // Restore original data
      inputs.forEach(input => {
        input.value = originalData[roundNumber][input.dataset.field];
        input.disabled = true;
      });

      // Show/hide buttons
      roundCard.querySelector('.round-actions').style.display = 'flex';
      roundCard.querySelector('.edit-actions').style.display = 'none';
      roundCard.classList.remove('editing');

      editingRound = null;
      delete originalData[roundNumber];
    }

    // Delete round function
    function deleteRound(roundNumber) {
      roundToDelete = roundNumber;
      document.getElementById('deleteModal').classList.add('show');
    }

    // Confirm delete function
    function confirmDelete() {
      if (roundToDelete) {
        const roundCard = document.querySelector(`[data-round="${roundToDelete}"]`);
        roundCard.remove();
        
        // Update round numbers for remaining rounds
        updateRoundNumbers();
        
        roundToDelete = null;
        closeModal('deleteModal');
        showSuccessModal('Round deleted successfully!');
      }
    }

    // Update round numbers after deletion
    function updateRoundNumbers() {
      const roundCards = document.querySelectorAll('.round-card');
      roundCards.forEach((card, index) => {
        const newRoundNumber = index + 1;
        card.dataset.round = newRoundNumber;
        card.querySelector('.round-number').textContent = `Round ${newRoundNumber}`;
        
        // Update onclick handlers
        const editBtn = card.querySelector('.edit-btn');
        const deleteBtn = card.querySelector('[onclick*="deleteRound"]');
        const saveBtn = card.querySelector('[onclick*="saveRound"]');
        const cancelBtn = card.querySelector('[onclick*="cancelEdit"]');
        
        editBtn.onclick = () => editRound(newRoundNumber);
        deleteBtn.onclick = () => deleteRound(newRoundNumber);
        saveBtn.onclick = () => saveRound(newRoundNumber);
        cancelBtn.onclick = () => cancelEdit(newRoundNumber);
      });
      
      nextRoundNumber = roundCards.length + 1;
    }

    // Add new round function
    document.getElementById('addRoundForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const title = document.getElementById('newRoundTitle').value.trim();
      const description = document.getElementById('newRoundDescription').value.trim();
      const startDate = document.getElementById('newRoundStartDate').value;
      const endDate = document.getElementById('newRoundEndDate').value;

      if (!title || !description || !startDate || !endDate) {
        alert('Please fill in all fields.');
        return;
      }

      if (new Date(startDate) >= new Date(endDate)) {
        alert('End date must be after start date.');
        return;
      }

      // Create new round card
      const roundsContainer = document.getElementById('roundsContainer');
      const newRoundCard = document.createElement('div');
      newRoundCard.className = 'card round-card';
      newRoundCard.dataset.round = nextRoundNumber;
      
      newRoundCard.innerHTML = `
        <div class="round-number">Round ${nextRoundNumber}</div>
        <form class="round-form">
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Round Title</label>
              <input type="text" class="form-input" value="${title}" disabled data-field="title">
            </div>
            <div class="form-group">
              <label class="form-label">Start Date</label>
              <input type="date" class="form-date" value="${startDate}" disabled data-field="startDate">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea class="form-textarea" disabled data-field="description">${description}</textarea>
          </div>
          <div class="form-group">
            <label class="form-label">End Date</label>
            <input type="date" class="form-date" value="${endDate}" disabled data-field="endDate">
          </div>
          <div class="round-actions">
            <button type="button" class="btn btn-primary btn-sm edit-btn" onclick="editRound(${nextRoundNumber})">✏️ Edit</button>
            <button type="button" class="btn btn-danger btn-sm" onclick="deleteRound(${nextRoundNumber})">🗑️ Delete</button>
          </div>
          <div class="btn-group edit-actions" style="display: none;">
            <button type="button" class="btn btn-success btn-sm" onclick="saveRound(${nextRoundNumber})">💾 Save</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="cancelEdit(${nextRoundNumber})">❌ Cancel</button>
          </div>
        </form>
      `;

      roundsContainer.appendChild(newRoundCard);
      nextRoundNumber++;

      // Reset form
      this.reset();
      
      // Scroll to new round
      newRoundCard.scrollIntoView({ behavior: 'smooth' });
      
      // Show success message
      showSuccessModal('New round added successfully!');
    });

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

    // Close dropdowns when clicking outside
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

    // Handle escape key to cancel editing
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        if (editingRound) {
          cancelEdit(editingRound);
        }
        // Close any open modals
        document.querySelectorAll('.modal.show').forEach(modal => {
          modal.classList.remove('show');
        });
      }
    });

    // Auto-resize textareas
    document.addEventListener('input', (event) => {
      if (event.target.classList.contains('form-textarea')) {
        event.target.style.height = 'auto';
        event.target.style.height = event.target.scrollHeight + 'px';
      }
    });

    // Initialize textarea heights
    document.querySelectorAll('.form-textarea').forEach(textarea => {
      textarea.style.height = textarea.scrollHeight + 'px';
    });
  </script>
</body>
</html>