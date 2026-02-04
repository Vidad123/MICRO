<?php
$page = 'dashboard';
$pageTitle = 'Vendor Accreditation & Compliance Review';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left">
      <h1>Accreditation &amp; Compliance Review</h1>
      <p class="muted">Check accreditation requirements and monitor compliance status</p>
    </div>
    <div class="header-right">
      <button class="btn btn-primary" data-vendor-action="add-vendor">Add Vendor</button>
    </div>
  </div>

  <div class="content-wrapper">
    <div class="content-grid">
      <div class="content-card">
        <div class="card-header"><h3>Accreditation Checklist</h3></div>
        <div class="card-body">
          <form onsubmit="event.preventDefault(); alert('Stub: submit accreditation review');">
            <div style="display:flex;flex-direction:column;gap:10px;">
              <label><input type="checkbox" /> Valid business permit</label>
              <label><input type="checkbox" /> Valid tax registration</label>
              <label><input type="checkbox" /> Insurance certificate</label>
              <label><input type="checkbox" /> ID photocopy</label>
            </div>
            <div style="margin-top:12px;">
              <button class="btn btn-primary" type="submit">Record Accreditation</button>
            </div>
          </form>
        </div>
      </div>

      <div class="content-card">
        <div class="card-header"><h3>Compliance Status</h3></div>
        <div class="card-body">
          <div class="data-table">
            <div class="table-row">
              <div class="client-info">
                <div class="client-avatar" style="background:#3b82f6">RV</div>
                <div>
                  <div class="client-name">River Vending</div>
                  <div class="client-detail">Accredited: Yes</div>
                </div>
              </div>
              <div class="amount">Last Check: 2026-01-12</div>
              <div><button class="btn-small" data-vendor-action="validate-vendor">Record Check</button></div>
            </div>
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