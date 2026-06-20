<?php
$role = $_SESSION['role'] ?? '';
$home = match ($role) {
    'Instructor', 'Lecturer' => 'dashboard_instructor.php',
    'Lab_TO' => 'dashboard_labto.php',
    'Student' => 'student.php',
    default => 'index.php',
};
$active = $active_page ?? '';
$username = htmlspecialchars($_SESSION['username'] ?? 'User');
$initial = strtoupper(substr($username, 0, 1));
$book_link = in_array($role, ['Admin', 'Instructor', 'Lecturer']) ? 'book_lab.php' : $home;

if (isset($conn)) {
    include __DIR__ . '/notifications.php';
} else {
    $notifications = [];
    $notif_count = 0;
}
?>
<div class="app-layout">
  <aside class="app-sidebar" id="appSidebar">
    <p class="sidebar-faculty">Faculty of Engineering</p>
    <p class="sidebar-portal-label">Lab Management Portal</p>
    <div class="sidebar-brand">
      <div class="brand-icon"><i class="bi bi-bezier"></i></div>
      <span class="brand-text">LabSync<br>Engineering</span>
    </div>

    <nav class="sidebar-nav">
      <a href="<?php echo $home; ?>" class="sidebar-link <?php echo $active === 'dashboard' ? 'active' : ''; ?>">
        <i class="bi bi-grid"></i> Dashboard
      </a>
      <a href="lab_usage_report.php" class="sidebar-link <?php echo $active === 'schedule' ? 'active' : ''; ?>">
        <i class="bi bi-calendar3"></i> Lab Schedule
      </a>
      <a href="log_equipment.php" class="sidebar-link <?php echo $active === 'equipment' ? 'active' : ''; ?>">
        <i class="bi bi-cpu"></i> Equipment
      </a>
      <a href="book_lab.php" class="sidebar-link <?php echo $active === 'book' ? 'active' : ''; ?>">
        <i class="bi bi-bookmark-check"></i> My Bookings
      </a>

      <?php if (in_array($role, ['Admin', 'Instructor', 'Lecturer'])): ?>
      <a href="register_lab.php" class="sidebar-link <?php echo $active === 'register' ? 'active' : ''; ?>">
        <i class="bi bi-plus-lg"></i> Register Lab
      </a>
      <?php endif; ?>
      <?php if (in_array($role, ['Admin', 'Lab_TO'])): ?>
      <a href="approve_booking.php" class="sidebar-link <?php echo $active === 'approve' ? 'active' : ''; ?>">
        <i class="bi bi-patch-check"></i> Approvals
      </a>
      <?php endif; ?>
      <a href="view_report.php" class="sidebar-link <?php echo $active === 'reports' ? 'active' : ''; ?>">
        <i class="bi bi-bar-chart"></i> Reports
      </a>
    </nav>

    <div class="sidebar-bottom">
      <a href="<?php echo $book_link; ?>" class="btn-new-booking"><i class="bi bi-plus-lg"></i> New Booking</a>

      <div class="sidebar-theme">
        <span class="sidebar-theme-label">Theme</span>
        <div class="theme-options theme-options--compact">
          <button type="button" class="theme-option active" data-theme-option="light" aria-pressed="true" title="Light mode">
            <i class="bi bi-sun"></i>
          </button>
          <button type="button" class="theme-option" data-theme-option="dark" aria-pressed="false" title="Dark mode">
            <i class="bi bi-moon"></i>
          </button>
        </div>
      </div>

      <a href="mailto:2022e098@eng.jfn.ac.lk" class="sidebar-link sidebar-link--muted"><i class="bi bi-headset"></i> Support</a>
      <a href="logout.php" class="sidebar-link sidebar-link--logout"><i class="bi bi-box-arrow-left"></i> Log Out</a>
    </div>
  </aside>

  <button class="sidebar-toggle" type="button" onclick="document.getElementById('appSidebar').classList.toggle('open')">
    <i class="bi bi-list"></i>
  </button>

  <div class="app-body">
    <header class="app-topbar">
      <span class="topbar-logo">LabSync Engineering</span>
      <div class="topbar-search">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search labs or equipment..." />
      </div>
      <div class="topbar-actions">
        <button class="topbar-icon-btn" type="button" data-theme-toggle aria-label="Switch to dark mode" title="Dark mode">
          <i class="bi bi-moon-fill"></i>
        </button>

        <div class="topbar-dropdown" id="notifDropdown">
          <button class="topbar-icon-btn" type="button" id="notifBtn" aria-label="Notifications" aria-expanded="false" aria-haspopup="true">
            <i class="bi bi-bell"></i>
            <?php if ($notif_count > 0): ?>
              <span class="topbar-badge"><?php echo min($notif_count, 9); ?><?php echo $notif_count > 9 ? '+' : ''; ?></span>
            <?php endif; ?>
          </button>
          <div class="topbar-panel notif-panel" role="menu">
            <div class="panel-head">
              <strong>Notifications</strong>
              <span><?php echo $notif_count; ?> new</span>
            </div>
            <ul class="panel-list">
              <?php foreach ($notifications as $item): ?>
                <li>
                  <?php if (!empty($item['href'])): ?>
                    <a href="<?php echo htmlspecialchars($item['href']); ?>" class="panel-item">
                      <i class="bi <?php echo htmlspecialchars($item['icon']); ?>"></i>
                      <span>
                        <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                        <small><?php echo htmlspecialchars($item['meta']); ?></small>
                      </span>
                    </a>
                  <?php else: ?>
                    <div class="panel-item panel-item--static">
                      <i class="bi <?php echo htmlspecialchars($item['icon']); ?>"></i>
                      <span>
                        <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                        <small><?php echo htmlspecialchars($item['meta']); ?></small>
                      </span>
                    </div>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <div class="topbar-dropdown" id="helpDropdown">
          <button class="topbar-icon-btn" type="button" id="helpBtn" aria-label="Help and settings" aria-expanded="false" aria-haspopup="true">
            <i class="bi bi-question-circle"></i>
          </button>
          <div class="topbar-panel help-panel" role="menu">
            <div class="panel-head">
              <strong>Help &amp; Settings</strong>
            </div>
            <ul class="panel-list">
              <li>
                <a href="mailto:2022e098@eng.jfn.ac.lk" class="panel-item">
                  <i class="bi bi-headset"></i>
                  <span>
                    <strong>Contact Support</strong>
                    <small>Faculty IT help desk</small>
                  </span>
                </a>
              </li>
              <li>
                <a href="<?php echo $book_link; ?>" class="panel-item">
                  <i class="bi bi-calendar2-plus"></i>
                  <span>
                    <strong>How to book a lab</strong>
                    <small>Select facility, slot, and confirm</small>
                  </span>
                </a>
              </li>
              <li>
                <a href="view_report.php" class="panel-item">
                  <i class="bi bi-bar-chart"></i>
                  <span>
                    <strong>View usage reports</strong>
                    <small>Lab schedules and analytics</small>
                  </span>
                </a>
              </li>
            </ul>
            <div class="theme-switcher">
              <p class="theme-label">Appearance <span id="themeStatusLabel">Light mode</span></p>
              <div class="theme-options">
                <button type="button" class="theme-option active" data-theme-option="light" aria-pressed="true">
                  <i class="bi bi-sun"></i> Light
                </button>
                <button type="button" class="theme-option" data-theme-option="dark" aria-pressed="false">
                  <i class="bi bi-moon"></i> Dark
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="topbar-avatar" title="<?php echo $username; ?>"><?php echo $initial; ?></div>
      </div>
    </header>
    <main class="app-main">
