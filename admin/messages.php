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
  <title>Messages - ID Hackathon 2025</title>
  <meta name="description" content="Messages and queries management for ID Hackathon 2025" />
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
      margin-bottom: 2rem;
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
    
    .page-description {
      color: #94a3b8;
      font-size: 1rem;
      margin: 0;
    }

    /* Tabs */
    .tabs-container {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      backdrop-filter: blur(10px);
      overflow: hidden;
      margin-bottom: 2rem;
    }

    .tabs-nav {
      display: flex;
      background: rgba(30, 41, 59, 0.8);
    }

    .tab-button {
      flex: 1;
      padding: 1rem 1.5rem;
      background: none;
      border: none;
      color: #94a3b8;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s ease;
      position: relative;
    }

    .tab-button.active {
      color: #22d3ee;
      background: rgba(34, 211, 238, 0.1);
    }

    .tab-button.active::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
    }

    .tab-content {
      display: none;
      padding: 1.5rem;
    }

    .tab-content.active {
      display: block;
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
      min-width: 900px;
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
      vertical-align: top;
    }
    
    .table tr:nth-child(even) {
      background: rgba(15, 23, 42, 0.3);
    }
    
    .table tr:hover {
      background: rgba(34, 211, 238, 0.05);
    }

    /* Message content */
    .message-content {
      max-width: 300px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .message-content.expanded {
      white-space: normal;
      max-width: none;
    }

    .expand-indicator {
      color: #22d3ee;
      font-size: 0.875rem;
      font-weight: 500;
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
    
    .badge-pending {
      background: rgba(251, 191, 36, 0.2);
      color: #f59e0b;
    }
    
    /* Action Buttons */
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
      font-size: 0.875rem;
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

    .btn-success {
      background: rgba(16, 185, 129, 0.2);
      color: #10b981;
      border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .btn-success:hover {
      background: rgba(16, 185, 129, 0.3);
    }
    
    .btn-sm {
      padding: 0.375rem 0.75rem;
      font-size: 0.75rem;
    }
    
    /* Mobile Cards */
    .mobile-cards {
      display: none;
    }
    
    .message-card {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 1.5rem;
      margin-bottom: 1rem;
      backdrop-filter: blur(10px);
    }
    
    .message-card-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1rem;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    
    .message-sender {
      font-size: 1.125rem;
      font-weight: 600;
      margin: 0;
    }
    
    .message-date {
      font-size: 0.875rem;
      color: #94a3b8;
    }
    
    .message-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
      margin-bottom: 1rem;
    }
    
    .message-info-item {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    
    .message-info-label {
      font-size: 0.75rem;
      color: #94a3b8;
      font-weight: 500;
    }
    
    .message-info-value {
      font-size: 0.875rem;
      font-weight: 500;
    }

    .message-text {
      background: rgba(15, 23, 42, 0.5);
      padding: 1rem;
      border-radius: 0.5rem;
      border-left: 3px solid #22d3ee;
      margin-bottom: 1rem;
      line-height: 1.6;
    }

    .message-actions {
      display: flex;
      justify-content: center;
      gap: 0.5rem;
    }

    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: #94a3b8;
    }

    .empty-state-icon {
      font-size: 3rem;
      margin-bottom: 1rem;
    }

    .empty-state-title {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: #cbd5e1;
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

      .tabs-nav {
        flex-direction: column;
      }

      .tab-button {
        text-align: left;
      }

      .tab-content {
        padding: 1rem;
      }
      
      .table-container {
        display: none;
      }
      
      .mobile-cards {
        display: block;
      }

      .message-info {
        grid-template-columns: 1fr;
      }
    }
    
    @media (max-width: 480px) {
      .main-content {
        padding: 0.5rem;
        margin-top: 80px;
      }
      
      .message-card {
        padding: 1rem;
      }

      .tabs-container {
        margin-bottom: 1rem;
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
  <?php $cpage = 'message.php'; include '../includes/admin_navigation.php'; ?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Header -->
      <div class="page-header fade-in">
        <h1 class="page-title">Messages / Queries from Participants</h1>
        <p class="page-description">View and manage all participant queries. Mark messages as replied once handled.</p>
      </div>
      
      <?php include '../includes/admin/fetch_messages.php'; ?>
      <!-- Tabs Container -->
      <div class="tabs-container fade-in">
        <div class="tabs-nav">
          <button class="tab-button active" onclick="switchTab('not-replied')">
            Not Replied (<?php echo $countNotReplied; ?>)
          </button>
          <button class="tab-button" onclick="switchTab('replied')">
            Replied (<?php echo $countReplied; ?>)


          </button>
        </div>

        <!-- Not Replied Tab -->
        <div class="tab-content active" id="not-replied-content">
          <!-- Desktop Table -->
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Date & Time</th>
                  <th>Sender Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Message</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="not-replied-table">
                <?php if (!empty($notRepliedMessages)): ?>
                <?php foreach ($notRepliedMessages as $msg): ?>
                <tr data-message-id="<?= $msg['id'] ?>">
                    <td>
                        <?= date('d M Y', strtotime($msg['created_at'])) ?><br>
                        <small style="color: #94a3b8;">
                            <?= date('h:i A', strtotime($msg['created_at'])) ?>
                        </small>
                    </td>
                    <td><strong><?= htmlspecialchars($msg['sender_name']) ?></strong></td>
                    <td><?= htmlspecialchars($msg['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($msg['phone'] ?? '-') ?></td>
                    <td>
                        <div class="message-content" onclick="toggleMessage(this)">
                            <?= nl2br(htmlspecialchars($msg['message'])) ?>
                        </div>
                    </td>
                    <td>
                        <button class="btn btn-success btn-sm" onclick="markAsReplied(<?= $msg['id'] ?>)">
                            ✓ Mark as Replied
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                      <td colspan="6" style="text-align:center; color:#94a3b8;">No pending messages to display.</td>
                  </tr>
                <?php endif; ?>

              </tbody>
            </table>
          </div>

          <!-- Mobile Cards -->
          <div class="mobile-cards" id="not-replied-cards">
            <!-- Card 1 -->
            <?php if (!empty($notRepliedMessages)): ?>
                <?php foreach ($notRepliedMessages as $msg): ?>
                    <div class="message-card" data-message-id="<?= $msg['id'] ?>">
                        <div class="message-card-header">
                            <h3 class="message-sender"><?= htmlspecialchars($msg['sender_name']) ?></h3>
                            <div class="message-date">
                                <?= date('d M Y, h:i A', strtotime($msg['created_at'])) ?>
                            </div>
                        </div>
                        
                        <div class="message-info">
                            <div class="message-info-item">
                                <span class="message-info-label">Email</span>
                                <span class="message-info-value"><?= htmlspecialchars($msg['email'] ?? '-') ?></span>
                            </div>
                            <div class="message-info-item">
                                <span class="message-info-label">Phone</span>
                                <span class="message-info-value"><?= htmlspecialchars($msg['phone'] ?? '-') ?></span>
                            </div>
                        </div>

                        <div class="message-text">
                            <?= nl2br(htmlspecialchars($msg['message'])) ?>
                        </div>

                        <div class="message-actions">
                            <button class="btn btn-success btn-sm" onclick="markAsReplied(<?= $msg['id'] ?>)">
                                ✓ Mark as Replied
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; color:#94a3b8;">No pending messages 🎉</p>
            <?php endif; ?>
          </div>
        </div>

        <!-- Replied Tab -->
        <div class="tab-content" id="replied-content">
          <!-- Desktop Table -->
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Date & Time</th>
                  <th>Sender Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Message</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody id="replied-table">
                <?php if (!empty($repliedMessages)): ?>
                  <?php foreach ($repliedMessages as $msg): ?>
                      <tr data-message-id="<?= $msg['id'] ?>">
                          <td>
                              <?= date('d M Y', strtotime($msg['created_at'])) ?><br>
                              <small style="color: #94a3b8;">
                                  <?= date('h:i A', strtotime($msg['created_at'])) ?>
                              </small>
                          </td>
                          <td><strong><?= htmlspecialchars($msg['sender_name']) ?></strong></td>
                          <td><?= htmlspecialchars($msg['email'] ?? '-') ?></td>
                          <td><?= htmlspecialchars($msg['phone'] ?? '-') ?></td>
                          <td>
                              <div class="message-content" onclick="toggleMessage(this)">
                                  <?= htmlspecialchars($msg['message']) ?>
                              </div>
                          </td>
                          <td>
                              <span class="badge badge-success">✓ Replied</span>
                          </td>
                      </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                      <td colspan="6" style="text-align:center; color:#94a3b8;">No replied messages yet.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <!-- Mobile Cards -->
          <div class="mobile-cards" id="replied-cards">
            <!-- Card 1 -->
            <?php if (!empty($repliedMessages)): ?>
              <?php foreach ($repliedMessages as $msg): ?>
                  <div class="message-card" data-message-id="<?= $msg['id'] ?>">
                      <div class="message-card-header">
                          <h3 class="message-sender"><?= htmlspecialchars($msg['sender_name']) ?></h3>
                          <div class="message-date">
                              <?= date('d M Y, h:i A', strtotime($msg['created_at'])) ?>
                          </div>
                      </div>

                      <div class="message-info">
                          <div class="message-info-item">
                              <span class="message-info-label">Email</span>
                              <span class="message-info-value"><?= htmlspecialchars($msg['email'] ?? '-') ?></span>
                          </div>
                          <div class="message-info-item">
                              <span class="message-info-label">Phone</span>
                              <span class="message-info-value"><?= htmlspecialchars($msg['phone'] ?? '-') ?></span>
                          </div>
                      </div>

                      <div class="message-text">
                          <?= nl2br(htmlspecialchars($msg['message'])) ?>
                      </div>

                      <div class="message-actions">
                          <span class="badge badge-success">✓ Replied</span>
                      </div>
                  </div>
            <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; color:#94a3b8;">No replied messages yet.</p>
            <?php endif; ?>

          </div>

          <!-- Empty state when no replied messages -->
          <!-- <div class="empty-state" id="replied-empty" style="display: none;">
            <div class="empty-state-icon">✓</div>
            <div class="empty-state-title">All Caught Up!</div>
            <div>No replied messages yet.</div>
          </div> -->
        </div>
      </div>
    </div>
  </main>

  <script>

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

    // Tab switching
    function switchTab(tabName) {
      // Remove active class from all tab buttons and content
      document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

      // Add active class to clicked tab button
      event.target.classList.add('active');

      // Show corresponding content
      if (tabName === 'not-replied') {
        document.getElementById('not-replied-content').classList.add('active');
      } else if (tabName === 'replied') {
        document.getElementById('replied-content').classList.add('active');
      }
    }

    // Toggle message expansion in table
    function toggleMessage(element) {
      element.classList.toggle('expanded');
      const indicator = element.querySelector('.expand-indicator');
      if (indicator) {
        if (element.classList.contains('expanded')) {
          indicator.textContent = ' ...click to collapse';
        } else {
          indicator.textContent = ' ...click to expand';
        }
      }
    }

    // Mark message as replied
    function markAsReplied(messageId) {
      // Just send request — no need to hide elements if page reloads
      fetch('../actions/admin/mark_message_replied.php', {

        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ messageId: messageId })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Message marked as replied successfully!');
          window.location.reload(); // refresh page
        } else {
          alert('Failed to update message status.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Something went wrong!');
      });
    }


  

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
  </script>
</body>
</html>