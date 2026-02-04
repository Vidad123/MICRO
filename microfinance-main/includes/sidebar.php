<?php
// sidebar.php - left navigation (updated: added Vendor Portal group)
if (!isset($basePath)) $basePath = '';
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <div class="logo-container">
      <div class="logo-wrapper">
        <img src="<?php echo $basePath; ?>img/logo.png" alt="Logo" class="logo">
      </div>
      <div class="logo-text">
        <h2 class="app-name">Microfinance</h2>
        <span class="app-tagline">32005</span>
      </div>
    </div>
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
      <i data-lucide="panel-left-close"></i>
    </button>
  </div>

  <nav class="sidebar-nav" aria-label="Main navigation">
    <div class="nav-section">
      <span class="nav-section-title">MAIN MENU</span>

      <a href="<?php echo $basePath; ?>modules/dashboard.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) === 'dashboard.php') ? 'active' : ''; ?>">
        <i data-lucide="layout-dashboard"></i>
        <span>Dashboard</span>
      </a>

      <!-- Vendor Portal -->
      <div class="nav-item-group">
        <button class="nav-item has-submenu" data-module="vendor">
          <div class="nav-item-content">
            <i data-lucide="box"></i>
            <span>Vendor Portal</span>
          </div>
          <i data-lucide="chevron-down" class="submenu-icon"></i>
        </button>

        <div class="submenu" id="submenu-vendor">
          <a href="<?php echo $basePath; ?>modules/vendor_registration.php" class="submenu-item">
            <i data-lucide="user-plus"></i>
            <span>Vendor Registration Administration</span>
          </a>

          <a href="<?php echo $basePath; ?>modules/vendor_profile.php" class="submenu-item">
            <i data-lucide="user-check"></i>
            <span>Vendor Profile Management</span>
          </a>

          <a href="<?php echo $basePath; ?>modules/vendor_accreditation.php" class="submenu-item">
            <i data-lucide="clipboard-check"></i>
            <span>Vendor Accreditation &amp; Compliance Review</span>
          </a>

          <a href="<?php echo $basePath; ?>modules/vendor_contracts.php" class="submenu-item">
            <i data-lucide="file-text"></i>
            <span>Contract &amp; Document Oversight</span>
          </a>

          <a href="<?php echo $basePath; ?>modules/vendor_performance.php" class="submenu-item">
            <i data-lucide="bar-chart-2"></i>
            <span>Vendor Performance Monitoring</span>
          </a>

          <a href="<?php echo $basePath; ?>modules/vendor_reports.php" class="submenu-item">
            <i data-lucide="file-bar-chart"></i>
            <span>Vendor Reports &amp; Analytics</span>
          </a>
        </div>
      </div>
      <!-- End Vendor Portal -->

    </div>

    <div class="nav-section">
      <span class="nav-section-title">SETTINGS</span>

      <a href="#" class="nav-item">
        <i data-lucide="settings"></i>
        <span>Configuration</span>
      </a>

      <a href="<?php echo $basePath; ?>login.php" class="nav-item">
        <i data-lucide="log-out"></i>
        <span>Logout</span>
      </a>
    </div>
  </nav>

  <div class="sidebar-footer">
    <div class="user-profile" role="button" tabindex="0">
      <div class="user-avatar">
        <img src="<?php echo $basePath; ?>img/profile.png" alt="User">
      </div>
      <div class="user-info">
        <span class="user-name">John Doe</span>
        <span class="user-role">Administrator</span>
      </div>
      <button class="user-menu-btn" aria-label="More">
        <i data-lucide="more-vertical"></i>
      </button>
    </div>
  </div>
</aside>