<?php
require_once __DIR__ . '/../includes/auth.php';
require_auth();

$page = 'dashboard';
$pageTitle = 'Vendor Profile Management';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left">
      <h1>Vendor Profile Management</h1>
      <p class="muted">View and update vendor information</p>
    </div>
    <div class="header-right">
      <input class="input-field" placeholder="Search by name, email or TIN" id="vendorSearch" />
      <button class="btn btn-primary" data-vendor-action="add-vendor">Add Vendor</button>
    </div>
  </div>

  <div class="content-wrapper">
    <div class="content-card">
      <div class="card-header"><h3>Vendors</h3></div>
      <div class="card-body">
        <div class="data-table" id="vendorList">
          <div class="table-row">
            <div class="client-info">
              <!-- vendor rows should be rendered server-side or fetched via API -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>