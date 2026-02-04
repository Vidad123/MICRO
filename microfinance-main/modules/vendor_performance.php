<?php
$page = 'dashboard';
$pageTitle = 'Vendor Performance Monitoring';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left">
      <h1>Vendor Performance Monitoring</h1>
      <p class="muted">Ratings, KPIs and performance indicators</p>
    </div>
  </div>

  <div class="content-wrapper">
    <section class="stats-cards" style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(44,160,120,0.08);color:var(--brand-green)"><i data-lucide="star"></i></div>
        <div class="stat-content">
          <div class="stat-label">Average Rating</div>
          <div class="stat-value">4.6 / 5</div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,0.06);color:#3b82f6"><i data-lucide="trending-up"></i></div>
        <div class="stat-content">
          <div class="stat-label">On-time Delivery</div>
          <div class="stat-value">93%</div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,193,7,0.06);color:var(--brand-yellow)"><i data-lucide="clock"></i></div>
        <div class="stat-content">
          <div class="stat-label">Average SLA</div>
          <div class="stat-value">2.3 days</div>
        </div>
      </div>
    </section>

    <div style="margin-top:18px;" class="content-card">
      <div class="card-header"><h3>Vendor KPI Table</h3></div>
      <div class="card-body">
        <div class="data-table">
          <div class="table-row">
            <div>AR Supply</div>
            <div>Rating: 4.8</div>
            <div>On-time: 96%</div>
            <div><button class="btn-small" data-vendor-action="add-rating">Add Rating</button></div>
          </div>
          <div class="table-row">
            <div>Santos Merchants</div>
            <div>Rating: 4.2</div>
            <div>On-time: 88%</div>
            <div><button class="btn-small" data-vendor-action="add-rating">Add Rating</button></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Generic Modal -->
  <div id="genericModalOverlay" class="otp-overlay" aria-hidden="true" style="display:block;">
    <div id="genericModal" class="otp-popup" role="dialog" aria-modal="true" style="display:block;">
      <button id="genericModalClose" class="close-otp" aria-label="Close"><i data-lucide="x"></i></button>
      <div class="otp-header">
        <h2 id="genericModalTitle">Modal Title</h2>
      </div>
      <form id="genericModalForm">
        <div class="otp-inputs" id="genericModalFields" style="display:block; flex-direction:column; gap:12px;"></div>
        <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:12px;">
          <button type="button" id="genericModalCancel" class="btn btn-outline" onclick="window.VendorModal && window.VendorModal.hide()">Cancel</button>
          <button type="submit" id="genericModalSubmit" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script src="<?php echo $basePath; ?>js/vendor.js"></script>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>