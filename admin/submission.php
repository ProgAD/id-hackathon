<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Submissions - ID Hackathon 2025</title>
  <meta name="description" content="Manage hackathon submissions for ID Hackathon 2025" />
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
    }
    
    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    .card-clickable {
      cursor: pointer;
    }
    
    /* Round Selection Cards */
    .round-card {
      background: linear-gradient(135deg, rgba(51, 65, 85, 0.8), rgba(30, 41, 59, 0.8));
      border: 2px solid rgba(255, 255, 255, 0.1);
      border-radius: 1.5rem;
      padding: 2rem;
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }
    
    .round-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
      border-color: rgba(34, 211, 238, 0.4);
    }
    
    .round-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .round-card:hover::before {
      opacity: 1;
    }
    
    .round-card.active {
      border-color: rgba(34, 211, 238, 0.6);
      background: linear-gradient(135deg, rgba(34, 211, 238, 0.1), rgba(37, 99, 235, 0.1));
    }
    
    .round-card.active::before {
      opacity: 1;
    }
    
    .round-card.completed {
      border-color: rgba(16, 185, 129, 0.4);
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), rgba(34, 197, 94, 0.05));
    }
    
    .round-card.completed::before {
      background: linear-gradient(135deg, #10b981, #22c55e);
      opacity: 1;
    }
    
    .round-card.upcoming {
      opacity: 0.7;
      border-color: rgba(156, 163, 175, 0.3);
    }
    
    .round-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .round-icon {
      width: 3rem;
      height: 3rem;
      border-radius: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      font-weight: bold;
      color: #0f172a;
    }
    
    .round-icon.active {
      background: linear-gradient(135deg, #22d3ee, #2563eb);
    }
    
    .round-icon.completed {
      background: linear-gradient(135deg, #10b981, #22c55e);
    }
    
    .round-icon.upcoming {
      background: rgba(156, 163, 175, 0.3);
      color: #94a3b8;
    }
    
    .round-title {
      font-size: 1.5rem;
      font-weight: 700;
      margin: 0;
      color: #f1f5f9;
    }
    
    .round-subtitle {
      font-size: 0.875rem;
      color: #94a3b8;
      margin: 0;
    }
    
    .round-description {
      color: #cbd5e1;
      margin-bottom: 1.5rem;
      line-height: 1.6;
    }
    
    .round-stats {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .stat-item {
      text-align: center;
      padding: 0.75rem;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 0.75rem;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .stat-number {
      font-size: 1.5rem;
      font-weight: 700;
      color: #22d3ee;
      margin-bottom: 0.25rem;
    }
    
    .stat-label {
      font-size: 0.75rem;
      color: #94a3b8;
    }
    
    /* Status Badges */
    .badge {
      padding: 0.375rem 0.875rem;
      border-radius: 1rem;
      font-size: 0.75rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.375rem;
    }
    
    .badge-active {
      background: rgba(34, 211, 238, 0.2);
      color: #22d3ee;
    }
    
    .badge-completed {
      background: rgba(16, 185, 129, 0.2);
      color: #10b981;
    }
    
    .badge-upcoming {
      background: rgba(156, 163, 175, 0.2);
      color: #9ca3af;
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
    
    .progress-fill.completed {
      background: linear-gradient(135deg, #10b981, #22c55e);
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
    
    /* Grid Layout */
    .grid {
      display: grid;
      gap: 2rem;
    }
    
    .grid-3 {
      grid-template-columns: repeat(3, 1fr);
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
      
      .grid-3 {
        grid-template-columns: 1fr;
      }
      
      .round-card {
        padding: 1.5rem;
      }
      
      .round-stats {
        grid-template-columns: 1fr;
      }
      
      .page-title {
        font-size: 1.5rem;
      }
      
      .page-header {
        padding: 1.5rem;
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
      
      .round-card {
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
  <?php 
    $cpage = 'submission.php';
    $round = isset($_GET['round']) ? (int)$_GET['round'] : 0;
    include '../includes/admin_navigation.php';
  ?>



  <!-- Main Content -->
  <main class="main-content">
    <div class="container">


      <!-- Round Selection Section -->
      <section class="mb-8 fade-in" style="margin-top: 2rem;">
        <div class="grid grid-3">
          
          <!-- Round 1 -->
          <div class="round-card active card-clickable" onclick="navigateTo('round-submission.php?round=1')">
            <div class="round-header">
              <div class="round-icon active">1</div>
              <div>
                <h3 class="round-title">Round 1</h3>
                <p class="round-subtitle">Idea Submission</p>
              </div>
            </div>
          </div>
          
          <!-- Round 2 -->
          <div class="round-card upcoming card-clickable" onclick="navigateTo('round-submission.php?round=2')">
            <div class="round-header">
              <div class="round-icon upcoming">2</div>
              <div>
                <h3 class="round-title">Round 2</h3>
                <p class="round-subtitle">Prototype Submission</p>
              </div>
            </div>
          </div>
          
          <!-- Round 3 -->
          <div class="round-card upcoming card-clickable" onclick="navigateTo('round-submission.php?round=3')">
            <div class="round-header">
              <div class="round-icon upcoming">3</div>
              <div>
                <h3 class="round-title">Round 3</h3>
                <p class="round-subtitle">Final Presentation</p>
              </div>
            </div>
          </div>
          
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
      sidebar.classList.toggle('open');
    });

    // Submissions dropdown toggle
    function toggleDropdown() {
      const dropdown = document.getElementById('submissionsDropdown');
      dropdown.classList.toggle('open');
    }

    // Navigation function
    function navigateTo(page) {
      window.location.href = page;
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

    // Add enhanced interactivity to round cards
    document.querySelectorAll('.round-card').forEach(card => {
      card.addEventListener('mouseenter', () => {
        if (!card.classList.contains('upcoming')) {
          card.style.transform = 'translateY(-6px)';
          card.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.4)';
        }
      });
      
      card.addEventListener('mouseleave', () => {
        card.style.transform = 'translateY(0)';
        card.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.2)';
      });
    });

    // Add click animations for round cards
    document.querySelectorAll('.round-card').forEach(card => {
      card.addEventListener('click', () => {
        card.style.transform = 'scale(0.98)';
        setTimeout(() => {
          card.style.transform = 'translateY(-6px)';
        }, 150);
      });
    });

    // Simulate real-time updates for submissions
    function simulateSubmissionUpdates() {
      const activeSubmissions = document.querySelector('.round-card.active .stat-number');
      if (activeSubmissions) {
        const currentCount = parseInt(activeSubmissions.textContent);
        if (currentCount < 100 && Math.random() > 0.8) {
          const newCount = Math.min(100, currentCount + 1);
          activeSubmissions.textContent = newCount;
          
          // Update progress bar
          const progressFill = document.querySelector('.round-card.active .progress-fill');
          if (progressFill) {
            progressFill.style.width = `${newCount}%`;
          }
          
          // Update overview stats
          const totalSubmissions = document.querySelector('.card .grid div:first-child .stat-number');
          if (totalSubmissions) {
            totalSubmissions.textContent = newCount;
          }
        }
      }
    }

    // Update submissions every 45 seconds
    setInterval(simulateSubmissionUpdates, 45000);

    // Add loading states for navigation
    function showLoadingState(element) {
      const originalText = element.textContent;
      element.style.opacity = '0.7';
      element.style.pointerEvents = 'none';
      
      setTimeout(() => {
        element.style.opacity = '1';
        element.style.pointerEvents = 'auto';
      }, 1000);
    }

    // Apply loading states to clickable cards
    document.querySelectorAll('.card-clickable').forEach(card => {
      card.addEventListener('click', () => showLoadingState(card));
    });
  </script>
</body>
</html>