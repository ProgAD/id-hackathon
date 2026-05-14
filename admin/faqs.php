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
  <title>Manage FAQs - ID Hackathon 2025</title>
  <meta name="description" content="Admin FAQs page for ID Hackathon 2025" />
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
    .form-textarea {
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
    .form-textarea:focus {
      outline: none;
      border-color: #22d3ee;
      box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
    }
    
    .form-textarea {
      resize: vertical;
      min-height: 120px;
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
    
    .btn-small {
      padding: 0.5rem 1rem;
      font-size: 0.75rem;
    }
    
    /* FAQ Accordion Styles */
    .faq-item {
      background: rgba(51, 65, 85, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      margin-bottom: 1rem;
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
      overflow: hidden;
    }
    
    .faq-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    .faq-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.5rem;
      cursor: pointer;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      position: relative;
    }
    
    .faq-question {
      font-size: 1.125rem;
      font-weight: 600;
      color: #f1f5f9;
      margin: 0;
      flex: 1;
      padding-right: 2rem;
    }
    
    .faq-toggle {
      background: linear-gradient(135deg, #22d3ee, #2563eb);
      color: #0f172a;
      border: none;
      width: 2rem;
      height: 2rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s ease;
      margin-left: 1rem;
      flex-shrink: 0;
    }
    
    .faq-toggle.expanded {
      transform: rotate(180deg);
    }
    
    .faq-content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, padding 0.3s ease;
    }
    
    .faq-content.expanded {
      max-height: 500px;
    }
    
    .faq-answer {
      padding: 1.5rem;
      color: #cbd5e1;
      line-height: 1.6;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .faq-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 1.5rem;
      font-size: 0.75rem;
      color: #94a3b8;
    }
    
    .faq-date {
      font-style: italic;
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
      
      .faq-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }
      
      .faq-question {
        padding-right: 0;
      }
      
      .faq-toggle {
        align-self: flex-end;
        margin-left: 0;
      }
      
      .faq-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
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
      
      .faq-item {
        margin-bottom: 0.75rem;
      }
      
      .faq-header {
        padding: 1rem;
      }
      
      .faq-answer {
        padding: 1rem;
      }
      
      .faq-meta {
        padding: 0.75rem 1rem;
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
    
    /* FAQ Question prefix styling */
    .faq-question::before {
      content: "Q: ";
      color: #22d3ee;
      font-weight: 700;
    }
    
    .faq-answer::before {
      content: "A: ";
      color: #22d3ee;
      font-weight: 700;
    }
  </style>
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/navigation.css">
</head>
<body>
  <!-- Navigation - Sidebar + Mobile view-->
  <?php $cpage = 'faqs.php'; include '../includes/admin_navigation.php'; ?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Header -->
      <section class="page-header fade-in">
        <h1 class="page-title">Manage FAQs</h1>
        <p class="page-subtitle">Create and manage frequently asked questions for participants.</p>
      </section>

      <!-- Add FAQ Form -->
      <section class="mb-8 fade-in">
        <div class="card">
          <h2 class="heading-2">❓ Add New FAQ</h2>
          <form id="faqForm" method="POST" action="../actions/admin/add_faq.php">

            <div class="form-group">
              <label class="form-label" for="question">Question *</label>
              <input type="text" id="question" name="question" class="form-input" placeholder="Enter frequently asked question..." required>
            </div>
            
            <div class="form-group">
              <label class="form-label" for="answer">Answer *</label>
              <textarea id="answer" name="answer" class="form-textarea" placeholder="Enter detailed answer..." required></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">
              ❓ Add FAQ
            </button>
          </form>
        </div>
      </section>

      <!-- FAQs List -->
      <section class="fade-in">
        <h2 class="heading-2">📋 Published FAQs</h2>
        
        <div id="faqsList">
          <!-- FAQ 1 -->
          <?php
          require_once '../config/db.php';

          // Fetch FAQs
          $sql = "SELECT id, question, answer, created_at FROM faqs ORDER BY created_at DESC";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $faqId     = $row['id'];
                  $question  = htmlspecialchars($row['question']);
                  $answer    = nl2br(htmlspecialchars($row['answer']));
                  $date      = date("d M Y, g:i A", strtotime($row['created_at']));
                  ?>
                  
                  <div class="faq-item" id="faq-<?php echo $faqId; ?>">
                      <div class="faq-header" onclick="toggleFaq(this)">
                        <h3 class="faq-question"><?php echo $question; ?></h3>
                        <button class="faq-toggle">▼</button>
                      </div>
                      <div class="faq-content">
                        <div class="faq-answer"><?php echo $answer; ?></div>
                        <div class="faq-meta">
                          <span class="faq-date">Posted On: <?php echo $date; ?></span>
                          <button class="btn btn-danger btn-small" onclick="deleteFaq(<?php echo $faqId; ?>)">
                            🗑️ Delete
                          </button>
                        </div>
                      </div>
                  </div>

                  <?php
              }
          } else {
              echo "<p>No FAQs available yet.</p>";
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
      <p class="modal-message">FAQ added successfully.</p>
      <div class="modal-actions">
        <button class="btn btn-primary" onclick="closeSuccessModal()">OK</button>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="modal">
    <div class="modal-content">
      <h3 class="modal-title">⚠️ Confirm Delete</h3>
      <p class="modal-message">Are you sure you want to delete this FAQ? This action cannot be undone.</p>
      <div class="modal-actions">
        <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
        <button class="btn btn-primary" onclick="closeDeleteModal()">Cancel</button>
      </div>
    </div>
  </div>

  <script>
    let faqToDelete = null;
    let faqCounter = 2;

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
    /*document.getElementById('faqForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const question = document.getElementById('question').value;
      const answer = document.getElementById('answer').value;
      
      if (question && answer) {
        // Create new FAQ
        const newFaq = createFaqItem(question, answer);
        
        // Add to the top of the FAQs list
        const faqsList = document.getElementById('faqsList');
        faqsList.insertAdjacentHTML('afterbegin', newFaq);
        
        // Show success modal
        document.getElementById('successModal').classList.add('show');
        
        // Reset form
        this.reset();
      }
    });

    function createFaqItem(question, answer) {
      faqCounter++;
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

      return `
        <div class="faq-item">
          <div class="faq-header" onclick="toggleFaq(this)">
            <h3 class="faq-question">${question}</h3>
            <button class="faq-toggle">▼</button>
          </div>
          <div class="faq-content">
            <div class="faq-answer">${answer}</div>
            <div class="faq-meta">
              <span class="faq-date">Posted On: ${formattedDate}</span>
              <button class="btn btn-danger btn-small" onclick="deleteFaq(this)">
                🗑️ Delete
              </button>
            </div>
          </div>
        </div>
      `;
    }*/

    // Toggle FAQ accordion
    function toggleFaq(header) {
      const faqItem = header.closest('.faq-item');
      const content = faqItem.querySelector('.faq-content');
      const toggle = faqItem.querySelector('.faq-toggle');
      
      // Close other FAQs
      document.querySelectorAll('.faq-item').forEach(item => {
        if (item !== faqItem) {
          const otherContent = item.querySelector('.faq-content');
          const otherToggle = item.querySelector('.faq-toggle');
          otherContent.classList.remove('expanded');
          otherToggle.classList.remove('expanded');
        }
      });
      
      // Toggle current FAQ
      content.classList.toggle('expanded');
      toggle.classList.toggle('expanded');
    }

    // Success modal functions
    function closeSuccessModal() {
      document.getElementById('successModal').classList.remove('show');
      // Simulate page refresh by adding fade-in animation to new FAQ
      const firstFaq = document.querySelector('#faqsList .faq-item:first-child');
      if (firstFaq) {
        firstFaq.style.opacity = '0';
        firstFaq.style.transform = 'translateY(-20px)';
        setTimeout(() => {
          firstFaq.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
          firstFaq.style.opacity = '1';
          firstFaq.style.transform = 'translateY(0)';
        }, 100);
      }
    }

    // Delete FAQ functions
    function deleteFaq(faQId) {
      const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
      confirmDeleteBtn.setAttribute('onclick', `confirmDelete(${faQId})`);
      
      document.getElementById('deleteModal').classList.add('show');
    }

    function confirmDelete(faQId) {

      const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
      confirmDeleteBtn.removeAttribute('onclick');
  
      closeDeleteModal();

      fetch("../actions/admin/delete_faq.php", {
          method: "POST",
          headers: {
              "Content-Type": "application/x-www-form-urlencoded"
          },
          body: "id=" + encodeURIComponent(faQId)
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
      faqToDelete = null;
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

    // Add hover effects to FAQ items
    document.addEventListener('DOMContentLoaded', () => {
      const addHoverEffect = (faqItem) => {
        faqItem.addEventListener('mouseenter', () => {
          faqItem.style.transform = 'translateY(-4px)';
          faqItem.style.boxShadow = '0 15px 35px rgba(0, 0, 0, 0.3)';
        });
        
        faqItem.addEventListener('mouseleave', () => {
          faqItem.style.transform = 'translateY(-2px)';
          faqItem.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.2)';
        });
      };

      // Add hover effects to existing FAQ items
      document.querySelectorAll('.faq-item').forEach(addHoverEffect);

      // Observer for dynamically added FAQ items
      const faqObserver = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
          mutation.addedNodes.forEach((node) => {
            if (node.nodeType === 1 && node.classList.contains('faq-item')) {
              addHoverEffect(node);
            }
          });
        });
      });

      faqObserver.observe(document.getElementById('faqsList'), {
        childList: true
      });
    });

    // Keyboard navigation for accessibility
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        // Close any open modals
        if (document.getElementById('successModal').classList.contains('show')) {
          closeSuccessModal();
        }
        if (document.getElementById('deleteModal').classList.contains('show')) {
          closeDeleteModal();
        }
        
        // Close any open FAQs
        document.querySelectorAll('.faq-content.expanded').forEach(content => {
          const faqItem = content.closest('.faq-item');
          const toggle = faqItem.querySelector('.faq-toggle');
          content.classList.remove('expanded');
          toggle.classList.remove('expanded');
        });
      }
    });

    // Form validation enhancements
    /*const questionInput = document.getElementById('question');
    const answerInput = document.getElementById('answer');

    questionInput.addEventListener('input', function() {
      if (this.value.length > 200) {
        this.style.borderColor = '#f59e0b';
      } else {
        this.style.borderColor = '';
      }
    });

    answerInput.addEventListener('input', function() {
      if (this.value.length > 1000) {
        this.style.borderColor = '#f59e0b';
      } else {
        this.style.borderColor = '';
      }
    });*/

    // Prevent accordion toggle when clicking delete button
    document.addEventListener('click', (event) => {
      if (event.target.closest('.btn-danger')) {
        event.stopPropagation();
      }
    });

    // Auto-expand first FAQ on page load (optional enhancement)
    setTimeout(() => {
      const firstFaq = document.querySelector('.faq-item');
      if (firstFaq) {
        const content = firstFaq.querySelector('.faq-content');
        const toggle = firstFaq.querySelector('.faq-toggle');
        content.classList.add('expanded');
        toggle.classList.add('expanded');
      }
    }, 500);

    // Search functionality (bonus feature)
    function addSearchFunctionality() {
      const searchInput = document.createElement('input');
      searchInput.type = 'text';
      searchInput.className = 'form-input';
      searchInput.placeholder = 'Search FAQs...';
      searchInput.style.marginBottom = '1rem';
      
      const faqsSection = document.querySelector('.fade-in:last-child');
      const heading = faqsSection.querySelector('.heading-2');
      heading.insertAdjacentElement('afterend', searchInput);
      
      searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
          const question = item.querySelector('.faq-question').textContent.toLowerCase();
          const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
          
          if (question.includes(searchTerm) || answer.includes(searchTerm)) {
            item.style.display = 'block';
          } else {
            item.style.display = 'none';
          }
        });
      });
    }

    // Uncomment the line below to enable search functionality
    // addSearchFunctionality();

    // FAQ statistics (bonus feature)
    function updateFaqStats() {
      const totalFaqs = document.querySelectorAll('.faq-item').length;
      const heading = document.querySelector('.fade-in:last-child .heading-2');
      heading.textContent = `📋 Published FAQs (${totalFaqs})`;
    }

    // Update stats on page load and after adding/deleting FAQs
    updateFaqStats();

    // Update stats when FAQs are added or removed
    const faqsListObserver = new MutationObserver(() => {
      setTimeout(updateFaqStats, 100);
    });

    faqsListObserver.observe(document.getElementById('faqsList'), {
      childList: true
    });
  </script>
</body>
</html>