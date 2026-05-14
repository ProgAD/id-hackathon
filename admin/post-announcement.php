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
  <title>Manage Announcements - ID Hackathon 2025</title>
  <meta name="description" content="Admin announcements page for ID Hackathon 2025" />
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
      margin: 0 0 0.5rem;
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
    
    /* Form Styles */
    .form-group {
      margin-bottom: 1.5rem;
    }
    
    .form-label {
      display: block;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: #f1f5f9;
    }
    
    .form-input,
    .form-textarea,
    .form-file {
      width: 100%;
      padding: 0.75rem 1rem;
      background: rgba(30, 41, 59, 0.8);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 0.5rem;
      color: #f1f5f9;
      font-size: 0.875rem;
      transition: all 0.2s ease;
      box-sizing: border-box;
    }
    
    .form-input:focus,
    .form-textarea:focus,
    .form-file:focus {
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
    
    .form-file::file-selector-button {
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      color: #0f172a;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 0.375rem;
      font-weight: 600;
      margin-right: 0.75rem;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    
    .form-file::file-selector-button:hover {
      transform: translateY(-1px);
      box-shadow: 0 5px 15px rgba(34, 211, 238, 0.2);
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
    
    .btn-danger {
      background: linear-gradient(135deg, #ef4444, #dc2626);
      color: #fff;
    }
    
    .btn-danger:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 25px rgba(239, 68, 68, 0.2);
    }
    
    /* Announcement Cards */
    .announcement-card {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
    }
    
    .announcement-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    .announcement-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1rem;
    }
    
    .announcement-title {
      font-size: 1.25rem;
      font-weight: 600;
      color: #f1f5f9;
      margin: 0;
    }
    
    .announcement-date {
      font-size: 0.75rem;
      color: #94a3b8;
      white-space: nowrap;
      margin-left: 1rem;
    }
    
    .announcement-description {
      color: #cbd5e1;
      margin-bottom: 1rem;
      line-height: 1.6;
    }
    
    .announcement-image {
      max-width: 200px;
      max-height: 120px;
      border-radius: 0.5rem;
      margin-bottom: 1rem;
      object-fit: cover;
    }
    
    .announcement-attachment {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      color: #22d3ee;
      text-decoration: none;
      font-size: 0.875rem;
      margin-bottom: 1rem;
      transition: color 0.2s ease;
    }
    
    .announcement-attachment:hover {
      color: #0ea5e9;
    }
    
    .announcement-actions {
      display: flex;
      justify-content: flex-end;
      padding-top: 1rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.8);
      backdrop-filter: blur(5px);
      z-index: 2000;
      align-items: center;
      justify-content: center;
    }
    
    .modal.show {
      display: flex;
    }
    
    .modal-content {
      background: rgba(30, 41, 59, 0.95);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 2rem;
      max-width: 400px;
      width: 90%;
      text-align: center;
      backdrop-filter: blur(10px);
    }
    
    .modal-title {
      font-size: 1.25rem;
      font-weight: 600;
      margin: 0 0 1rem;
      color: #f1f5f9;
    }
    
    .modal-message {
      color: #cbd5e1;
      margin-bottom: 1.5rem;
    }
    
    .modal-actions {
      display: flex;
      gap: 0.75rem;
      justify-content: center;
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
      
      .card {
        padding: 1rem;
      }
      
      .page-title {
        font-size: 1.5rem;
      }
      
      .page-header {
        padding: 1.5rem;
      }
      
      .announcement-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .announcement-date {
        margin-left: 0;
        margin-top: 0.5rem;
      }
      
      .announcement-actions {
        justify-content: center;
      }
      
      .modal-content {
        padding: 1.5rem;
      }
      
      .modal-actions {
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
      
      .announcement-card {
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
  </style>
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/navigation.css">
</head>
<body>
  <!-- Navigation - Sidebar + Mobile view-->
  <?php $cpage = 'post-announcement.php'; include '../includes/admin_navigation.php'; ?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Header -->
      <section class="page-header fade-in">
        <h1 class="page-title">Manage Announcements</h1>
        <p class="page-subtitle">Post important announcements for participants. They will be visible on participant dashboards.</p>
      </section>

      <!-- Add New Announcement Form -->
      <section class="mb-8 fade-in">
        <div class="card">
          <h2 class="heading-2">📢 Create New Announcement</h2>
          <form id="announcementForm" method="POST" action="../actions/admin/add_announcement.php" enctype="multipart/form-data">

            <div class="form-group">
              <label class="form-label" for="title">Announcement Title *</label>
              <input type="text" id="title" name="title" class="form-input" placeholder="Enter announcement title..." required>
            </div>
            
            <div class="form-group">
              <label class="form-label" for="description">Description *</label>
              <textarea id="description" name="description" class="form-textarea" placeholder="Enter announcement description..." required></textarea>
            </div>
            
            <div class="form-group">
              <label class="form-label" for="image">Image Upload (Optional)</label>
              <input type="file" id="image" name="image" class="form-file" accept="image/*">
            </div>
            
            <div class="form-group">
              <label class="form-label" for="document">Attach Document (Optional)</label>
              <input type="file" id="document" name="file" class="form-file" accept=".pdf,.pptx,.docx,.zip">
            </div>
            
            <button type="submit" class="btn btn-primary">
              📢 Publish Announcement
            </button>
          </form>
        </div>
      </section>

      <!-- Announcements List -->
      <section class="fade-in">
        <h2 class="heading-2">📋 Published Announcements</h2>
        
        <div id="announcementsList">

          <?php
          require_once '../config/db.php';

          $sql = "SELECT * FROM announcement ORDER BY created_at DESC";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $id = $row['id'];
                  $title = htmlspecialchars($row['title']);
                  $description = nl2br(htmlspecialchars($row['description']));
                  $image = !empty($row['image']) ? htmlspecialchars($row['image']) : '';
                  $attachment = !empty($row['attachment']) ? htmlspecialchars($row['attachment']) : '';
                  $date = date("d M Y, h:i A", strtotime($row['created_at']));
                  $folderPath = "../assets/announcements/" . date('ymd', strtotime($row['created_at'])) . '-' . $id . "/";
                  ?>

                  <div class="announcement-card" id="announcement-<?php echo $id; ?>">
                    <div class="announcement-header">
                      <h3 class="announcement-title"><?php echo $title; ?></h3>
                      <span class="announcement-date">Posted On: <?php echo $date; ?></span>
                    </div>

                    <p class="announcement-description">
                      <?php echo $description; ?>
                    </p>

                    <?php if (!empty($image)) { ?>
                      <a href="<?php echo $folderPath . $image; ?>" target="_blank" class="announcement-attachment">
                        🖼️ <?php echo $image; ?>
                      </a>
                    <?php } ?>

                    <?php if (!empty($attachment)) { ?>
                      <a href="<?php echo $folderPath . $attachment; ?>" target="_blank" class="announcement-attachment">
                        📄 <?php echo $attachment; ?>
                      </a>
                    <?php } ?>

                    <div class="announcement-actions">
                      <button class="btn btn-danger" onclick="deleteAnnouncement(<?php echo $id; ?>)">
                        🗑️ Delete
                      </button>
                    </div>
                  </div>

                  <?php
              }
          } else {
              echo "<p>No announcements found.</p>";
          }

          $conn->close();
          ?>

        </div>
      </section>
    </div>
  </main>

  <!-- Success Modal -->
  <div id="successModal" class="modal">
    <div class="modal-content">
      <h3 class="modal-title">✅ Success!</h3>
      <p class="modal-message">You have successfully posted the announcement.</p>
      <div class="modal-actions">
        <button class="btn btn-primary" onclick="closeSuccessModal()">OK</button>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="modal">
    <div class="modal-content">
      <h3 class="modal-title">⚠️ Confirm Delete</h3>
      <p class="modal-message">Are you sure you want to delete this announcement? This action cannot be undone.</p>
      <div class="modal-actions">
        <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>

        <button class="btn btn-primary" onclick="closeDeleteModal()">Cancel</button>
      </div>
    </div>
  </div>

  <script>
    let announcementToDelete = null;
    let announcementCounter = 2;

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

    // Handle form submission
    /*document.getElementById('announcementForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const title = document.getElementById('title').value;
      const description = document.getElementById('description').value;
      const imageFile = document.getElementById('image').files[0];
      const documentFile = document.getElementById('document').files[0];
      
      if (title && description) {
        // Create new announcement
        const newAnnouncement = createAnnouncementCard(title, description, imageFile, documentFile);
        
        // Add to the top of the announcements list
        const announcementsList = document.getElementById('announcementsList');
        announcementsList.insertAdjacentHTML('afterbegin', newAnnouncement);
        
        // Show success modal
        document.getElementById('successModal').classList.add('show');
        
        // Reset form
        this.reset();
      }
    });

    function createAnnouncementCard(title, description, imageFile, documentFile) {
      announcementCounter++;
      const now = new Date();
      const formattedDate = now.toLocaleDateString('en-GB', { 
        day: 'numeric', 
        month: 'short', 
        year: 'numeric' 
      }) + ', ' + now.toLocaleTimeString('en-US', { 
        hour: 'numeric', 
        minute: '2-digit',
        hour12: true 
      });

      let imageHtml = '';
      if (imageFile) {
        const imageUrl = URL.createObjectURL(imageFile);
        imageHtml = `<img src="${imageUrl}" alt="${title}" class="announcement-image">`;
      }

      let documentHtml = '';
      if (documentFile) {
        documentHtml = `
          <a href="#" class="announcement-attachment" onclick="downloadFile('${documentFile.name}')">
            📄 ${documentFile.name}
          </a>
        `;
      }

      return `
        <div class="announcement-card">
          <div class="announcement-header">
            <h3 class="announcement-title">${title}</h3>
            <span class="announcement-date">Posted On: ${formattedDate}</span>
          </div>
          <p class="announcement-description">${description}</p>
          ${imageHtml}
          ${documentHtml}
          <div class="announcement-actions">
            <button class="btn btn-danger" onclick="deleteAnnouncement(this)">
              🗑️ Delete
            </button>
          </div>
        </div>
      `;
    }*/

    // Success modal functions
    function closeSuccessModal() {
      document.getElementById('successModal').classList.remove('show');
      // Simulate page refresh by adding fade-in animation to new announcement
      const firstCard = document.querySelector('#announcementsList .announcement-card:first-child');
      if (firstCard) {
        firstCard.style.opacity = '0';
        firstCard.style.transform = 'translateY(-20px)';
        setTimeout(() => {
          firstCard.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
          firstCard.style.opacity = '1';
          firstCard.style.transform = 'translateY(0)';
        }, 100);
      }
    }

    // Delete announcement functions
    function deleteAnnouncement(announcementId) {
      // announcementToDelete = button.closest('.announcement-card');
      const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
      confirmDeleteBtn.setAttribute('onclick', `confirmDelete(${announcementId})`);
      document.getElementById('deleteModal').classList.add('show');
      
    }

    // function confirmDelete(announcementId) {
    //   if (announcementToDelete) {
    //     announcementToDelete.style.opacity = '0';
    //     announcementToDelete.style.transform = 'translateY(-20px)';
    //     setTimeout(() => {
    //       announcementToDelete.remove();
    //     }, 300);
    //   }
    //   closeDeleteModal();
    // }
    function confirmDelete(announcementId) {
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        confirmDeleteBtn.removeAttribute('onclick');
    
        closeDeleteModal();

        fetch("../actions/admin/delete_announcement.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "id=" + encodeURIComponent(announcementId)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Success → reload the page
                location.reload();
            } else {
                alert("Failed to delete announcement: " + (data.message || "Unknown error"));
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Something went wrong. Please try again.");
        });
    }

    function closeDeleteModal() {
      document.getElementById('deleteModal').classList.remove('show');
      announcementToDelete = null;
    }

    // Download file function
    function downloadFile(filename) {
      console.log('Downloading file:', filename);
      alert('Downloading: ' + filename);
    }

    // Close modals when clicking outside
    document.addEventListener('click', (event) => {
      const successModal = document.getElementById('successModal');
      const deleteModal = document.getElementById('deleteModal');
      
      if (event.target === successModal) {
        closeSuccessModal();
      }
      
      if (event.target === deleteModal) {
        closeDeleteModal();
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

    // Add hover effects to announcement cards
    document.addEventListener('DOMContentLoaded', () => {
      const addHoverEffect = (card) => {
        card.addEventListener('mouseenter', () => {
          card.style.transform = 'translateY(-4px)';
          card.style.boxShadow = '0 15px 35px rgba(0, 0, 0, 0.3)';
        });
        
        card.addEventListener('mouseleave', () => {
          card.style.transform = 'translateY(-2px)';
          card.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.2)';
        });
      };

      // Add hover effects to existing cards
      document.querySelectorAll('.announcement-card').forEach(addHoverEffect);

      // Observer for dynamically added cards
      const cardObserver = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
          mutation.addedNodes.forEach((node) => {
            if (node.nodeType === 1 && node.classList.contains('announcement-card')) {
              addHoverEffect(node);
            }
          });
        });
      });

      cardObserver.observe(document.getElementById('announcementsList'), {
        childList: true
      });
    });

    // Keyboard navigation for accessibility
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        if (document.getElementById('successModal').classList.contains('show')) {
          closeSuccessModal();
        }
        if (document.getElementById('deleteModal').classList.contains('show')) {
          closeDeleteModal();
        }
      }
    });

    // Form validation enhancements
    const titleInput = document.getElementById('title');
    const descriptionInput = document.getElementById('description');

    titleInput.addEventListener('input', function() {
      if (this.value.length > 100) {
        this.style.borderColor = '#f59e0b';
      } else {
        this.style.borderColor = '';
      }
    });

    descriptionInput.addEventListener('input', function() {
      if (this.value.length > 500) {
        this.style.borderColor = '#f59e0b';
      } else {
        this.style.borderColor = '';
      }
    });

    // File input validation
    document.getElementById('image').addEventListener('change', function() {
      const file = this.files[0];
      if (file && file.size > 5 * 1024 * 1024) { // 5MB limit
        alert('Image file size should be less than 5MB');
        this.value = '';
      }
    });

    document.getElementById('document').addEventListener('change', function() {
      const file = this.files[0];
      if (file && file.size > 10 * 1024 * 1024) { // 10MB limit
        alert('Document file size should be less than 10MB');
        this.value = '';
      }
    });
  </script>
</body>
</html>