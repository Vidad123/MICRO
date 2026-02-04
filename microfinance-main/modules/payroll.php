<?php
$page = 'dashboard';
$pageTitle = 'Payroll';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left"><h1>Payroll</h1><p class="muted">Manage employee payroll and compensation cycles</p></div>
  </div>

  <div class="content-wrapper">
    <div class="card content-card">
      <div class="card-header"><h3 class="card-title">Recent Payroll Runs</h3></div>
      <div class="card-body">
        <div class="table-row">
          <div>Payroll #2026-01</div>
          <div>Processed by Admin</div>
          <div>Jan 31, 2026</div>
          <div><button class="btn-small">View</button></div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>