<?php
$page = 'dashboard';
$pageTitle = 'Contract & Document Oversight';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left">
      <h1>Contract &amp; Document Oversight</h1>
      <p class="muted">Upload and review contracts; link documents to Document Tracking</p>
    </div>
    <div class="header-right">
      <button class="btn btn-primary" data-vendor-action="upload-contract">Upload Contract</button>
    </div>
  </div>

  <div class="content-wrapper">
    <div class="content-grid">
      <div class="content-card">
        <div class="card-header"><h3>Linked Documents</h3></div>
        <div class="card-body">
          <div class="data-table">
            <div class="table-row">
              <div>Contract_ARS_2025.pdf</div>
              <div>Vendor: AR Supply</div>
              <div><a href="#" class="btn-text">Download</a></div>
            </div>
          </div>
        </div>
      </div>

      <div class="content-card">
        <div class="card-header"><h3>Document Tracking</h3></div>
        <div class="card-body">
          <p class="muted">Integration stub: link uploaded docs to Document Tracking module.</p>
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