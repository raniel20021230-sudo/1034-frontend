<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login - Niel's Agriculture Products</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@600;800&display=swap" />
    <link rel="stylesheet" href="adminlogin.css" />
    <style>
      #adminEmail, #adminPassword {
        position: absolute;
        width: 261px;
        height: 37px;
        background: #a8d3dc !important;
        border: 2px solid #7db9c3 !important;
        border-radius: 10px !important;
        padding: 8px 12px !important;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Ubuntu, "Helvetica Neue", Helvetica, Arial, sans-serif !important;
        font-size: 14px !important;
        color: #000 !important;
        outline: none !important;
      }

      #adminEmail:focus, #adminPassword:focus {
        background: #8cc9d7 !important;
        border-color: #52b3b4 !important;
        box-shadow: 0 0 0 3px rgba(82, 179, 180, 0.1) !important;
      }

      #adminEmail::placeholder, #adminPassword::placeholder {
        color: #666 !important;
      }

      .rectangle-4 {
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }

      .rectangle-4:hover {
        background: #52a878 !important;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25) !important;
        transform: translateY(-2px);
      }

      .rectangle-4:active {
        transform: translateY(0);
      }

      .frame {
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }

      .frame:hover {
        background: #52a878 !important;
        transform: scale(1.05);
      }

      .check-box {
        cursor: pointer;
      }

      .check-box:hover {
        filter: brightness(1.1);
        transform: scale(1.05);
      }

      .remember-me {
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }

      .remember-me:hover {
        color: #1a1a1a;
        text-decoration: underline;
      }
    </style>
  </head>
  <body>
    <div class="main-container">
      <div class="flex-row-dd">
        <div class="admin">
          <span class="admin-1">ADMIN</span><span class="nbsp"> </span>
        </div>
        <div class="frame" onclick="goBack()" title="Back to Landing Page"><div class="arrow-left-fill"></div></div>
      </div>
      <div class="rectangle">
        <span class="login">LOGIN</span>
        <span class="email">Email:</span>
        <input type="email" id="adminEmail" class="rectangle-2" placeholder="Enter admin email">
        <span class="password-label">Password:</span>
        <input type="password" id="adminPassword" class="rectangle-3" placeholder="Enter admin password">
        <div class="rectangle-4" onclick="handleAdminLogin()"><span class="sign-in">Sign in</span></div>
        <div class="check-box" id="adminRememberCheckbox"></div>
        <span class="remember-me" onclick="toggleAdminRemember()">Remember me</span>
      </div>
      <div class="rectangle-5"></div>
    </div>

    <script>
      // Admin login function
      function handleAdminLogin() {
        const email = document.getElementById('adminEmail').value;
        const password = document.getElementById('adminPassword').value;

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

        // Admin credentials - load from config file or use defaults
        let adminCredentials = {
          email: 'admin@nielsagriculture.com',
          password: 'admin123'
        };

        // Try to check if custom credentials exist (via API)
        fetch('check_admin_config.php')
          .then(r => r.json())
          .then(data => {
            if (data.exists) {
              adminCredentials = data;
            }
            
            // Check if credentials match - AFTER loading from API
            if (email === adminCredentials.email && password === adminCredentials.password) {
              // Mark admin as logged in
              localStorage.setItem('currentAdmin', JSON.stringify({
                email: email,
                role: 'admin',
                loggedIn: true,
                loginTime: new Date().toISOString()
              }));

              console.log('Admin login successful for:', email);
              alert('Admin login successful! Welcome.');
              
              // Record login in database
              const formData = new FormData();
              formData.append('action', 'recordLogin');
              formData.append('email', email);
              formData.append('role', 'admin');

              fetch('admin.php', {method: 'POST', body: formData})
                .then(r => r.json())
                .catch(e => {
                  // Still redirect even if db record fails
                  window.location.href = 'admin.php';
                })
                .then(() => {
                  window.location.href = 'admin.php'; // Redirect to admin dashboard
                });
            } else {
              alert('Invalid admin credentials. Please try again.');
              console.log('Failed admin login attempt for:', email);
            }
          })
          .catch(e => {
            console.log('Error checking credentials:', e);
            alert('Error validating credentials. Please try again.');
          });
      }

      // Toggle remember me checkbox for admin
      function toggleAdminRemember() {
        const checkbox = document.getElementById('adminRememberCheckboard');
        if (checkbox.style.backgroundColor === 'rgb(59, 59, 59)') {
          checkbox.style.backgroundColor = 'white';
          localStorage.setItem('adminRememberMe', 'false');
        } else {
          checkbox.style.backgroundColor = 'rgb(59, 59, 59)';
          localStorage.setItem('adminRememberMe', 'true');
        }
      }

      // Back button function
      function goBack() {
        console.log('Going back to landing page');
        window.history.back();
      }

      // Add enter key functionality for admin login
      document.addEventListener('keypress', function(event) {
        if (event.key === 'Enter') {
          handleAdminLogin();
        }
      });

      // Check if admin was remembered from previous session
      document.addEventListener('DOMContentLoaded', function() {
        const rememberMe = localStorage.getItem('adminRememberMe');
        if (rememberMe === 'true') {
          const adminEmail = localStorage.getItem('adminEmail');
          if (adminEmail) {
            document.getElementById('adminEmail').value = adminEmail;
            document.getElementById('adminRememberCheckbox').style.backgroundColor = 'rgb(59, 59, 59)';
          }
        }
      });
    </script>
  </body>
</html>


