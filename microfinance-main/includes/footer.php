<?php
if (!isset($page)) $page = 'landing';
if (!isset($basePath)) $basePath = '';
?>
<!-- Page footer scripts -->
<?php if ($page === 'landing'): ?>
  <script src="<?php echo $basePath; ?>js/landing.js"></script>
<?php elseif ($page === 'dashboard'): ?>
  <script src="<?php echo $basePath; ?>js/dashboard.js"></script>
<?php elseif ($page === 'auth'): ?>
  <script src="<?php echo $basePath; ?>js/login.js"></script>
<?php else: ?>
  <script src="<?php echo $basePath; ?>js/landing.js"></script>
<?php endif; ?>

<!-- Ensure vendor modal helper is available on pages that use it -->
<script src="<?php echo $basePath; ?>js/vendor.js"></script>

<!-- Include shared modal here so it's available on all pages -->
<?php
// ensure modal exists once for all pages
$modalPath = __DIR__ . '/modal.php';
if (file_exists($modalPath)) include $modalPath;
?>

<script>
  if (typeof lucide !== 'undefined' && lucide.createIcons) {
    lucide.createIcons();
  }
</script>
</body>
</html>