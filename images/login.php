<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Header Login Popup with OTP</title>
  <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Abril Fatface', serif;
      margin: 0;
      background: #f9f3e5;
    }

    /* Header */
    header {
      background: #c0863a;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 { margin: 0; font-size: 1.5em; }
    .login-btn {
      background: white;
      color: #c0863a;
      border: none;
      padding: 8px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }

    /* Popup overlay */
    .popup-overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.4);
      display: none;
      justify-content: center;
      align-items: center;
      backdrop-filter: blur(3px);
      animation: fadeIn 0.5s ease-in-out;
    }

    /* Popup box */
    .popup-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      width: 320px;
      position: relative;
    }
    .popup-box h2 {
      margin-top: 0;
      text-align: center;
      color: #c0863a;
    }
    .popup-box input {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    .popup-box button {
      width: 100%;
      padding: 10px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 18px;
      cursor: pointer;
      color: #999;
    }
    .resend-btn {
      background-color: #c0863a;
      margin-top: 5px;
    }

    @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <h1>My Website</h1>
    <button class="login-btn" onclick="openPopup()">Login</button>
  </header>

  <!-- Popup -->
  <div class="popup-overlay" id="popup">
    <div class="popup-box">
      <span class="close-btn" onclick="closePopup()">×</span>
      <h2>Login</h2>

      <!-- Step 1: Mobile + Captcha -->
      <div id="step1">
        <input type="tel" placeholder="Enter Mobile Number" id="mobile">
        <div id="captchaQuestion"></div>
        <input type="text" placeholder="Enter Captcha Answer" id="captchaInput">
        <button onclick="verifyCaptcha()">Verify Captcha</button>
        <button class="resend-btn" onclick="generateCaptcha()">Resend Captcha</button>
      </div>

      <!-- Step 2: OTP -->
      <div id="step2" style="display:none;">
        <p>OTP sent to your mobile number.</p>
        <input type="text" placeholder="Enter OTP" id="otpInput">
        <button onclick="verifyOTP()">Verify OTP</button>
        <button class="resend-btn" onclick="resendOTP()">Resend OTP</button>
        <button class="resend-btn" onclick="backToCaptcha()">Back</button>
      </div>
    </div>
  </div>

  <script>
    let correctAnswer = 0;
    let generatedOTP = "";

    function openPopup() {
      document.getElementById("popup").style.display = "flex";
      generateCaptcha();
    }

    function closePopup() {
      document.getElementById("popup").style.display = "none";
      document.getElementById("step1").style.display = "block";
      document.getElementById("step2").style.display = "none";
    }

    function generateCaptcha() {
      const num1 = Math.floor(Math.random() * 10) + 1;
      const num2 = Math.floor(Math.random() * 10) + 1;
      correctAnswer = num1 + num2;
      document.getElementById("captchaQuestion").textContent = `What is ${num1} + ${num2}?`;
    }

    function verifyCaptcha() {
      const mobile = document.getElementById("mobile").value.trim();
      const captcha = document.getElementById("captchaInput").value.trim();

      if (!mobile || mobile.length !== 10 || isNaN(mobile)) {
        alert("Please enter a valid 10-digit mobile number.");
        return;
      }
      if (parseInt(captcha) !== correctAnswer) {
        alert("Captcha incorrect. Try again.");
        generateCaptcha();
        return;
      }

      // Move to OTP step
      generatedOTP = Math.floor(1000 + Math.random() * 9000).toString(); // 4-digit OTP
      alert("Demo OTP (for testing): " + generatedOTP);
      document.getElementById("step1").style.display = "none";
      document.getElementById("step2").style.display = "block";
    }

    function verifyOTP() {
      const otp = document.getElementById("otpInput").value.trim();
      if (otp === generatedOTP) {
        alert("✅ Login successful!");
        closePopup();
      } else {
        alert("Incorrect OTP. Please try again.");
      }
    }

    function resendOTP() {
      generatedOTP = Math.floor(1000 + Math.random() * 9000).toString();
      alert("New Demo OTP: " + generatedOTP);
    }

    function backToCaptcha() {
      document.getElementById("step2").style.display = "none";
      document.getElementById("step1").style.display = "block";
      generateCaptcha();
    }
  </script>

</body>
</html>
