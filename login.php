<?php
session_start();
include 'db.php';

$error = "";
$registered = isset($_GET['registered']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare("SELECT user_id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_id'] = $user['user_id'];

            if ($user['role'] === 'Instructor' || $user['role'] === 'Lecturer') {
                header("Location: dashboard_instructor.php");
            } elseif ($user['role'] === 'Lab_TO') {
                header("Location: dashboard_labto.php");
            } elseif ($user['role'] === 'Admin') {
                header("Location: index.php");
            } elseif ($user['role'] === 'Student') {
                header("Location: student.php");
            } else {
                $error = "Unknown user role.";
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}

$page_title = 'Sign In — LabSync Engineering';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
  <div class="labsync-auth">
    <div class="auth-theme-toggle theme-options">
      <button type="button" class="theme-option active" data-theme-option="light" aria-pressed="true" title="Light mode"><i class="bi bi-sun"></i> Light</button>
      <button type="button" class="theme-option" data-theme-option="dark" aria-pressed="false" title="Dark mode"><i class="bi bi-moon"></i> Dark</button>
    </div>
    <header class="labsync-auth-header">
      <h1 class="brand-title">LabSync Engineering</h1>
      <p class="brand-sub">Faculty of Engineering Portal</p>
    </header>

    <div class="labsync-card">
      <h2>Researcher Login</h2>
      <p class="card-desc">Access your laboratory management dashboard.</p>

      <?php if ($registered): ?>
        <div class="alert-success-auth"><i class="bi bi-check-circle-fill"></i> Account created successfully!</div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post">
        <label class="labsync-label" for="username">Institutional Email / Username</label>
        <div class="labsync-input-wrap">
          <input type="text" name="username" id="username" class="labsync-input" placeholder="j.smith@engineering.edu" required autocomplete="username" />
          <i class="bi bi-at field-icon"></i>
        </div>

        <div class="password-row">
          <label class="labsync-label" for="password" style="margin:0">Secure Password</label>
          <a href="#" class="forgot-link" onclick="return false;">Forgot Access?</a>
        </div>
        <div class="labsync-input-wrap">
          <input type="password" name="password" id="password" class="labsync-input" placeholder="••••••••" required autocomplete="current-password" />
          <i class="bi bi-eye field-icon field-icon--click" onclick="togglePass()" id="eyeIcon"></i>
        </div>

        <label class="labsync-check">
          <input type="checkbox" name="remember" />
          Maintain session for 30 days
        </label>

        <button type="submit" class="btn-authenticate">
          Authenticate <i class="bi bi-arrow-right"></i>
        </button>
      </form>

      <div class="auth-divider">Or authenticate via</div>
      <div class="auth-alt-btns">
        <a href="signup.php" class="btn-auth-alt"><i class="bi bi-google"></i> Create Account</a>
        <a href="signup.php" class="btn-auth-alt"><i class="bi bi-person-badge"></i> Lab ID</a>
      </div>

      <p class="card-footer-link">New user? <a href="signup.php">Register here</a></p>
    </div>

    <footer class="labsync-page-footer">
      <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Use</a>
      </div>
      <span>&copy; <?php echo date('Y'); ?> LabSync Engineering. All rights reserved.</span>
    </footer>
  </div>

  <script>
    function togglePass() {
      const p = document.getElementById('password');
      const i = document.getElementById('eyeIcon');
      if (p.type === 'password') { p.type = 'text'; i.classList.replace('bi-eye', 'bi-eye-slash'); }
      else { p.type = 'password'; i.classList.replace('bi-eye-slash', 'bi-eye'); }
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
