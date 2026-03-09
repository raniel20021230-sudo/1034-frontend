<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Checkout - Niel's Agriculture</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@800&display=swap" />
    <link rel="stylesheet" href="payment.css" />
    <style>
      body {
        font-family: var(--default-font-family);
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        position: relative;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }

      .back-button {
        position: fixed;
        top: 30px;
        left: 30px;
        width: 32px;
        height: 32px;
        background: #62bb8b;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        z-index: 100;
        color: white;
      }

      .back-button:hover {
        background: #52a878;
        transform: scale(1.08);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      }

      .back-button:active {
        transform: scale(0.95);
      }

      .payment-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        padding: 40px;
        max-width: 600px;
        width: 100%;
        animation: slideUp 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }

      @keyframes slideUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .checkout-title {
        font-size: 32px;
        font-weight: 800;
        color: #000;
        text-align: center;
        margin-bottom: 30px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        letter-spacing: 0.5px;
      }

      .order-summary {
        background: #d1feca;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        max-height: 200px;
        overflow-y: auto;
      }

      .order-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #7db9c3;
      }

      .order-item:last-child {
        border-bottom: none;
      }

      .order-total {
        font-size: 18px;
        font-weight: 800;
        color: #000;
        text-align: right;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 2px solid #7db9c3;
      }

      .form-group {
        margin-bottom: 20px;
      }

      .form-group label {
        display: block;
        font-weight: 600;
        color: #000;
        margin-bottom: 8px;
        font-size: 14px;
      }

      .form-group input,
      .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #7db9c3;
        border-radius: 8px;
        font-family: inherit;
        font-size: 14px;
        box-sizing: border-box;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }

      .form-group input:focus,
      .form-group textarea:focus {
        outline: none;
        border-color: #52b3b4;
        background: #a8d3dc;
        box-shadow: 0 0 0 3px rgba(82, 179, 180, 0.1);
        transform: translateY(-2px);
      }

      .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
      }

      .section-title {
        font-size: 18px;
        font-weight: 800;
        color: #000;
        margin-top: 25px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #52b3b4;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
      }

      .checkout-btn {
        width: 100%;
        padding: 15px;
        background: #44af9a;
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        margin-top: 20px;
        box-shadow: 0 4px 12px rgba(68, 175, 154, 0.3);
      }

      .checkout-btn:hover {
        background: #38907a;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
      }

      .checkout-btn:active {
        transform: translateY(0);
        box-shadow: 0 4px 12px rgba(68, 175, 154, 0.3);
      }

      .success-modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        animation: fadeIn 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }

      @keyframes fadeIn {
        from {
          opacity: 0;
        }
        to {
          opacity: 1;
        }
      }

      .success-content {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        max-width: 500px;
        width: 90%;
      }

      @keyframes slideUp {
        from {
          transform: translate(-50%, -30%);
          opacity: 0;
        }
        to {
          transform: translate(-50%, -50%);
          opacity: 1;
        }
      }

      .success-icon {
        font-size: 60px;
        margin-bottom: 20px;
        animation: bounce 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      }

      @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
      }

      .success-title {
        font-size: 28px;
        font-weight: 800;
        color: #44af9a;
        margin-bottom: 15px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      }

      .success-text {
        font-size: 16px;
        color: #666;
        margin-bottom: 25px;
        line-height: 1.6;
      }

      .success-btn {
        background: #44af9a;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        box-shadow: 0 4px 12px rgba(68, 175, 154, 0.3);
      }

      .success-btn:hover {
        background: #38907a;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      }

      .success-btn:active {
        transform: translateY(0);
        box-shadow: 0 4px 12px rgba(68, 175, 154, 0.3);
      }

      .error-msg {
        color: #d32f2f;
        font-size: 12px;
        margin-top: 5px;
        display: none;
      }
    </style>
  </head>
  <body>
    <button class="back-button" onclick="goBack()" title="Go Back">â† Back</button>
    
    <div class="payment-container">
      <div class="checkout-title">Checkout</div>

      <!-- Order Summary -->
      <div class="order-summary" id="orderSummary">
        <div style="text-align: center; color: #666;">Loading order summary...</div>
      </div>

      <!-- Checkout Form -->
      <form id="checkoutForm" onsubmit="handleCheckout(event)">
        <!-- Customer Info Section -->
        <div class="section-title">Customer Information</div>

        <div class="form-row">
          <div class="form-group">
            <label for="fullName">Full Name *</label>
            <input type="text" id="fullName" name="fullName" required placeholder="Enter your full name">
            <div class="error-msg" id="nameError">Please enter your full name</div>
          </div>
          <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" required placeholder="Enter your email">
            <div class="error-msg" id="emailError">Please enter a valid email</div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
            <div class="error-msg" id="phoneError">Please enter a valid phone number</div>
          </div>
          <div class="form-group">
            <label for="address">Address *</label>
            <input type="text" id="address" name="address" required placeholder="Enter your address">
            <div class="error-msg" id="addressError">Please enter your address</div>
          </div>
        </div>

        <!-- Payment Section -->
        <div class="section-title">Payment Method</div>

        <div class="form-group">
          <label for="paymentMethod">Select Payment Method *</label>
          <select id="paymentMethod" name="paymentMethod" required style="width: 100%; padding: 12px; border: 2px solid #7db9c3; border-radius: 8px; font-family: inherit; font-size: 14px;">
            <option value="">Choose a payment method</option>
            <option value="credit_card">Credit Card</option>
            <option value="debit_card">Debit Card</option>
            <option value="gcash">GCash</option>
            <option value="paypal">PayPal</option>
            <option value="bank_transfer">Bank Transfer</option>
          </select>
        </div>

        <button type="submit" class="checkout-btn">Complete Purchase</button>
      </form>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="success-modal">
      <div class="success-content">
        <div class="success-icon">âœ“</div>
        <div class="success-title">Thank You for Your Purchase!</div>
        <div class="success-text" id="successText">
          Your order has been successfully placed.<br>
          <strong>Order Confirmation</strong><br>
          <br>
          <span id="confirmDetails"></span>
        </div>
        <button class="success-btn" onclick="goHome()">Continue Shopping</button>
      </div>
    </div>

    <script>
      // Load order summary from cart
      function loadOrderSummary() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const orderSummary = document.getElementById('orderSummary');

        if (cart.length === 0) {
          orderSummary.innerHTML = '<div style="text-align: center; color: #d32f2f; padding: 20px;">Your cart is empty. <a href="products.php" style="color: #44af9a; text-decoration: none; font-weight: 800;">Go back to shop</a></div>';
          document.getElementById('checkoutForm').style.display = 'none';
          return;
        }

        let html = '<strong style="font-size: 16px; color: #000;">Order Summary</strong><br>';
        let total = 0;

        cart.forEach(item => {
          html += `
            <div class="order-item">
              <span>${item.name} x1</span>
              <span>â‚±${item.price.toFixed(2)}</span>
            </div>
          `;
          total += item.price;
        });

        html += `<div class="order-total">Total: â‚±${total.toFixed(2)}</div>`;
        orderSummary.innerHTML = html;

        // Store total for later use
        sessionStorage.setItem('orderTotal', total.toFixed(2));
      }

      // Handle form submission
      function handleCheckout(event) {
        event.preventDefault();

        // Get form values
        const fullName = document.getElementById('fullName').value.trim();
        const email = document.getElementById('email').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const address = document.getElementById('address').value.trim();
        const paymentMethod = document.getElementById('paymentMethod').value;

        // Basic validation
        if (!fullName) {
          showError('nameError');
          return;
        }
        if (!email || !email.includes('@')) {
          showError('emailError');
          return;
        }
        if (!phone || phone.length < 10) {
          showError('phoneError');
          return;
        }
        if (!address) {
          showError('addressError');
          return;
        }
        if (!paymentMethod) {
          alert('Please select a payment method');
          return;
        }

        // Clear errors
        clearErrors();

        // Store order information
        const orderData = {
          fullName: fullName,
          email: email,
          phone: phone,
          address: address,
          paymentMethod: paymentMethod,
          cart: JSON.parse(localStorage.getItem('cart')),
          orderTotal: sessionStorage.getItem('orderTotal'),
          timestamp: new Date().toISOString()
        };

        localStorage.setItem('lastOrder', JSON.stringify(orderData));

        // Show success message
        showSuccessModal(orderData);
      }

      function showError(elementId) {
        document.getElementById(elementId).style.display = 'block';
      }

      function clearErrors() {
        document.querySelectorAll('.error-msg').forEach(el => {
          el.style.display = 'none';
        });
      }

      function showSuccessModal(orderData) {
        const confirmDetails = `
          <strong>Order ID:</strong> ${Math.random().toString(36).substr(2, 9).toUpperCase()}<br>
          <strong>Name:</strong> ${orderData.fullName}<br>
          <strong>Email:</strong> ${orderData.email}<br>
          <strong>Phone:</strong> ${orderData.phone}<br>
          <strong>Address:</strong> ${orderData.address}<br>
          <strong>Total Amount:</strong> â‚±${orderData.orderTotal}<br>
          <strong>Payment Method:</strong> ${orderData.paymentMethod.replace('_', ' ').toUpperCase()}
        `;

        document.getElementById('confirmDetails').innerHTML = confirmDetails;
        document.getElementById('successModal').style.display = 'block';

        // Clear cart after successful purchase
        localStorage.removeItem('cart');
      }

      function goHome() {
        window.location.href = 'landingpage.php';
      }

      function goBack() {
        window.history.back();
      }

      // Initialize on page load
      window.addEventListener('DOMContentLoaded', function() {
        loadOrderSummary();
      });
    </script>
  </body>
</html>


