<?php
$page = 'dashboard';
$pageTitle = 'Vendor Reports & Analytics';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left">
      <h1>Vendor Reports &amp; Analytics</h1>
      <p class="muted">Generate performance and compliance reports</p>
    </div>
    <div class="header-right">
      <button class="btn btn-primary" data-vendor-action="run-report">Run Report</button>
    </div>
  </div>

  <div class="content-wrapper">
    <div class="content-card">
      <div class="card-header">
        <h3>Recent Reports</h3>
      </div>
      <div class="card-body">
        <div class="data-table">
          <div class="table-row">
            <div>Vendor Performance - Jan 2026</div>
            <div>Generated: 2026-02-01</div>
            <div><a class="btn-text" href="#">Download</a></div>
          </div>
          <div class="table-row">
            <div>Compliance Snapshot - Q4 2025</div>
            <div>Generated: 2026-01-15</div>
            <div><a class="btn-text" href="#">Download</a></div>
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
          <button type="submit" id="genericModalSubmit" class="btn btn-primary">Run</button>
        </div>
      </form>
    </div>
  </div>

  <script src="<?php echo $basePath; ?>js/vendor.js"></script>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>