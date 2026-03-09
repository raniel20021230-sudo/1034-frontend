
<?php
// index.php - Niel's Agriculture Products
$page_title = "Niel's Agriculture Products";
$hero_heading = "NIEL's AGRICULTURE PRODUCTS";
$hero_subtext = "From farm to table! Order fresh agricultural products online today and enjoy natural goodness every day.";
$nav_links = ["PRODUCTS", "ABOUT US", "CONTACT US"];
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Limelight:wght@400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inria+Serif:wght@700&display=swap" />
    <link rel="stylesheet" href="landingpage.css" />
    <style>
      .nav-link {
        text-decoration: none;
        color: inherit;
      }
      .interactive-btn {
        border: none;
        padding: 0;
        font-family: inherit;
        color: inherit;
      }
      button.rectangle {
        background: #3f965c !important;
        width: auto;
        height: 39px;
        padding: 0 16px !important;
        border-radius: 8px !important;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
        box-shadow: 0 4px 12px rgba(63, 150, 92, 0.3) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
      }

      button.rectangle:hover {
        background: #2d7a42 !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2) !important;
      }

      button.rectangle:active {
        transform: translateY(0) !important;
        box-shadow: 0 4px 12px rgba(63, 150, 92, 0.3) !important;
      }

      /* User Profile Modal */
      .profile-modal {
        display: none;
        position: fixed;
        top: 50px;
        right: 30px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        z-index: 2000;
        min-width: 280px;
        animation: slideDown 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }

      @keyframes slideDown {
        from {
          opacity: 0;
          transform: translateY(-10px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .profile-header {
        background: linear-gradient(135deg, #3f965c 0%, #2d7a42 100%);
        padding: 20px;
        border-radius: 12px 12px 0 0;
        color: white;
        text-align: center;
      }

      .profile-username {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 5px;
      }

      .profile-email {
        font-size: 12px;
        opacity: 0.9;
      }

      .profile-body {
        padding: 15px 20px;
      }

      .profile-info-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 13px;
        color: #666;
        border-bottom: 1px solid #f0f0f0;
      }

      .profile-info-row:last-child {
        border-bottom: none;
      }

      .profile-info-label {
        font-weight: 600;
        color: #333;
      }

      .profile-info-value {
        color: #666;
      }

      .profile-footer {
        padding: 15px 20px;
        border-top: 1px solid #f0f0f0;
        text-align: center;
      }

      .logout-btn {
        background: #d32f2f;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        width: 100%;
        box-shadow: 0 2px 8px rgba(211, 47, 47, 0.2);
      }

      .logout-btn:hover {
        background: #b71c1c;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
      }

      .logout-btn:active {
        transform: translateY(0);
      }

      .profile-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: transparent;
        z-index: 1999;
      }

      .profile-overlay.active {
        display: block;
      }

      .login {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        width: 100%;
      }

      .login-1 {
        font-size: 14px;
        font-weight: 900;
        color: white;
        text-align: center;
        white-space: nowrap;
      }

      .empty-space {
        display: none;
      }
    </style>
  </head>
  <body>
    <div class="main-container">
      <div class="frame"></div>
      <div class="flex-row-ad">
        <button class="rectangle interactive-btn" onclick="toggleProfileModal()">
          <span class="login-1" id="loginBtnText">LOGIN</span>
        </button>

        <!-- User Profile Modal -->
        <div class="profile-overlay" id="profileOverlay" onclick="closeProfileModal()"></div>
        <div class="profile-modal" id="profileModal">
          <div class="profile-header">
            <div class="profile-username" id="profileUsername">Username</div>
            <div class="profile-email" id="profileEmail">email@example.com</div>
          </div>
          <div class="profile-body">
            <div class="profile-info-row">
              <span class="profile-info-label">Full Name:</span>
              <span class="profile-info-value" id="profileFullName">-</span>
            </div>
            <div class="profile-info-row">
              <span class="profile-info-label">Status:</span>
              <span class="profile-info-value" style="color: #4caf50; font-weight: 600;">âœ“ Logged In</span>
            </div>
          </div>
          <div class="profile-footer">
            <button class="logout-btn" onclick="handleLogout()">Sign Out</button>
          </div>
        </div>

        <div class="rectangle-2">
          <span class="products nav-link" onclick="handleNavClick('products')">
            PRODUCTS
          </span>
          <span class="about-us nav-link" onclick="handleNavClick('about')">
            ABOUT US
          </span>
          <span class="contact-us nav-link" onclick="handleNavClick('contact')">
            CONTACT US
          </span>
        </div>
      </div>
      <span class="niels-agriculture-products">
        <?php echo htmlspecialchars($hero_heading); ?></span>
      <span class="farm-to-table">
        <?php echo htmlspecialchars($hero_subtext); ?></span>
      <div class="rectangle-3" onclick="handleSeeProducts()">
        <span class="see-products">SEE PRODUCTS</span>
      </div>
      <div class="flex-row-af">
        <div class="mdi-regenerative-agriculture" onclick="handleIconClick('agriculture')"></div>
        <div class="group"></div>
        <div class="healthicons-agriculture-worker" onclick="handleIconClick('worker')"></div>
      </div>
      <div class="b"></div>
      <div class="rectangle-4"></div>
    </div>

    <script>
      // Check if user is logged in
      function isUserLoggedIn() {
        const currentUser = localStorage.getItem('currentUser');
        if (!currentUser) return false;
        try {
          const user = JSON.parse(currentUser);
          return user.loggedIn === true;
        } catch (e) {
          return false;
        }
      }

      // Toggle profile modal
      function toggleProfileModal() {
        if (isUserLoggedIn()) {
          const modal = document.getElementById('profileModal');
          const overlay = document.getElementById('profileOverlay');
          modal.style.display = modal.style.display === 'block' ? 'none' : 'block';
          overlay.classList.toggle('active');
        } else {
          window.location.href = 'loginpage.php';
        }
      }

      // Close profile modal
      function closeProfileModal() {
        document.getElementById('profileModal').style.display = 'none';
        document.getElementById('profileOverlay').classList.remove('active');
      }

      // Logout handler
      function handleLogout() {
        if (confirm('Are you sure you want to log out?')) {
          localStorage.removeItem('currentUser');
          window.location.reload();
        }
      }

      // Navigation handler
      function handleNavClick(section) {
        console.log('Navigating to:', section);
        
        // Check authentication for products
        if (section === 'products' && !isUserLoggedIn()) {
          alert('Sign in first');
          if (confirm('Would you like to sign in now?')) {
            window.location.href = 'loginpage.php';
          }
          return;
        }
        
        switch(section) {
          case 'products':
            window.location.href = 'products.php';
            break;
          case 'about':
            window.location.href = 'aboutus.php';
            break;
          case 'contact':
            window.location.href = 'contactus.php';
            break;
        }
      }

      // See Products handler
      function handleSeeProducts() {
        console.log('See Products clicked');
        if (!isUserLoggedIn()) {
          alert('Sign in first');
          if (confirm('Would you like to sign in now?')) {
            window.location.href = 'loginpage.php';
          }
          return;
        }
        window.location.href = 'products.php';
      }

      // Icon interaction handler
      function handleIconClick(iconType) {
        console.log('Icon clicked:', iconType);
        alert('Icon clicked: ' + (iconType === 'agriculture' ? 'Agriculture Feature' : 'Agriculture Worker'));
        // Add tooltips or additional content here
      }

      // Update UI based on login status
      function updateLoginButton() {
        const loginBtnText = document.getElementById('loginBtnText');
        const profileModal = document.getElementById('profileModal');
        
        if (isUserLoggedIn()) {
          const currentUser = JSON.parse(localStorage.getItem('currentUser'));
          loginBtnText.textContent = 'LOGOUT';
          
          // Update profile modal
          document.getElementById('profileUsername').textContent = currentUser.username || currentUser.email;
          document.getElementById('profileEmail').textContent = currentUser.email;
          document.getElementById('profileFullName').textContent = currentUser.fullName || '-';
        } else {
          loginBtnText.textContent = 'LOGIN';
        }
      }

      // Add smooth scroll behavior
      document.addEventListener('DOMContentLoaded', function() {
        updateLoginButton();
        
        // Close profile modal when clicking outside
        document.addEventListener('click', function(e) {
          const button = document.querySelector('button.rectangle');
          const modal = document.getElementById('profileModal');
          if (!button.contains(e.target) && !modal.contains(e.target)) {
            closeProfileModal();
          }
        });
        
        // Add ripple effect on click
        document.querySelectorAll('[onclick]').forEach(element => {
          element.addEventListener('mousedown', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
              position: absolute;
              width: ${size}px;
              height: ${size}px;
              background: rgba(255, 255, 255, 0.5);
              border-radius: 50%;
              left: ${x}px;
              top: ${y}px;
              pointer-events: none;
              animation: ripple 0.6s ease-out;
            `;
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
          });
        });
      });
    </script>

    <style>
      @keyframes ripple {
        to {
          transform: scale(4);
          opacity: 0;
        }
      }
    </style>
  </body>
</html>

