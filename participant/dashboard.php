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
$teamRound = $_SESSION['teamRound'];
$teamStatus = $_SESSION['teamStatus'];

$role = $_SESSION['role'];
include '../includes/participant/current_round_data.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Participant Dashboard - ID Hackathon 2025</title>
  <meta name="description" content="Participant dashboard for ID Hackathon 2025" />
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
      margin: 0 0 1rem;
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
    
    /* Alert/Announcement */
    .alert {
      background: linear-gradient(135deg, rgba(251, 191, 36, 0.1), rgba(245, 158, 11, 0.1));
      border: 1px solid rgba(251, 191, 36, 0.3);
      border-radius: 0.75rem;
      padding: 1rem;
      margin-bottom: 2rem;
    }
    
    .alert-content {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
    }
    
    .alert-icon {
      font-size: 1.25rem;
      margin-top: 0.125rem;
    }
    
    /* Status Indicators */
    .status-safe { color: #10b981; }
    .status-warning { color: #f59e0b; }
    .status-danger { color: #ef4444; }
    
    .deadline-safe {
      background: rgba(16, 185, 129, 0.1);
      border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .deadline-warning {
      background: rgba(245, 158, 11, 0.1);
      border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .deadline-danger {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    /* Forms */
    .form-group {
      margin-bottom: 1.5rem;
    }
    
    .form-label {
      display: block;
      font-weight: 500;
      margin-bottom: 0.5rem;
      color: #e2e8f0;
    }
    
    .form-input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 0.5rem;
      background: rgba(255, 255, 255, 0.05);
      color: #f1f5f9;
      font-size: 1rem;
      transition: border-color 0.2s ease;
    }
    
    .form-input:focus {
      outline: none;
      border-color: #22d3ee;
      box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
    }
    
    .form-textarea {
      resize: vertical;
      min-height: 120px;
    }
    
    .form-file {
      padding: 0.5rem;
    }
    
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
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      color: #0f172a;
    }
    
    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 25px rgba(34, 211, 238, 0.2);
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
    
    /* Spacing */
    .mb-2 { margin-bottom: 0.5rem; }
    .mb-4 { margin-bottom: 1rem; }
    .mb-6 { margin-bottom: 1.5rem; }
    .mb-8 { margin-bottom: 2rem; }
    
    .mt-2 { margin-top: 0.5rem; }
    .mt-4 { margin-top: 1rem; }
    .mt-6 { margin-top: 1.5rem; }
    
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
      
      .grid-2,
      .grid-3 {
        grid-template-columns: 1fr;
      }
      
      .card {
        padding: 1rem;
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
  <?php $cpage = 'dashboard.php';?>
  <?php include '../includes/participant_navigation.php'; ?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Greeting Section -->
      <section class="mb-8 fade-in">
        <h1 class="heading-1">Hello, <?php echo $teamName; ?></h1>

        
        <!-- Announcement Card -->
        <div class="alert">
          <div class="alert-content">
            <span class="alert-icon">⚡</span>
            <div>
              <strong>Important Update:</strong> Deadline for Round <?php echo $currentRound; ?> submissions ends on <?php echo date('jS M Y', strtotime($currentRoundData['end_date'])); ?>, 11:59 PM.
            </div>
          </div>
        </div>
      </section>

      <!-- Current Round Section -->
      <section class="mb-8 fade-in">
        <h2 class="heading-2">Current Round</h2>
        <div class="card deadline-warning">
          <?php if (!$submissionDone && $teamStatus == 'active'): ?>

          <div class="mb-4">
            <h3 class="heading-3">Round <?php echo $currentRound;
             echo $currentRoundData['round_no']; ?>: <?php echo $currentRoundData['title']; ?></h3>


            <p class="status-warning mb-2">
              <strong>Deadline:</strong> <?php echo date('jS M Y', strtotime($currentRoundData['end_date'])); ?>
            </p>
          </div>
          
          <!-- Submission Form -->
          <form id="submissionForm" method="POST" action="../actions/participant/add_submission.php" enctype="multipart/form-data">

            <input type="hidden" name="round_no" value="<?php echo $currentRoundData['round_no']; ?>">

            <input type="hidden" name="team_id" value="<?php echo $teamId; ?>">


            <div class="form-group">
              <label class="form-label" for="ideaDescription">Idea Description</label>
              <textarea
                id="ideaDescription"
                class="form-input form-textarea"
                placeholder="Describe your innovative idea, problem it solves, and potential impact..."
                name="submission_description"
                required
              ></textarea>
            </div>
            
            <div class="form-group">
              <label class="form-label" for="fileUpload">Upload Supporting Documents</label>
              <input
                type="file"
                id="fileUpload"
                name="submission_file"
                class="form-input form-file"
                accept=".ppt,.pptx,.pdf,.zip,.rar"
                multiple
              />
              <small style="color: #94a3b8; margin-top: 0.25rem; display: block;">
                Accepted formats: PPT, PDF, ZIP (Max 10MB each)
              </small>
            </div>
            
            <div class="form-group">
              <label class="form-label" for="videoLink">Video Demonstration (Optional)</label>
              <input
                type="url"
                id="videoLink"
                class="form-input"
                name="submission_url"
                placeholder="Drive or Youtube Link"
              />
            </div>
            
            <div class="form-group">
              <button type="submit" class="btn btn-primary">
                💾 Save Submission
              </button>
            </div>
          </form>
          
          <!-- Status -->
          <div class="mt-6" style="padding: 1rem; background: rgba(239, 68, 68, 0.1); border-radius: 0.5rem; border: 1px solid rgba(239, 68, 68, 0.3);">
            <strong class="status-danger">Status: Not Submitted</strong>
          </div>
          <?php endif; ?>
          <?php if ($teamStatus == 'disqualified'): ?>
            <div class="mt-6" style="padding: 1rem; background: rgba(239, 68, 68, 0.1); border-radius: 0.5rem; border: 1px solid rgba(239, 68, 68, 0.3);">
              <strong class="status-danger">Your Team Disqualified at Round : <?php echo $teamRound; ?></strong>
            </div>
          <?php endif; ?>
          <?php if ($submissionDone): ?>
            <div class="mt-6" style="padding: 1rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3);">
              <strong class="status-success">Status: Submission Done</strong>
            </div>
          <?php endif; ?>


        </div>
      </section>

      <!-- Upcoming Rounds Section -->
      <section class="fade-in">
        <h2 class="heading-2">Upcoming Rounds</h2>
        <div class="grid grid-2">
          <?php include '../includes/participant/upcoming_rounds.php'; ?>
        </div>

        <!-- Additional Info -->
        <div class="grid grid-3 mt-6">
          <div class="card glass-card">
            <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; color: #22d3ee;">📋 Submission Tips</h4>
            <p style="font-size: 0.875rem; color: #cbd5e1;">
              Keep your submissions clear and concise. Focus on problem-solution fit and technical feasibility.
            </p>
          </div>
          
          <div class="card glass-card">
            <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; color: #22d3ee;">🎯 Evaluation Criteria</h4>
            <p style="font-size: 0.875rem; color: #cbd5e1;">
              Innovation (30%), Technical Implementation (25%), Business Viability (25%), Presentation (20%).
            </p>
          </div>
          
          <div class="card glass-card">
            <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; color: #22d3ee;">🆘 Need Help?</h4>
            <p style="font-size: 0.875rem; color: #cbd5e1;">
              Contact our mentors via Slack or email support@idhackathon.com for assistance.
            </p>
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