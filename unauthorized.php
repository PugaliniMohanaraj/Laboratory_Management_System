<?php
$page_title = 'Access Denied — Lab Booking System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
  <div class="unauth-page">
    <div class="auth-theme-toggle theme-options">
      <button type="button" class="theme-option active" data-theme-option="light" aria-pressed="true" title="Light mode"><i class="bi bi-sun"></i></button>
      <button type="button" class="theme-option" data-theme-option="dark" aria-pressed="false" title="Dark mode"><i class="bi bi-moon"></i></button>
    </div>
    <div class="unauth-card">
      <div class="unauth-icon"><i class="bi bi-shield-x"></i></div>
      <h1>Access Denied</h1>
      <p>Sorry <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?>, you don't have permission to view this page.</p>
      <a href="index.php" class="btn-meridian" style="width:auto;display:inline-block;padding:0.65rem 1.5rem;">Back to Dashboard</a>
    </div>
  </div>
  <script src="js/app.js"></script>
</body>
</html>
