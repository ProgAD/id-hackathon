<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../login.html");
    exit();
}

$teamId = intval($_SESSION['id']);
$teamName = $_SESSION['teamName'];
$teamSize = $_SESSION['teamSize'];
$email = $_SESSION['email'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Announcements - ID Hackathon 2025</title>
  <meta name="description" content="Announcements page for ID Hackathon 2025" />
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
      max-width: 900px;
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
    
    /* Announcement Cards */
    .announcement-list {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }
    
    .announcement-card {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 1.5rem;
      backdrop-filter: blur(10px);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .announcement-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    .announcement-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: 1rem;
      gap: 1rem;
    }
    
    .announcement-title {
      font-size: 1.25rem;
      font-weight: 700;
      color: #f1f5f9;
      margin: 0;
      flex: 1;
    }
    
    .announcement-date {
      font-size: 0.875rem;
      color: #94a3b8;
      background: rgba(255, 255, 255, 0.05);
      padding: 0.25rem 0.75rem;
      border-radius: 1rem;
      white-space: nowrap;
      flex-shrink: 0;
    }
    
    .announcement-content {
      color: #cbd5e1;
      margin-bottom: 1.5rem;
      line-height: 1.7;
    }
    
    /* Priority/Status Indicators */
    .priority-urgent {
      border-left: 4px solid #ef4444;
      background: rgba(239, 68, 68, 0.05);
    }
    
    .priority-medium {
      border-left: 4px solid #f59e0b;
      background: rgba(245, 158, 11, 0.05);
    }
    
    .priority-low {
      border-left: 4px solid #10b981;
      background: rgba(16, 185, 129, 0.05);
    }
    
    .priority-normal {
      border-left: 4px solid #22d3ee;
      background: rgba(34, 211, 238, 0.05);
    }
    
    /* Announcement Images */
    .announcement-image {
      width: 100%;
      max-height: 300px;
      object-fit: cover;
      border-radius: 0.75rem;
      margin-bottom: 1.5rem;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    /* Attachments */
    .announcement-attachments {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
    }
    
    .attachment-link {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      color: #0f172a;
      text-decoration: none;
      border-radius: 0.5rem;
      font-weight: 600;
      font-size: 0.875rem;
      transition: all 0.2s ease;
    }
    
    .attachment-link:hover {
      transform: translateY(-1px);
      box-shadow: 0 5px 15px rgba(34, 211, 238, 0.3);
    }
    
    .attachment-icon {
      font-size: 1rem;
    }
    
    /* Badge/Tag System */
    .announcement-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }
    
    .tag {
      padding: 0.25rem 0.75rem;
      border-radius: 1rem;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    .tag-urgent {
      background: rgba(239, 68, 68, 0.2);
      color: #fca5a5;
      border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .tag-important {
      background: rgba(245, 158, 11, 0.2);
      color: #fbbf24;
      border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .tag-info {
      background: rgba(34, 211, 238, 0.2);
      color: #67e8f9;
      border: 1px solid rgba(34, 211, 238, 0.3);
    }
    
    .tag-general {
      background: rgba(148, 163, 184, 0.2);
      color: #cbd5e1;
      border: 1px solid rgba(148, 163, 184, 0.3);
    }
    
    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: #64748b;
    }
    
    .empty-state-icon {
      font-size: 3rem;
      margin-bottom: 1rem;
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
      
      .announcement-card {
        padding: 1rem;
      }
      
      .announcement-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
      }
      
      .announcement-date {
        align-self: flex-start;
      }
      
      .announcement-title {
        font-size: 1.125rem;
      }
      
      .container {
        padding: 0 0.5rem;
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
      
      .attachment-link {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
      }
      
      .announcement-tags {
        margin-bottom: 0.75rem;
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
    
    .stagger-1 { transition-delay: 0.1s; }
    .stagger-2 { transition-delay: 0.2s; }
    .stagger-3 { transition-delay: 0.3s; }
    .stagger-4 { transition-delay: 0.4s; }
    .stagger-5 { transition-delay: 0.5s; }
  </style>
</head>
<body>
  <!-- Navigation Sidebar + Mobile view-->
  <?php $cpage = 'announcement.php';?>
  <?php include '../includes/participant_navigation.php'; ?>


  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Title -->
      <section class="mb-8 fade-in">
        <h1 class="heading-1">Announcements</h1>
      </section>

      <!-- Announcement List -->
      <section class="announcement-list">
        <!-- Announcement 1 - Latest -->
         <?php
          require_once '../config/db.php';

          $sql = "SELECT * FROM announcement ORDER BY created_at DESC";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $title = htmlspecialchars($row['title']);
                  $description = nl2br(htmlspecialchars($row['description']));
                  $image = !empty($row['image']) ? htmlspecialchars($row['image']) : '';
                  $attachment = !empty($row['attachment']) ? htmlspecialchars($row['attachment']) : '';
                  $priority = htmlspecialchars($row['priority']);
                  $date = date("d M Y", strtotime($row['created_at']));
                  ?>

                  <article class="announcement-card priority-<?php echo $priority; ?> fade-in stagger-1">
                    <div class="announcement-header">
                      <h2 class="announcement-title"><?php echo $title; ?></h2>
                      <div class="announcement-date">Published on: <?php echo $date; ?></div>
                    </div>
                    <div class="announcement-content">
                      <p><?php echo $description; ?></p>
                    </div>

                    <?php if (!empty($image)) { ?>
                      <img src="../assets/announcements/<?php echo date('ymd', strtotime($row['created_at'])) . '-' . $row['id']; ?>/<?php echo $image; ?>" 
                          alt="Announcement Image" 
                          class="announcement-image">
                    <?php } ?>

                    <div class="announcement-attachments" 
                        <?php echo empty($attachment) ? 'style="display:none"' : ''; ?>>
                      <a href="../assets/announcements/<?php echo date('ymd', strtotime($row['created_at'])) . '-' . $row['id']; ?>/<?php echo $attachment; ?>" class="attachment-link" download>
                        <span class="attachment-icon">📎</span>
                        <?php echo basename($attachment); ?>
                      </a>
                    </div>
                  </article>

                  <?php
              }
          } else {
              echo "<p>No announcements found.</p>";
          }

          $conn->close();
          ?>
      </section>
    </div>
  </main>

  <script>
    // Mobile menu toggle
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');

    hamburger.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
    });

    // Simple fade-in animation on scroll with stagger effect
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