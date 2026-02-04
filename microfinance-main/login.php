<?php
$page = 'auth';
$pageTitle = 'Sign In — Microfinance';
$basePath = '';
include __DIR__ . '/includes/header.php';
?>
<!-- Theme toggle is provided by style.css -->
<button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
  <i data-lucide="sun" class="sun-icon"></i>
  <i data-lucide="moon" class="moon-icon"></i>
</button>

<div class="container">
  <div class="auth-card">
    <div class="logo-section">
      <a href="index.php" class="logo-wrapper" style="text-decoration:none; color:inherit;">
        <img src="<?php echo $basePath; ?>img/logo.png" class="logo" alt="Logo">
        <span class="logo-text">Microfinance</span>
      </a>
    </div>

    <div class="form-wrapper active" id="loginForm">
      <div class="form-header">
        <h1 class="form-title">Welcome back</h1>
        <p class="form-subtitle">Sign in to continue to your account</p>
      </div>

      <form class="form" onsubmit="handleLogin(event)">
        <div class="input-group">
          <label class="input-label" for="loginEmail">Email</label>
          <div class="input-wrapper">
            <i data-lucide="mail" class="input-icon"></i>
            <input id="loginEmail" type="email" class="input-field" placeholder="name@company.com" required>
          </div>
        </div>

        <div class="input-group">
          <label class="input-label" for="loginPassword">Password</label>
          <div class="input-wrapper">
            <i data-lucide="lock" class="input-icon"></i>
            <input id="loginPassword" type="password" class="input-field" placeholder="Enter your password" required>
            <button type="button" class="toggle-password" onclick="togglePassword('loginPassword')">
              <i data-lucide="eye" class="eye-icon"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary">
          <span>Sign in</span>
          <i data-lucide="arrow-right" class="btn-icon"></i>
        </button>
      </form>

      <div class="form-footer">
        <p class="footer-text">Don't have an account? <button class="link" onclick="switchForm('register')">Sign up</button></p>
      </div>
    </div>

    <div class="form-wrapper" id="registerForm">
      <!-- Registration form content from template -- keep same fields as in original file -->
      <!-- omitted here for brevity; paste the register form portion from the template if you need it -->
    </div>
  </div>
</div>

<!-- OTP overlay markup included here as in template -->
<div class="otp-overlay" id="otpOverlay">
  <div class="otp-popup">
    <button class="close-otp" id="closeOtpPopup"><i data-lucide="x"></i></button>
    <div class="otp-header">
      <h2>Verify Your Email</h2>
      <p>Enter the 6-digit code sent to your email</p>
    </div>
    <form id="otpForm">
      <div class="otp-inputs" id="otpInputs"></div>
      <div class="otp-actions">
        <button type="submit" class="btn btn-primary" id="verifyOtpBtn"><span>Verify OTP</span><i data-lucide="check" class="btn-icon"></i></button>
        <div class="resend-otp">Didn't receive the code? <a href="#" id="resendOtp">Resend OTP</a> <span id="otpTimer" class="otp-timer"></span></div>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>