<!-- Sidebar Navigation -->
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="logo">
        <div class="logo-icon">
          <div class="logo-icon-inner">I</div>
        </div>
        <span class="logo-text">ID Hackathon 2025</span>
      </div>
    </div>
    <div class="nav-menu">
      <a href="<?php echo ($cpage == 'dashboard.php') ? '#' : 'dashboard.php'; ?>" class="<?php echo ($cpage == 'dashboard.php') ? 'nav-item active' : 'nav-item'; ?>">📊 Dashboard</a>
      <a href="<?php echo ($cpage == 'team-info.php') ? '#' : 'team-info.php'; ?>" class="<?php echo ($cpage == 'team-info.php') ? 'nav-item active' : 'nav-item'; ?>">👥 Team Info</a>
      <a href="<?php echo ($cpage == 'announcement.php') ? '#' : 'announcement.php'; ?>" class="<?php echo ($cpage == 'announcement.php') ? 'nav-item active' : 'nav-item'; ?>">📢 Announcements</a>
      <a href="<?php echo ($cpage == 'change-password.php') ? '#' : 'change-password.php'; ?>" class="<?php echo ($cpage == 'change-password.php') ? 'nav-item active' : 'nav-item'; ?>">🔐 Change Password</a>
      <a href="../actions/auth/logout.php" class="nav-item">🚪 Logout</a>

    </div>
  </nav>

  <!-- Mobile Navigation -->
  <nav class="mobile-nav">
    <div class="logo">
      <div class="logo-icon">
        <div class="logo-icon-inner">I</div>
      </div>
      <span class="logo-text">ID Hackathon 2025</span>
    </div>
    <button class="hamburger" id="hamburger">☰</button>
  </nav>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="<?php echo ($cpage == 'dashboard.php') ? '#' : 'dashboard.php'; ?>" class="<?php echo ($cpage == 'dashboard.php') ? 'nav-item active' : 'nav-item'; ?>">📊 Dashboard</a>
    <a href="<?php echo ($cpage == 'team-info.php') ? '#' : 'team-info.php'; ?>" class="<?php echo ($cpage == 'team-info.php') ? 'nav-item active' : 'nav-item'; ?>">👥 Team Info</a>
    <a href="<?php echo ($cpage == 'announcement.php') ? '#' : 'announcement.php'; ?>" class="<?php echo ($cpage == 'announcement.php') ? 'nav-item active' : 'nav-item'; ?>">📢 Announcements</a>
    <a href="<?php echo ($cpage == 'change-password.php') ? '#' : 'change-password.php'; ?>" class="<?php echo ($cpage == 'change-password.php') ? 'nav-item active' : 'nav-item'; ?>">🔐 Change Password</a>
    <a href="../actions/auth/logout.php" class="nav-item">🚪 Logout</a>

  </div>