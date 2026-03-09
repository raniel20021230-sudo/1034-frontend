<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up - Niel's Agriculture Products</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@600;800&display=swap" />
    <link rel="stylesheet" href="signuppage.css" />
    <style>
      .arrow-back-btn {
        cursor: pointer;
      }
      .arrow-back-btn:hover {
        filter: brightness(1.2);
        transform: scale(1.1);
      }
      .log-in-link {
        cursor: pointer;
        color: #0066cc;
      }
      .log-in-link:hover {
        text-decoration: underline;
        color: #0052a3;
      }
      input[type="text"], input[type="email"], input[type="password"], input[type="tel"] {
        padding: 8px 12px !important;
        border: 2px solid #7db9c3 !important;
        border-radius: 4px !important;
        font-family: Inter, sans-serif !important;
        font-size: 14px !important;
        color: #000 !important;
        background: #a8d3dc !important;
      }
      input:focus {
        background: #8cc9d7 !important;
        border-color: #52b3b4 !important;
        box-shadow: 0 0 0 3px rgba(82, 179, 180, 0.1) !important;
        outline: none !important;
      }
      #agreeCheckbox {
        cursor: pointer;
        margin-right: 8px;
      }
      button {
        cursor: pointer;
      }
    </style>
  </head>
  <body>
    <div class="main-container">
      <div class="arrow-back arrow-back-btn" onclick="goBack()" title="Back to Login"></div>
      <div class="sign-up-section">
        <span class="sign-up-agriculture"
          >SIGN UP FOR AGRICULTURE<br /> 
          or</span
        ><span class="log-in log-in-link" onclick="goToLogin()">Log in</span
        ><span class="full-name">Full Name:</span>
        <input type="text" id="fullName" class="rectangle" placeholder="Enter your full name">
        <span class="email-address">Email Address:</span
        ><input type="email" id="emailAddress" class="rectangle-1" placeholder="Enter your email">
        
        <span class="password">Password:</span>
        <input type="password" id="password" class="rectangle-2" placeholder="Enter your password">
        
        <span class="password">confirm-password:</span>
        <span class="confirm-password-label">Confirm Password:</span>
        <input type="password" id="confirmPassword" class="rectangle-confirm" placeholder="Confirm your password">
        
        <span class="address-location">Address / Location:</span>
        <input type="text" id="address" class="rectangle-3" placeholder="Enter your address">
        
        <span class="phone-number">Phone Number:</span>
        <input type="tel" id="phoneNumber" class="rectangle-4" placeholder="Enter your phone number">
        
        <span class="username-label">Username:</span>
        <input type="text" id="username" class="rectangle-9" placeholder="Enter your username">
        
        <div style="position: relative; margin: 30px auto 0; width: 300px; display: flex; align-items: center; justify-content: center; z-index: 30;">
          <input type="checkbox" id="agreeCheckbox" onclick="toggleAgree()" style="width: 18px; height: 18px; cursor: pointer; margin-right: 10px; flex-shrink: 0;">
          <span onclick="toggleAgree()" style="cursor: pointer; color: #000; user-select: none; font-size: 14px; font-family: Inter, sans-serif;">I agree to the Terms & Privacy Policy</span>
        </div>
        
        <button class="rectangle-c" onclick="handleSignup()">
          <span class="sign-up-d">SIGN UP</span>
        </button>
        
        <span class="have-account">Already have an account?</span>
        <span class="log-in-5 log-in-link" onclick="goToLogin()">log in</span>
      </div>
      <div class="rectangle-e"></div>
    </div>

    <script>
      function goBack() {
        console.log('Navigating to login page');
        window.location.href = 'loginpage.php';
      }

      function goToLogin() {
        console.log('Redirecting to login page');
        window.location.href = 'loginpage.php';
      }

      function toggleAgree() {
        const checkbox = document.getElementById('agreeCheckbox');
        checkbox.checked = !checkbox.checked;
      }

      function handleSignup() {
        const fullName = document.getElementById('fullName').value;
        const email = document.getElementById('emailAddress').value;
        const password = document.getElementById('password').value;
        const address = document.getElementById('address').value;
        const phoneNumber = document.getElementById('phoneNumber').value;
        const username = document.getElementById('username').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        const agreeCheckbox = document.getElementById('agreeCheckbox').checked;

        if (!fullName || !email || !password || !address || !phoneNumber || !username || !confirmPassword) {
          alert('Please fill in all fields');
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

        if (password !== confirmPassword) {
          alert('Passwords do not match');
          return;
        }

        if (phoneNumber.length < 10) {
          alert('Please enter a valid phone number');
          return;
        }

        if (!agreeCheckbox) {
          alert('You must agree to the Terms & Privacy Policy');
          return;
        }

        // Get existing users from localStorage
        let users = JSON.parse(localStorage.getItem('registeredUsers')) || [];
        
        // Check if email already exists
        if (users.some(user => user.email === email)) {
          alert('Email already registered. Please log in or use a different email.');
          return;
        }

        // Create new user object
        const newUser = {
          fullName,
          email,
          password,
          username,
          address,
          phoneNumber,
          createdAt: new Date().toISOString()
        };

        // Add user to registered users
        users.push(newUser);
        localStorage.setItem('registeredUsers', JSON.stringify(users));

        // Mark user as logged in
        localStorage.setItem('currentUser', JSON.stringify({
          fullName,
          email,
          username,
          loggedIn: true
        }));

        console.log('Account created successfully:', { fullName, email, username });
        alert('Account created successfully!');
        window.location.href = 'landingpage.php';
      }

      document.addEventListener('keypress', function(event) {
        if (event.key === 'Enter') {
          handleSignup();
        }
      });

      document.addEventListener('DOMContentLoaded', function() {
        const arrowBack = document.querySelector('.arrow-back-btn');
        if (arrowBack) {
          arrowBack.addEventListener('mousedown', function(e) {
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
        }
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


