<?php
$page = 'dashboard';
$pageTitle = 'Vendor Registration Administration';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left">
      <h1>Vendor Registration Administration</h1>
      <p class="muted">Create vendor accounts and validate vendor data</p>
    </div>
    <div class="header-right">
      <button class="btn btn-primary" data-vendor-action="add-vendor">Add Vendor</button>
    </div>
  </div>

  <div class="content-wrapper">
    <div class="content-grid">
      <div class="content-card">
        <div class="card-header">
          <h3>Pending Validations</h3>
          <button class="btn-text">View All</button>
        </div>
        <div class="card-body">
          <div class="data-table" id="pendingValidationsList">
            <!-- Placeholder rows — replace by server-rendered rows -->
            <div class="table-row">
              <div class="client-info">
                <div class="client-avatar" style="background:#2ca078">SM</div>
                <div>
                  <div class="client-name">Santos Merchants</div>
                  <div class="client-detail">Email: santos@example.com</div>
                </div>
              </div>
              <div class="amount">TIN: 123-456-789</div>
              <div><button class="btn-small" data-vendor-action="validate-vendor">Validate</button></div>
            </div>

            <div class="table-row">
              <div class="client-info">
                <div class="client-avatar" style="background:#4f46e5">AR</div>
                <div>
                  <div class="client-name">AR Supply</div>
                  <div class="client-detail">Email: ar@example.com</div>
                </div>
              </div>
              <div class="amount">TIN: 987-654-321</div>
              <div><button class="btn-small" data-vendor-action="validate-vendor">Validate</button></div>
            </div>
          </div>
        </div>
      </div>

      <div class="content-card">
        <div class="card-header">
          <h3>Recently Created</h3>
        </div>
        <div class="card-body">
          <div class="data-table">
            <div class="table-row">
              <div class="client-info">
                <div class="client-avatar" style="background:#ef4444">LW</div>
                <div>
                  <div class="client-name">Lisa Williams</div>
                  <div class="client-detail">Email: lisa@example.com</div>
                </div>
              </div>
              <div class="amount">TIN: 555-222-111</div>
              <div><button class="btn-small" data-vendor-action="edit-vendor">Edit</button></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Generic Modal (shared) -->
  <div id="genericModalOverlay" class="otp-overlay" aria-hidden="true" style="display:block;">
    <div id="genericModal" class="otp-popup" role="dialog" aria-modal="true" style="display:block;">
      <button id="genericModalClose" class="close-otp" aria-label="Close"><i data-lucide="x"></i></button>
      <div class="otp-header">
        <h2 id="genericModalTitle">Modal Title</h2>
      </div>
      <form id="genericModalForm">
        <div class="otp-inputs" id="genericModalFields" style="display:block; flex-direction:column; gap:12px;">
          <!-- dynamic fields here -->
        </div>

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