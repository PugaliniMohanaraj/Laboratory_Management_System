<?php
session_start();
include 'db.php';

// Access Control: Only Admin or Instructors allowed
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Student')) {
    include 'unauthorized.php';
    exit();
}
// Fetch labs
$labs = [];
$labQuery = $conn->query("SELECT lab_id, lab_name FROM labs WHERE availability = 'Available'");
while ($lab = $labQuery->fetch_assoc()) {
    $labs[] = $lab;
}

// Fetch students
$students = [];
$studentQuery = $conn->query("SELECT stu_id, name FROM students ORDER BY name");
while ($student = $studentQuery->fetch_assoc()) {
    $students[] = $student;
}

$showSuccessModal = false;
$error = "";

if (isset($_POST['submit'])) {
    $equipment_name = trim($_POST['equipment_name']);
    $lab_id = $_POST['lab_id'];
    $student_id = $_POST['student_id'];
    $usage_date = $_POST['usage_date'];
    $condition = trim($_POST['condition']);
    $remarks = trim($_POST['remarks']);
    $status = "Pending";

    if (!$equipment_name || !$lab_id || !$student_id || !$usage_date) {
        $error = "All required fields must be filled.";
    } else {
        $stmt = $conn->prepare("INSERT INTO lab_equipment (equipment_name, lab_id, student_id, usage_date, `condition`, remarks, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siissss", $equipment_name, $lab_id, $student_id, $usage_date, $condition, $remarks, $status);

        if ($stmt->execute()) {
            $showSuccessModal = true;
        } else {
            $error = "Error: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}
?>

<?php $page_title = 'Equipment Usage — Lab Booking System'; $active_page = 'equipment'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-head">
  <h1 class="page-title">Equipment Request</h1>
  <p class="page-subtitle">Submit a request to use lab equipment</p>
</div>
<div class="panel panel--narrow">
      <?php if (!empty($error)) echo "<div class='message-error'>$error</div>"; ?>

  <form method="post" onsubmit="return confirm('Are you sure you want to send this request?');" novalidate>
    <div class="mb-3">
      <label for="equipment_name">Equipment Name *</label>
      <input type="text" id="equipment_name" name="equipment_name" class="form-select" required minlength="2">
    </div>
    <div class="mb-3">
      <label for="lab_id">Select Lab *</label>
      <select id="lab_id" name="lab_id" class="form-select" required>
        <option value="">Select a Lab</option>
        <?php foreach ($labs as $lab): ?>
          <option value="<?= htmlspecialchars($lab['lab_id']) ?>">
            <?= htmlspecialchars($lab['lab_name']) ?> (ID: <?= $lab['lab_id'] ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="student_id">Select Student *</label>
      <select id="student_id" name="student_id" class="form-select" required>
        <option value="">Select a Student</option>
        <?php foreach ($students as $student): ?>
          <option value="<?= htmlspecialchars($student['stu_id']) ?>">
            <?= htmlspecialchars($student['name']) ?> (ID: <?= $student['stu_id'] ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="usage_date">Usage Date *</label>
      <input type="date" id="usage_date" name="usage_date" class="form-select" required>
    </div>
    <div class="mb-3">
      <label for="condition">Condition</label>
      <input type="text" id="condition" name="condition" class="form-select">
    </div>
    <div class="mb-3">
      <label for="remarks">Remarks</label>
      <textarea id="remarks" name="remarks" class="form-select" rows="3"></textarea>
    </div>
    <button type="submit" name="submit" class="btn-meridian btn-meridian--copper">Send Request</button>
  </form>
</div>

<!-- ✅ Success Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-success border-success">
      <div class="modal-header">
        <h5 class="modal-title" id="feedbackModalLabel"><i class="bi bi-check-circle-fill"></i> Request Sent</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Equipment usage request submitted successfully.<br>
        Please wait for Lab TO approval.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Show success modal -->
<?php if ($showSuccessModal): ?>
<script>
  const feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
  feedbackModal.show();
</script>
<?php endif; ?>

<?php include 'includes/layout_end.php'; ?>
</body>
</html>
