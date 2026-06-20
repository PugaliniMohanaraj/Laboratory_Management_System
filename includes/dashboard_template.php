<?php
$show_stats = $show_stats ?? true;
$username = htmlspecialchars($_SESSION['username'] ?? 'Guest');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<h1 class="dash-title">Welcome, <?php echo $username; ?></h1>
<p class="dash-subtitle"><?php echo htmlspecialchars($dash_title); ?> — Reserve laboratory space and manage bookings</p>

<?php if ($show_stats): ?>
<div class="stats-row">
  <div class="stat-box">
    <div>
      <p class="stat-label">Total Labs</p>
      <p class="stat-value"><?php echo $labCount ?? 0; ?></p>
    </div>
    <i class="bi bi-hdd-network stat-icon"></i>
  </div>
  <div class="stat-box">
    <div>
      <p class="stat-label">Pending</p>
      <p class="stat-value"><?php echo $pendingCount ?? 0; ?></p>
    </div>
    <i class="bi bi-hourglass-split stat-icon"></i>
  </div>
  <div class="stat-box">
    <div>
      <p class="stat-label">Approved</p>
      <p class="stat-value"><?php echo $approvedCount ?? 0; ?></p>
    </div>
    <i class="bi bi-check2-circle stat-icon"></i>
  </div>
</div>
<?php endif; ?>

<p class="section-label">Quick Actions</p>
<div class="quick-grid">
  <?php foreach ($dash_actions as $action): ?>
  <a href="<?php echo $action['href']; ?>" class="quick-card">
    <span class="qc-icon"><i class="bi <?php echo $action['icon']; ?>"></i></span>
    <span class="qc-title"><?php echo htmlspecialchars($action['label']); ?></span>
    <i class="bi bi-chevron-right qc-arrow"></i>
  </a>
  <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/layout_end.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
