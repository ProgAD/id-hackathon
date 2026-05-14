<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../actions/auth/logout.php");
    exit();
}

$adminId = intval($_SESSION['id']);
$email = $_SESSION['email'];
$role = $_SESSION['role'];
// include '../includes/admin/current_roundno.php';
// now we have current round number in $currentRound

include '../includes/admin/teams_stats.php';


// now we have totalTeams, totalParticipants, currentTeams, currentParticipants.

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard - ID Hackathon 2025</title>
  <meta name="description" content="Admin dashboard for ID Hackathon 2025" />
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
    
    /* Greeting Section */
    .greeting-header {
      background: linear-gradient(135deg, rgba(34, 211, 238, 0.1), rgba(37, 99, 235, 0.1));
      border: 1px solid rgba(34, 211, 238, 0.3);
      border-radius: 1rem;
      padding: 2rem;
      margin-bottom: 2rem;
      backdrop-filter: blur(10px);
      text-align: center;
    }
    
    .greeting-text {
      font-size: 2rem;
      font-weight: 700;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 0;
    }
    
    .greeting-subtext {
      font-size: 1rem;
      color: #cbd5e1;
      margin-top: 0.5rem;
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
    }
    
    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    .card-clickable {
      cursor: pointer;
    }
    
    .stat-card {
      text-align: center;
      background: linear-gradient(135deg, rgba(34, 211, 238, 0.1), rgba(37, 99, 235, 0.1));
      border: 1px solid rgba(34, 211, 238, 0.3);
    }
    
    .stat-number {
      font-size: 2.5rem;
      font-weight: 800;
      color: #22d3ee;
      margin-bottom: 0.5rem;
    }
    
    .stat-label {
      font-size: 1rem;
      color: #cbd5e1;
      font-weight: 500;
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
    
    /* Status Indicators */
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
    
    .badge-warning {
      background: rgba(245, 158, 11, 0.2);
      color: #f59e0b;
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
    
    /* Grid Layout */
    .grid {
      display: grid;
      gap: 1.5rem;
    }
    
    .grid-2 {
      grid-template-columns: repeat(2, 1fr);
    }
    
    .grid-3 {
      grid-template-columns: repeat(3, 1fr);
    }
    
    .grid-4 {
      grid-template-columns: repeat(4, 1fr);
    }
    
    /* Progress Bar */
    .progress-bar {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      height: 0.5rem;
      overflow: hidden;
      margin: 0.5rem 0;
    }
    
    .progress-fill {
      height: 100%;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      border-radius: 1rem;
      transition: width 0.3s ease;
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
      
      .grid-2,
      .grid-3,
      .grid-4 {
        grid-template-columns: 1fr;
      }
      
      .card {
        padding: 1rem;
      }
      
      .stat-number {
        font-size: 2rem;
      }
      
      .greeting-text {
        font-size: 1.5rem;
      }
      
      .greeting-header {
        padding: 1.5rem;
      }
    }
    
    @media (max-width: 480px) {
      .main-content {
        padding: 0.5rem;
        margin-top: 80px;
      }
      
      .greeting-text {
        font-size: 1.25rem;
      }
      
      .greeting-header {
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
  <?php $cpage = 'dashboard.php'; include '../includes/admin_navigation.php'; ?>



  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Greeting Header -->
      <section class="greeting-header fade-in">
        <h1 class="greeting-text">Welcome Admin 👋</h1>
        <p class="greeting-subtext">Manage your hackathon with ease and stay on top of all activities</p>
      </section>
      
      <!-- Status Cards Section -->
      <section class="mb-8 fade-in">
        <div class="grid grid-4">
          <div class="card stat-card card-clickable">
            <div class="stat-number"><?php echo $totalTeams; ?></div>

            <div class="stat-label">Total Teams</div>
          </div>
          <div class="card stat-card card-clickable">
            <div class="stat-number"><?php echo $totalParticipants; ?></div>

            <div class="stat-label">Total Participants</div>
          </div>
          <div class="card stat-card card-clickable">
            <div class="stat-number"><?php echo $currentTeams; ?></div>

            <div class="stat-label">Teams in Current Round</div>
          </div>
          <div class="card stat-card card-clickable">
            <div class="stat-number"><?php echo $currentParticipants; ?></div>

            <div class="stat-label">Participants in Current Round</div>
          </div>
        </div>
      </section>

      <!-- Current Round Status Section -->
      <section class="mb-8 fade-in">
        <h2 class="heading-2">Current Round Status </h2>
        <?php if($currentRound == 0): ?>
            <h2 style="color: #ef4444; font-size: 1.875rem; font-weight: 700; margin: 0 0 1rem;" align="center">No Round is Running</h2>
        <?php else: ?>
            <?php include '../includes/admin/current_round_card.php'; ?>
        <?php endif; ?>
        

      </section>

      <!-- Manage Submissions Section -->
      <section class="mb-8 fade-in">
        <h2 class="heading-2">Manage Submissions</h2>
        <div class="grid grid-3">
          <?php include '../includes/admin/rounds_cards.php';?>
        </div>
      </section>

      <!-- Quick Actions Section -->
      <section class="mb-8 fade-in">
        <h2 class="heading-2">Quick Actions</h2>
        <div class="grid grid-3">
          <button class="btn btn-primary" onclick="window.location.href='post-announcements.html'">
            📢 Announcements
          </button>
          <button class="btn btn-secondary" onclick="window.location.href='faqs.html'">
            ❓ FAQs
          </button>
          <button class="btn btn-secondary" onclick="window.location.href='messages.html'">
            💬 Messages
          </button>
        </div>
      </section>

      <!-- Recent Activity Feed -->
      <!-- <section class="fade-in">
        <div class="mt-8">
          <h2 class="heading-2">Recent Activity</h2>
          <div class="card">
            <div style="max-height: 300px; overflow-y: auto;">
              <div style="padding: 0.75rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <span style="font-weight: 500;">Team Innovators submitted Round 1 presentation</span>
                  <span style="font-size: 0.75rem; color: #94a3b8;">2 hours ago</span>
                </div>
              </div>
              <div style="padding: 0.75rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <span style="font-weight: 500;">New team "Code Warriors" registered</span>
                  <span style="font-size: 0.75rem; color: #94a3b8;">4 hours ago</span>
                </div>
              </div>
              <div style="padding: 0.75rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <span style="font-weight: 500;">Round 1 deadline extended announcement posted</span>
                  <span style="font-size: 0.75rem; color: #94a3b8;">6 hours ago</span>
                </div>
              </div>
              <div style="padding: 0.75rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <span style="font-weight: 500;">Team TechVision submitted late Round 1 documents</span>
                  <span style="font-size: 0.75rem; color: #94a3b8;">8 hours ago</span>
                </div>
              </div>
              <div style="padding: 0.75rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <span style="font-weight: 500;">FAQ section updated with 5 new questions</span>
                  <span style="font-size: 0.75rem; color: #94a3b8;">1 day ago</span>
                </div>
              </div>
              <div style="padding: 0.75rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <span style="font-weight: 500;">System maintenance completed successfully</span>
                  <span style="font-size: 0.75rem; color: #94a3b8;">2 days ago</span>
                </div>
              </div>
            </div>
            <div class="mt-4" style="text-align: center;">
              <a href="#" style="color: #22d3ee; text-decoration: none; font-size: 0.875rem;">
                View All Activity →
              </a>
            </div>
          </div>
        </div>
      </section> -->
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

    // Close dropdowns when clicking outside
    document.addEventListener('click', (event) => {
      const submissionsDropdown = document.getElementById('submissionsDropdown');
      const submissionsToggle = document.querySelector('.nav-dropdown-toggle');

      if (!submissionsToggle.contains(event.target)) {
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

    // Animate progress bars on load
    setTimeout(() => {
      document.querySelectorAll('.progress-fill').forEach(fill => {
        const width = fill.style.width;
        fill.style.width = '0%';
        setTimeout(() => {
          fill.style.width = width;
        }, 100);
      });
    }, 500);

    // Add some interactivity to cards
    document.querySelectorAll('.card-clickable').forEach(card => {
      card.addEventListener('mouseenter', () => {
        card.style.transform = 'translateY(-4px)';
        card.style.boxShadow = '0 15px 35px rgba(0, 0, 0, 0.3)';
      });
      
      card.addEventListener('mouseleave', () => {
        card.style.transform = 'translateY(-2px)';
        card.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.2)';
      });
    });

    // Simulate real-time updates
    function simulateRealTimeUpdates() {
      // Update submission count occasionally
      const submissionBadge = document.querySelector('.badge-warning');
      if (submissionBadge && submissionBadge.textContent.includes('/')) {
        const currentCount = parseInt(submissionBadge.textContent.split('/')[0]);
        if (currentCount < 100 && Math.random() > 0.7) {
          const newCount = Math.min(100, currentCount + 1);
          submissionBadge.textContent = `${newCount} / 100`;
          
          // Update progress bar
          const progressFill = document.querySelector('.progress-fill');
          if (progressFill) {
            progressFill.style.width = `${newCount}%`;
          }
          
          // Update percentage text
          const percentageText = progressFill.parentElement.nextElementSibling;
          if (percentageText) {
            percentageText.textContent = `${newCount}% Complete`;
          }
        }
      }
    }

    // Run real-time updates every 30 seconds
    setInterval(simulateRealTimeUpdates, 30000);
  </script>
</body>
</html>