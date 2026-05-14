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
  <title>Change Password - ID Hackathon 2025</title>
  <meta name="description" content="Change password for ID Hackathon 2025 dashboard" />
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
      box-sizing: border-box;
    }
    
    .form-input:focus {
      outline: none;
      border-color: #22d3ee;
      box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
    }
    
    .form-input:disabled {
      background: rgba(255, 255, 255, 0.02);
      color: #94a3b8;
      cursor: not-allowed;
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
      font-size: 1rem;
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
      background: rgba(255, 255, 255, 0.05);
      color: #f1f5f9;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .btn-secondary:hover {
      background: rgba(255, 255, 255, 0.1);
    }
    
    /* Status Messages */
    .status-error {
      color: #ef4444;
      font-size: 0.875rem;
      margin-top: 0.5rem;
      display: none;
    }
    
    .status-success {
      color: #10b981;
      font-size: 0.875rem;
      margin-top: 0.5rem;
      display: none;
    }
    
    /* Current Password Display */
    .current-password-display {
      background: rgba(100, 116, 139, 0.1);
      border: 1px solid rgba(100, 116, 139, 0.2);
      padding: 0.75rem;
      border-radius: 0.5rem;
      font-family: 'Courier New', monospace;
      color: #94a3b8;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .password-form {
      max-width: 500px;
      margin: 0 auto;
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
      
      .card {
        padding: 1rem;
      }
      
      .password-form {
        max-width: 100%;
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
  <?php $cpage = 'change-password.php';?>
  <?php include '../includes/participant_navigation.php'; ?>


  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Header -->
      <section class="mb-8 fade-in">
        <h1 class="heading-1">Change Password</h1>
        <p style="color: #cbd5e1; font-size: 1.125rem;">Update your account password to keep your hackathon dashboard secure.</p>
      </section>

      <!-- Password Change Form -->
      <section class="fade-in">
        <div class="card">
          <form method="POST" action="../actions/auth/participant_password_update.php" class="password-form" id="passwordForm">
            <!-- Current Password Display -->
            <div class="form-group">
              <label class="form-label">Current Password</label>
              <div class="current-password-display">
                <span>🔒</span>
                <?php
                require_once '../config/db.php';

                $stmt = $conn->prepare("SELECT password FROM teams WHERE id = ?");
                $stmt->bind_param("i", $teamId);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();

                $currentPassword = $row['password'] ?? 'no password found';

                $stmt->close();
                $conn->close();
                ?>

                <span><?php echo $currentPassword; ?></span>
              </div>
              <small style="color: #64748b; font-size: 0.875rem;">
                Your current password for reference
              </small>
            </div>

            <input type="hidden" name="teamId" value="<?php echo $teamId; ?>">
            <!-- New Password -->
            <div class="form-group">
              <label class="form-label" for="newPassword">New Password</label>
              <input
                type="text"
                id="newPassword"
                name="newPassword"
                class="form-input"
                placeholder="Enter your new password"
                required
                minlength="4"
              />
              <small style="color: #64748b; font-size: 0.875rem;">
                Minimum 4 characters required
              </small>
            </div>

            <!-- Confirm New Password -->
            <div class="form-group">
              <label class="form-label" for="confirmPassword">Confirm New Password</label>
              <input
                type="text"
                id="confirmPassword"
                name="confirmNewPassword"
                class="form-input"
                placeholder="Re-enter your new password"
                required
                minlength="4"
              />
              <div class="status-error" id="passwordError">
                ❌ Passwords do not match
              </div>
              <div class="status-success" id="passwordSuccess">
                ✅ Passwords match
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-group" style="display: flex; gap: 1rem; flex-wrap: wrap;">
              <button type="submit" class="btn btn-primary">
                💾 Save Password
              </button>
              <button type="button" class="btn btn-secondary" onclick="clearForm()">
                🔄 Reset Form
              </button>
            </div>

            <!-- Success Message -->
            <div class="status-success" id="formSuccess" style="padding: 1rem; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 0.5rem;">
              🎉 Password changed successfully!
            </div>
          </form>
        </div>

        <!-- Security Tips -->
        <div class="card glass-card mt-6">
          <h3 class="heading-3">🛡️ Password Security Tips</h3>
          <ul style="color: #cbd5e1; line-height: 1.8; padding-left: 1.5rem;">
            <li>Use a combination of uppercase and lowercase letters, numbers, and special characters</li>
            <li>Make your password at least 12 characters long for better security</li>
            <li>Avoid using personal information like names, birthdays, or common words</li>
            <li>Don't reuse passwords from other accounts</li>
            <li>Consider using a password manager to generate and store strong passwords</li>
          </ul>
        </div>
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

    // Real-time password matching validation
    /*function validatePasswords() {
      const newPassword = document.getElementById('newPassword').value;
      const confirmPassword = document.getElementById('confirmPassword').value;
      const errorMsg = document.getElementById('passwordError');
      const successMsg = document.getElementById('passwordSuccess');

      if (confirmPassword.length > 0) {
        if (newPassword === confirmPassword) {
          errorMsg.style.display = 'none';
          successMsg.style.display = 'block';
          return true;
        } else {
          errorMsg.style.display = 'block';
          successMsg.style.display = 'none';
          return false;
        }
      } else {
        errorMsg.style.display = 'none';
        successMsg.style.display = 'none';
        return false;
      }
    }

    // Add event listeners for real-time validation
    document.getElementById('newPassword').addEventListener('input', validatePasswords);
    document.getElementById('confirmPassword').addEventListener('input', validatePasswords);

    // Handle form submission
    function handlePasswordChange(event) {
      event.preventDefault();
      
      const newPassword = document.getElementById('newPassword').value;
      const confirmPassword = document.getElementById('confirmPassword').value;
      
      if (newPassword !== confirmPassword) {
        alert('❌ Passwords do not match. Please check your entries.');
        return;
      }
      
      if (newPassword.length < 8) {
        alert('❌ Password must be at least 8 characters long.');
        return;
      }
      
      if (newPassword === 'currentpassword123') {
        alert('❌ New password must be different from your current password.');
        return;
      }
      
      // Show success message
      const successMsg = document.getElementById('formSuccess');
      successMsg.style.display = 'block';
      
      // Clear form after success
      setTimeout(() => {
        clearForm();
        successMsg.style.display = 'none';
      }, 3000);
    }*/

    // Clear form function
    function clearForm() {
      document.getElementById('newPassword').value = '';
      document.getElementById('confirmPassword').value = '';
      document.getElementById('passwordError').style.display = 'none';
      document.getElementById('passwordSuccess').style.display = 'none';
    }

    // Fade-in animation on scroll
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