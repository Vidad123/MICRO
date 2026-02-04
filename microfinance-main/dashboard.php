<?php
$pageTitle = 'Dashboard';
$basePath = '../'; // because this file is in modules/
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <header class="page-header">
    <div class="header-left">
      <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i data-lucide="menu"></i>
      </button>
      <div class="header-title">
        <h1>Dashboard Overview</h1>
        <p>Welcome back, John! Here's what's happening today.</p>
      </div>
    </div>
    <div class="header-right">
      <div class="search-box">
        <i data-lucide="search"></i>
        <input type="search" placeholder="Search...">
      </div>
      <button class="icon-btn">
        <i data-lucide="bell"></i>
      </button>
    </div>
  </header>

  <div class="content-wrapper">
    <!-- Stats Grid -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon" style="background: rgba(44, 160, 120, 0.1); color: var(--brand-green);">
          <i data-lucide="users"></i>
        </div>
        <div class="stat-content">
          <span class="stat-label">Total Clients</span>
          <h3 class="stat-value">2,847</h3>
        </div>
      </div>

      <!-- Add other stat cards and content copied from your original dashboard HTML -->
    </div>

    <!-- Content Grid, Recent Applications, etc... -->
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>