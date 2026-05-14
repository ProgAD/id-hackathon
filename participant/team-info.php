<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit();
}

$teamId = $_SESSION['id'];
$teamName = $_SESSION['teamName'];
$teamSize = intval($_SESSION['teamSize']);

$email = $_SESSION['email'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Team Info - ID Hackathon 2025</title>
  <meta name="description" content="Team information page for ID Hackathon 2025" />
  <meta name="theme-color" content="#0ea5e9" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    html { scroll-behavior: smooth; }
    body { 
      font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji';
      margin: 0;
      padding: 0;
      background: #0f172a;
      color: #f1f5f9;
      line-height: 1.6;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1rem;
    }
    
    /* Sidebar Navigation */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 280px;
      height: 100vh;
      background: rgba(30, 41, 59, 0.95);
      backdrop-filter: blur(10px);
      border-right: 1px solid rgba(255, 255, 255, 0.1);
      padding: 2rem 0;
      z-index: 1000;
      transition: transform 0.3s ease;
    }
    
    .sidebar-header {
      padding: 0 2rem 2rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .logo {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    
    .logo-icon {
      width: 2.5rem;
      height: 2.5rem;
      border-radius: 0.75rem;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      padding: 2px;
    }
    
    .logo-icon-inner {
      width: 100%;
      height: 100%;
      border-radius: 10px;
      background: #0f172a;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      font-weight: 900;
    }
    
    .logo-text {
      font-size: 1.125rem;
      font-weight: 600;
      letter-spacing: -0.025em;
    }
    
    .nav-menu {
      padding: 2rem 0;
    }
    
    .nav-item {
      display: block;
      padding: 0.75rem 2rem;
      color: #cbd5e1;
      text-decoration: none;
      transition: all 0.2s ease;
      border-left: 3px solid transparent;
    }
    
    .nav-item:hover, .nav-item.active {
      background: rgba(34, 211, 238, 0.1);
      color: #22d3ee;
      border-left-color: #22d3ee;
    }
    
    /* Main Content */
    .main-content {
      margin-left: 280px;
      min-height: 100vh;
      padding: 2rem;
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
    }
    
    .mobile-nav-header {
      display: flex;
      align-items: center;
      justify-content: between;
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
    }
    
    .glass-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
    }
    
    /* Typography */
    .heading-1 {
      font-size: 2.5rem;
      font-weight: 800;
      margin: 0 0 2rem;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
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
    
    /* Team Summary */
    .team-summary {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 1.5rem;
      margin-bottom: 2rem;
      backdrop-filter: blur(10px);
    }
    
    .summary-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 1rem;
    }
    
    .summary-item:last-child {
      margin-bottom: 0;
    }
    
    .summary-icon {
      width: 2.5rem;
      height: 2.5rem;
      border-radius: 0.5rem;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      flex-shrink: 0;
    }
    
    .summary-content h3 {
      margin: 0;
      font-weight: 600;
      font-size: 1.125rem;
    }
    
    .summary-content p {
      margin: 0;
      color: #cbd5e1;
      font-size: 0.9rem;
    }
    
    /* Team Members Table (Desktop) */
    .team-table {
      width: 100%;
      border-collapse: collapse;
      background: rgba(51, 65, 85, 0.6);
      border-radius: 1rem;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
    }
    
    .team-table th,
    .team-table td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .team-table th {
      background: rgba(34, 211, 238, 0.1);
      font-weight: 600;
      color: #22d3ee;
      font-size: 0.875rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    
    .team-table tbody tr:hover {
      background: rgba(255, 255, 255, 0.02);
    }
    
    .team-table tbody tr:last-child td {
      border-bottom: none;
    }
    
    /* Leader Badge */
    .leader-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      color: #0f172a;
      padding: 0.25rem 0.75rem;
      border-radius: 1rem;
      font-size: 0.75rem;
      font-weight: 700;
      margin-left: 0.5rem;
    }
    
    .member-name {
      font-weight: 600;
      color: #f1f5f9;
    }
    
    .leader-name {
      font-weight: 700;
      color: #22d3ee;
    }
    
    /* Team Member Cards (Mobile) */
    .team-cards {
      display: none;
      gap: 1.5rem;
    }
    
    .member-card {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 1.5rem;
      backdrop-filter: blur(10px);
    }
    
    .member-card.leader {
      border-color: #22d3ee;
      background: rgba(34, 211, 238, 0.05);
    }
    
    .member-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .member-details {
      display: grid;
      gap: 0.75rem;
    }
    
    .detail-row {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .detail-label {
      font-size: 0.875rem;
      color: #94a3b8;
      font-weight: 500;
      min-width: 80px;
    }
    
    .detail-value {
      color: #f1f5f9;
      font-weight: 500;
    }
    
    /* Spacing */
    .mb-2 { margin-bottom: 0.5rem; }
    .mb-4 { margin-bottom: 1rem; }
    .mb-6 { margin-bottom: 1.5rem; }
    .mb-8 { margin-bottom: 2rem; }
    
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
        padding: 1rem;
        padding-top: 100px;
      }
      
      .mobile-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      
      .heading-1 {
        font-size: 2rem;
      }
      
      .card {
        padding: 1rem;
      }
      
      .team-summary {
        padding: 1rem;
      }
      
      /* Show cards, hide table */
      .team-table-container {
        display: none;
      }
      
      .team-cards {
        display: flex;
        flex-direction: column;
      }
    }
    
    @media (max-width: 480px) {
      .heading-1 {
        font-size: 1.75rem;
      }
      
      .main-content {
        padding: 0.5rem;
        padding-top: 100px;
      }
      
      .summary-item {
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
      }
      
      .summary-icon {
        margin-bottom: 0.5rem;
      }
    }
    
    /* Show table on desktop, hide cards */
    @media (min-width: 769px) {
      .team-table-container {
        display: block;
      }
      
      .team-cards {
        display: none;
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
  <!-- Navigation Sidebar + Mobile view-->
  <?php $cpage = 'team-info.php';?>
  <?php include '../includes/participant_navigation.php'; ?>


  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Title -->
      <section class="mb-8 fade-in">
        <h1 class="heading-1">Team Information</h1>
      </section>
      <?php
        require '../config/db.php';
        $tstmt = $conn->prepare("SELECT problemId FROM teams WHERE id = ?");
        $tstmt->bind_param("i", $teamId);
        $tstmt->execute();
        $result = $tstmt->get_result();
        $team = $result->fetch_assoc();
        $tstmt->close();
        $pId = $team['problemId'];

        // Find Problem statement
        $pstmt = $conn->prepare("SELECT id, title FROM problems WHERE id = ?");
        $pstmt->bind_param("i", $pId);
        $pstmt->execute();
        $result = $pstmt->get_result();
        $problem = $result->fetch_assoc();
        $pstmt->close();
      ?>
      <!-- Team Summary Section -->
      <section class="mb-8 fade-in">
        <div class="team-summary">
          <div class="summary-item">
            <div class="summary-icon">👥</div>
            <div class="summary-content">
              <h3><?php echo $teamName;?></h3>
              <p>Official team name registered for ID Hackathon 2025</p>
            </div>
          </div>
          <div class="summary-item">
            <div class="summary-icon">👤</div>
            <div class="summary-content">
              <h3><?php echo $teamSize;?> Members (including Leader)</h3>
              <!-- <p>Team consists of 1 team leader and 2 active members</p> -->
            </div>
          </div>
          <div class="summary-item">
            <div class="summary-icon">🎯</div>
            <div class="summary-content">
              <h3>Problem ID : <?php echo $team['problemId'];?></h3>
              <p><?php echo $problem['title'];?></p>
            </div>
          </div>
        </div>
      </section>

      <!-- Team Members Section -->
      <section class="fade-in">
        <h2 class="heading-2 mb-6">Team Members</h2>
        
        <!-- Desktop Table View -->
        <div class="team-table-container">
          <table class="team-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>College</th>
                <th>Year</th>
                <th>Department</th>
              </tr>
            </thead>
            <tbody>

            <?php include '../includes/participant/fetch_team_data.php'; ?>
            <?php if ($leader): ?>
                <tr>
                    <td>
                        <span class="leader-name"><?= htmlspecialchars($leader['name']) ?></span>
                        <span class="leader-badge">👑 Leader</span>
                    </td>
                    <td><?= htmlspecialchars($leader['email']) ?></td>
                    <td><?= htmlspecialchars($leader['phone']) ?></td>
                    <td><?= htmlspecialchars($leader['college']) ?></td>
                    <td><?= htmlspecialchars($leader['year']) ?> Year</td>
                    <td><?= htmlspecialchars($leader['department']) ?></td>
                </tr>
            <?php endif; ?>

            <?php foreach ($members as $member): ?>
                <tr>
                    <td><span class="member-name"><?= htmlspecialchars($member['name']) ?></span></td>
                    <td><?= htmlspecialchars($member['email']) ?></td>
                    <td><?= htmlspecialchars($member['phone']) ?></td>
                    <td><?= htmlspecialchars($member['college']) ?></td>
                    <td><?= htmlspecialchars($member['year']) ?> Year</td>
                    <td><?= htmlspecialchars($member['department']) ?></td>
                </tr>
            <?php endforeach; ?>

        </tbody>
          </table>
        </div>

        <!-- Mobile Card View -->
        <div class="team-cards">
          <!-- Team Leader Card -->
          <?php if ($leader): ?>
          <!-- Leader Card -->
          <div class="member-card leader">
              <div class="member-header">
                  <h3 class="leader-name"><?= htmlspecialchars($leader['name']) ?></h3>
                  <span class="leader-badge">👑 Leader</span>
              </div>
              <div class="member-details">
                  <div class="detail-row">
                      <span class="detail-label">📧 Email:</span>
                      <span class="detail-value"><?= htmlspecialchars($leader['email']) ?></span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">📱 Phone:</span>
                      <span class="detail-value"><?= htmlspecialchars($leader['phone']) ?></span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">🏫 College:</span>
                      <span class="detail-value"><?= htmlspecialchars($leader['college']) ?></span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">📚 Year:</span>
                      <span class="detail-value"><?= htmlspecialchars($leader['year']) ?> Year</span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">🎓 Dept:</span>
                      <span class="detail-value"><?= htmlspecialchars($leader['department']) ?></span>
                  </div>
              </div>
          </div>
      <?php endif; ?>

      <?php foreach ($members as $member): ?>
          <!-- Member Card -->
          <div class="member-card">
              <div class="member-header">
                  <h3 class="member-name"><?= htmlspecialchars($member['name']) ?></h3>
              </div>
              <div class="member-details">
                  <div class="detail-row">
                      <span class="detail-label">📧 Email:</span>
                      <span class="detail-value"><?= htmlspecialchars($member['email']) ?></span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">📱 Phone:</span>
                      <span class="detail-value"><?= htmlspecialchars($member['phone']) ?></span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">🏫 College:</span>
                      <span class="detail-value"><?= htmlspecialchars($member['college']) ?></span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">📚 Year:</span>
                      <span class="detail-value"><?= htmlspecialchars($member['year']) ?> Year</span>
                  </div>
                  <div class="detail-row">
                      <span class="detail-label">🎓 Dept:</span>
                      <span class="detail-value"><?= htmlspecialchars($member['department']) ?></span>
                  </div>
              </div>
          </div>
      <?php endforeach; ?>

        </div>
      </section>
    </div>
  </main>

  <script>
    // Mobile menu toggle
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('sidebar');

    hamburger.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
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