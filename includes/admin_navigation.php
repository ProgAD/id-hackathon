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

      <a href="<?php echo ($cpage == 'teams-participants.php') ? '#' : 'teams-participants.php'; ?>" class="<?php echo ($cpage == 'teams-participants.php') ? 'nav-item active' : 'nav-item'; ?>">👥 Teams / Participants</a>
      <a href="<?php echo ($cpage == 'messages.php') ? '#' : 'messages.php'; ?>" class="<?php echo ($cpage == 'messages.php') ? 'nav-item active' : 'nav-item'; ?>">💬 Messages</a>
      <a href="<?php echo ($cpage == 'post-announcement.php') ? '#' : 'post-announcement.php'; ?>" class="<?php echo ($cpage == 'post-announcement.php') ? 'nav-item active' : 'nav-item'; ?>">📢 Announcements</a>
      <a href="<?php echo ($cpage == 'faqs.php') ? '#' : 'faqs.php'; ?>" class="<?php echo ($cpage == 'faqs.php') ? 'nav-item active' : 'nav-item'; ?>">❓ FAQs</a>
      <a href="<?php echo ($cpage == 'round-details.php') ? '#' : 'round-details.php'; ?>" class="<?php echo ($cpage == 'round-details.php') ? 'nav-item active' : 'nav-item'; ?>">🔄 Rounds Details</a>


      <div class="nav-dropdown">
        <div <?php echo ($cpage == 'submission.php' ? 'class="nav-item active"' : 'class="nav-item"'); ?> nav-dropdown-toggle" onclick="toggleDropdown()">
          📝 Submissions <span>▼</span>
        </div>
        <div class="nav-dropdown-content" id="submissionsDropdown"<?php echo ($cpage == 'round-submission.php') ? ' style="display: block;"' : ''; ?>>

          <a href="<?php echo ($cpage == 'round-submission.php' and $round == 1) ? '#' : 'round-submission.php?round=1'; ?>" class="nav-item nav-dropdown-item<?php echo ($cpage == 'round-submission.php' and $round == 1) ? ' active' : ''; ?>">Round 1</a>
          <a href="<?php echo ($cpage == 'round-submission.php' and $round == 2) ? '#' : 'round-submission.php?round=2'; ?>" class="nav-item nav-dropdown-item<?php echo ($cpage == 'round-submission.php' and $round == 2) ? ' active' : ''; ?>">Round 2</a>
          <a href="<?php echo ($cpage == 'round-submission.php' and $round == 3) ? '#' : 'round-submission.php?round=3'; ?>" class="nav-item nav-dropdown-item<?php echo ($cpage == 'round-submission.php' and $round == 3) ? ' active' : ''; ?>">Round 3</a>
        </div>
      </div>
      <a href="<?php echo ($cpage == 'manage-admins.php') ? '#' : 'manage-admins.php'; ?>" class="<?php echo ($cpage == 'manage-admins.php') ? 'nav-item active' : 'nav-item'; ?>">👨‍💼 Manage Admins</a>
      <a href="../actions/auth/logout.php" class="nav-item">🚪 Logout</a>

      <!-- <a href="#" class="nav-item">🔔 Notifications</a> -->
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
    <a href="<?php echo ($cpage == 'teams-participants.php') ? '#' : 'teams-participants.php'; ?>" class="<?php echo ($cpage == 'teams-participants.php') ? 'nav-item active' : 'nav-item'; ?>">👥 Teams / Participants</a>
    <a href="<?php echo ($cpage == 'messages.php') ? '#' : 'messages.php'; ?>" class="<?php echo ($cpage == 'messages.php') ? 'nav-item active' : 'nav-item'; ?>">💬 Messages</a>
    <a href="<?php echo ($cpage == 'post-announcement.php') ? '#' : 'post-announcement.php'; ?>" class="<?php echo ($cpage == 'post-announcement.php') ? 'nav-item active' : 'nav-item'; ?>">📢 Announcements</a>
    <a href="<?php echo ($cpage == 'faqs.php') ? '#' : 'faqs.php'; ?>" class="<?php echo ($cpage == 'faqs.php') ? 'nav-item active' : 'nav-item'; ?>">❓ FAQs</a>
    <a href="<?php echo ($cpage == 'round-details.php') ? '#' : 'round-details.php'; ?>" class="<?php echo ($cpage == 'round-details.php') ? 'nav-item active' : 'nav-item'; ?>">🔄 Rounds Details</a>
    <a href="<?php echo ($cpage == 'round-submission.php' and $round == 1) ? '#' : 'round-submission.php?round=1'; ?>" class="nav-item">📝 Round 1 Submissions</a>
    <a href="<?php echo ($cpage == 'round-submission.php' and $round == 2) ? '#' : 'round-submission.php?round=2'; ?>" class="nav-item">📝 Round 2 Submissions</a>
    <a href="<?php echo ($cpage == 'round-submission.php' and $round == 3) ? '#' : 'round-submission.php?round=3'; ?>" class="nav-item">📝 Round 3 Submissions</a>
    <a href="<?php echo ($cpage == 'manage-admins.php') ? 'class="nav-item active"' : 'class="nav-item"'; ?>" class="nav-item">👨‍💼 Manage Admins</a>
    <!-- <a href="#" class="nav-item">🔔 Notifications</a> -->
  </div>