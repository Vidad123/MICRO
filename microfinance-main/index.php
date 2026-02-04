<?php
$page = 'landing';
$pageTitle = 'Microfinance';
$basePath = '';
include __DIR__ . '/includes/header.php';
?>
<!-- Navigation (kept in page per template) -->
<nav>
  <div class="logo">
    <div class="sidebar-logo-icon">
      <img src="<?php echo $basePath; ?>img/logo.png" alt="Logo" style="width:24px;height:24px;object-fit:contain">
    </div>
    Microfinance
  </div>

  <ul class="nav-menu">
    <li><a onclick="scrollToSection('hero')">Home</a></li>
    <li><a onclick="scrollToSection('services')">Services</a></li>
    <li><a onclick="scrollToSection('features')">Why Us</a></li>
    <li><a onclick="scrollToSection('process')">How It Works</a></li>
    <li><a onclick="scrollToSection('about')">About</a></li>
  </ul>

  <div class="nav-actions">
    <div class="nav-buttons">
      <button class="theme-toggle" title="Toggle dark mode" aria-label="Toggle theme">
        <svg viewBox="0 0 24 24" class="sun-icon"><circle cx="12" cy="12" r="5"></circle></svg>
        <svg viewBox="0 0 24 24" class="moon-icon" style="display:none;"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
      </button>
      <a class="btn btn-register" href="login.php">Register</a>
      <a class="btn btn-login" href="login.php">Log In</a>
    </div>
    <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="mobileMenu">
      <svg viewBox="0 0 24 24" width="24" height="24"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
    </button>
  </div>
</nav>
<div class="nav-overlay" aria-hidden="true"></div>

<!-- Hero -->
<section class="hero" id="hero">
  <span class="hero-badge">
    <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
    Trusted
  </span>

  <h1>Empowering Your Financial <span class="highlight">Dreams</span></h1>
  <p class="hero-subtitle">LEMON provides affordable microfinance solutions tailored for Filipino entrepreneurs, families, and communities. Turn your financial goals into reality with transparent, flexible lending.</p>

  <button class="cta-button primary" onclick="handleCTA()">
    <span>Start Your Application</span>
    <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
  </button>

  <div class="scroll-indicator">
    <span>Scroll to explore</span>
    <a href="#services" class="scroll-down-dude"></a>
  </div>
</section>

<!-- Stats, Services, Features, Process, Testimonials, About, Eligibility, CTA, Footer sections
     Use the same HTML content from your template (omitted here for brevity).
     The original index.html content should be pasted below exactly if you want full content replicated.
     For brevity this file contains the hero and core structure; paste remaining sections from your index.html as needed.
-->

<?php include __DIR__ . '/includes/footer.php'; ?>