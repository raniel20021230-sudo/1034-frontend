<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Niel's Agriculture Products</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@600;700;800&display=swap" />
    <link rel="stylesheet" href="loginpage.css" />
    <style>
      body {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }

      .frame-btn {
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }
      .frame-btn:hover {
        filter: brightness(1.2);
        transform: scale(1.08);
      }
      .frame-btn:active {
        transform: scale(0.95);
      }

      .create-account, .create-account-link {
        cursor: pointer;
        color: #0066cc;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }
      .create-account:hover, .create-account-link:hover {
        text-decoration: underline;
        color: #0052a3;
        text-shadow: 0 2px 4px rgba(0, 82, 163, 0.2);
      }
    </style>
  </head>
  <body>
    <div class="main-container">
      <div class="flex-row-cb">
        <div class="rectangle" onclick="goToAdminLogin()" style="cursor: pointer;"><span class="admin">ADMIN</span></div>
        <div class="frame">
          <div class="arrow-left-fill frame-btn" onclick="goBack()" title="Back to Landing Page"></div>
          <div class="round-home frame-btn" onclick="goHome()" title="Back to Home"></div>
        </div>
      </div>
      <div class="frame-1">
        <div class="login-or">
          <span class="login-2">LOGIN<br /> </span><span class="or">OR</span
          ><span class="create-account-link" onclick="goToSignup()">CREATE ACCOUNT</span>
        </div>
        <span class="email">Email:</span>
        <input type="email" id="loginEmail" class="rectangle-3" placeholder="Enter your email">
        <span class="password-label">Password:</span>
        <input type="password" id="loginPassword" class="rectangle-5" placeholder="Enter your password">
        <div class="check-box" id="rememberCheckbox"></div>
        <span class="remember-me" onclick="toggleRemember()">Remember me</span>
        <button class="rounded-rectangle" onclick="handleLogin()">
          Sign in
        </button>
      </div>
      <div class="b"></div>
    </div>

    <script>
      // Back button function
      function goBack() {
        console.log('Going back to landing page');
        window.history.back();
      }

      // Home button function
      function goHome() {
        console.log('Going home to landing page');
        window.location.href = 'landingpage.php';
      }

      // Redirect to signup page
      function goToSignup() {
        console.log('Redirecting to signup page');
        window.location.href = 'signuppage.php';
      }

      // Redirect to admin login page
      function goToAdminLogin() {
        console.log('Redirecting to admin login page');
        window.location.href = 'adminlogin.php';
      }

      // Handle login
      function handleLogin() {
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPassword').value;

        if (!email || !password) {
          alert('Please enter both email and password');
          return;
        }

        if (!email.includes('@')) {
          alert('Please enter a valid email address');
          return;
        }

        if (password.length < 6) {
          alert('Password must be at least 6 characters');
          return;
        }

        // Get registered users from localStorage
        const users = JSON.parse(localStorage.getItem('registeredUsers')) || [];
        
        // Find user with matching email and password
        const user = users.find(u => u.email === email && u.password === password);
        
        if (!user) {
          alert('Invalid email or password. Please try again or create a new account.');
          return;
        }

        // Mark user as logged in
        localStorage.setItem('currentUser', JSON.stringify({
          fullName: user.fullName,
          email: user.email,
          username: user.username,
          loggedIn: true
        }));

        console.log('Login successful for:', { email, username: user.username });
        alert('Login successful! Welcome back.');
        window.location.href = 'landingpage.php';
      }

      // Toggle remember me checkbox
      function toggleRemember() {
        const checkbox = document.getElementById('rememberCheckbox');
        checkbox.style.backgroundColor = checkbox.style.backgroundColor === 'rgb(59, 59, 59)' ? 'white' : 'rgb(59, 59, 59)';
      }

      // Add enter key functionality
      document.addEventListener('keypress', function(event) {
        if (event.key === 'Enter') {
          handleLogin();
        }
      });

      // Add smooth transitions and ripple effects
      document.addEventListener('DOMContentLoaded', function() {
        const frameButtons = document.querySelectorAll('.frame-btn');
        frameButtons.forEach(button => {
          button.addEventListener('mousedown', function(e) {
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


