<?php
// Shared head. Pages should set:
// $page = 'landing' | 'dashboard' | 'auth'   (optional, default 'landing')
// $basePath = '' or '../' depending on location (optional, default '')
if (!isset($page)) $page = 'landing';
if (!isset($basePath)) $basePath = '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Microfinance'; ?></title>
  <link rel="icon" type="image/png" href="<?php echo $basePath; ?>img/logo.png">

  <?php if ($page === 'landing'): ?>
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/landing.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/style.css">
  <?php elseif ($page === 'dashboard'): ?>
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/dashboard.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/style.css">
  <?php else: /* auth or other */ ?>
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/style.css">
  <?php endif; ?>

  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<?php
// body opening tag complete; pages will render their layout and include footer.php to close.
?>