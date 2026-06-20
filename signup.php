<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $role = $_POST['role'] ?? '';
    $semester = trim($_POST['semester'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $allowed_roles = ['Student', 'Instructor', 'Lecturer', 'Lab_TO'];
    $needs_department = in_array($role, ['Student', 'Instructor', 'Lecturer'], true);

    if ($name === '' || $username === '' || $email === '' || $password === '') {
        $error = "Please fill in all required fields.";
    } elseif (!in_array($role, $allowed_roles, true)) {
        $error = "Please select a valid account type.";
    } elseif ($needs_department && $department === '') {
        $error = "Department is required for this account type.";
    } elseif ($role === 'Student' && $semester === '') {
        $error = "Semester is required for student accounts.";
    } elseif (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (strlen($password) < 5) {
        $error = "Password must be at least 5 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = "Username already exists. Please choose another.";
        } else {
            $conn->begin_transaction();
            try {
                $userStmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $userStmt->bind_param("sss", $username, $password, $role);
                $userStmt->execute();
                $user_id = $conn->insert_id;

                switch ($role) {
                    case 'Student':
                        $profileStmt = $conn->prepare("INSERT INTO students (user_id, name, email, semester, Department, Password) VALUES (?, ?, ?, ?, ?, ?)");
                        $profileStmt->bind_param("isssss", $user_id, $name, $email, $semester, $department, $password);
                        break;
                    case 'Instructor':
                        $profileStmt = $conn->prepare("INSERT INTO instructors (user_id, ins_name, ins_email, Department, Password) VALUES (?, ?, ?, ?, ?)");
                        $profileStmt->bind_param("issss", $user_id, $name, $email, $department, $password);
                        break;
                    case 'Lecturer':
                        $profileStmt = $conn->prepare("INSERT INTO lecturers (user_id, name, email, department) VALUES (?, ?, ?, ?)");
                        $profileStmt->bind_param("isss", $user_id, $name, $email, $department);
                        break;
                    case 'Lab_TO':
                        $profileStmt = $conn->prepare("INSERT INTO lab_to (user_id, name, email) VALUES (?, ?, ?)");
                        $profileStmt->bind_param("iss", $user_id, $name, $email);
                        break;
                }
                $profileStmt->execute();

                $conn->commit();
                header("Location: login.php?registered=1");
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

$page_title = 'Create Account — LabSync Engineering';
$selected_role = $_POST['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
  <div class="labsync-auth labsync-auth--signup">
    <div class="auth-theme-toggle theme-options">
      <button type="button" class="theme-option active" data-theme-option="light" aria-pressed="true" title="Light mode"><i class="bi bi-sun"></i> Light</button>
      <button type="button" class="theme-option" data-theme-option="dark" aria-pressed="false" title="Dark mode"><i class="bi bi-moon"></i> Dark</button>
    </div>
    <header class="labsync-auth-header">
      <h1 class="brand-title">LabSync Engineering</h1>
      <p class="brand-sub">Faculty of Engineering Portal</p>
    </header>

    <div class="labsync-card labsync-card--wide">
      <h2>Create Researcher Account</h2>
      <p class="card-desc">Register as Student, Instructor, Lecturer, or Lab Technical Officer.</p>

      <?php if ($error): ?>
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post" id="signupForm">
        <div class="signup-grid">
          <div class="full-width">
            <label class="labsync-label" for="name">Full Name</label>
            <div class="labsync-input-wrap">
              <input type="text" name="name" id="name" class="labsync-input" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required />
            </div>
          </div>
          <div>
            <label class="labsync-label" for="username">Username</label>
            <div class="labsync-input-wrap">
              <input type="text" name="username" id="username" class="labsync-input" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required minlength="3" />
            </div>
          </div>
          <div>
            <label class="labsync-label" for="email">Institutional Email</label>
            <div class="labsync-input-wrap">
              <input type="email" name="email" id="email" class="labsync-input" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required />
              <i class="bi bi-at field-icon"></i>
            </div>
          </div>
          <div class="full-width">
            <label class="labsync-label" for="role">Account Type</label>
            <div class="labsync-input-wrap">
              <select name="role" id="role" class="labsync-input labsync-input--select" required>
                <option value="">Select account type</option>
                <option value="Student" <?php echo $selected_role === 'Student' ? 'selected' : ''; ?>>Student</option>
                <option value="Instructor" <?php echo $selected_role === 'Instructor' ? 'selected' : ''; ?>>Instructor</option>
                <option value="Lecturer" <?php echo $selected_role === 'Lecturer' ? 'selected' : ''; ?>>Lecturer</option>
                <option value="Lab_TO" <?php echo $selected_role === 'Lab_TO' ? 'selected' : ''; ?>>Lab Technical Officer</option>
              </select>
            </div>
          </div>
          <div id="departmentGroup">
            <label class="labsync-label" for="department">Department</label>
            <div class="labsync-input-wrap">
              <input type="text" name="department" id="department" class="labsync-input" value="<?php echo htmlspecialchars($_POST['department'] ?? ''); ?>" />
            </div>
          </div>
          <div id="semesterGroup">
            <label class="labsync-label" for="semester">Semester</label>
            <div class="labsync-input-wrap">
              <select name="semester" id="semester" class="labsync-input labsync-input--select">
                <option value="">Select semester</option>
                <?php for ($i = 1; $i <= 8; $i++): ?>
                  <option value="<?php echo $i; ?>" <?php echo ($_POST['semester'] ?? '') == $i ? 'selected' : ''; ?>>Semester <?php echo $i; ?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>
          <div>
            <label class="labsync-label" for="password">Secure Password</label>
            <div class="labsync-input-wrap">
              <input type="password" name="password" id="password" class="labsync-input" required minlength="5" autocomplete="new-password" />
            </div>
          </div>
          <div>
            <label class="labsync-label" for="confirm_password">Confirm Password</label>
            <div class="labsync-input-wrap">
              <input type="password" name="confirm_password" id="confirm_password" class="labsync-input" required minlength="5" autocomplete="new-password" />
            </div>
          </div>
        </div>
        <button type="submit" class="btn-authenticate">Create Account <i class="bi bi-arrow-right"></i></button>
      </form>
      <p class="card-footer-link">Already registered? <a href="login.php">Sign in</a></p>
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
    const roleSelect = document.getElementById('role');
    const semesterGroup = document.getElementById('semesterGroup');
    const semesterSelect = document.getElementById('semester');
    const departmentGroup = document.getElementById('departmentGroup');
    const departmentInput = document.getElementById('department');

    function updateRoleFields() {
      const role = roleSelect.value;
      const isStudent = role === 'Student';
      const needsDepartment = ['Student', 'Instructor', 'Lecturer'].includes(role);

      semesterGroup.style.display = isStudent ? '' : 'none';
      semesterSelect.required = isStudent;
      if (!isStudent) semesterSelect.value = '';

      departmentGroup.style.display = needsDepartment ? '' : 'none';
      departmentInput.required = needsDepartment;
      if (!needsDepartment) departmentInput.value = '';
    }

    roleSelect.addEventListener('change', updateRoleFields);
    updateRoleFields();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
