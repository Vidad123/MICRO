<?php
$page = 'dashboard';
$pageTitle = 'Compensation Planning';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="page-header">
    <div class="header-left"><h1>Compensation Planning</h1><p class="muted">Design and evaluate compensation plans</p></div>
  </div>

  <div class="content-wrapper">
    <div class="card content-card">
      <div class="card-header"><h3 class="card-title">Active Compensation Plans</h3></div>
      <div class="card-body">
        <ul class="plan-list">
          <li><strong>Q1 Bonus Plan</strong><div class="muted">Targets: Sales — payout structure and tiers</div></li>
          <li><strong>Senior Retention Plan</strong><div class="muted">Retention bonuses for senior staff over 2+ years</div></li>
        </ul>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>