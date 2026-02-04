<?php
require_once __DIR__ . '/../includes/auth.php';
require_auth();

$page = 'dashboard';
$pageTitle = 'Dashboard';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left">
      <h1>Dashboard</h1>
      <p class="muted">Welcome to the admin dashboard</p>
    </div>
  </div>

  <div class="content-wrapper">
    <div class="content-card">
      <div class="card-header"><div><h3 class="card-title">Upcoming Payments</h3><p class="card-subtitle">Payments due in the next 7 days</p></div><button class="btn-text">View Calendar</button></div>
        <div class="card-body">
          <div class="payment-list">
            <div class="payment-item">
              <div class="payment-date"><span class="date-day">15</span><span class="date-month">Dec</span></div>
              <div class="payment-details"><div class="payment-client">Michael Chen</div><div class="payment-type">Monthly Installment</div></div>
              <div class="payment-amount">$850</div>
            </div>
            <!-- more items... -->
          </div>
        </div>
      </div>

      <div class="content-card">
        <div class="card-header"><div><h3 class="card-title">Recent Activity</h3><p class="card-subtitle">Latest system activities</p></div></div>
        <div class="card-body">
          <div class="activity-list">
            <!-- activity items -->
          </div>
        </div>
      </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>