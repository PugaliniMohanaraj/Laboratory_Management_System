<?php
session_start();
include 'db.php';

// Fetch labs
$labs = [];
$labQuery = "SELECT lab_id, lab_name FROM labs ORDER BY lab_name";
$labResult = $conn->query($labQuery);
while ($row = $labResult->fetch_assoc()) {
    $labs[] = $row;
}

// Fetch students
$students = [];
$studentQuery = "SELECT stu_id, name FROM students ORDER BY name";
$studentResult = $conn->query($studentQuery);
while ($row = $studentResult->fetch_assoc()) {
    $students[] = $row;
}

// Modal variables
$showModal = false;
$modalTitle = '';
$modalBody = '';
$modalClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $lab_id = $_POST['lab_id'] ?? '';
    $student_id = $_POST['student_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $activity = trim($_POST['activity'] ?? '');

    if (!is_numeric($lab_id) || !is_numeric($student_id) || empty($date) || empty($activity)) {
        $modalTitle = 'Validation Error';
        $modalBody = 'All fields must be valid and filled.';
        $modalClass = 'bg-danger text-white';
        $showModal = true;
    } else {
        $checkDateStmt = $conn->prepare("SELECT COUNT(*) AS count FROM lab_bookings WHERE lab_id = ? AND booking_date = ? AND status = 'Approved'");
        $checkDateStmt->bind_param("is", $lab_id, $date);
        $checkDateStmt->execute();
        $isValidDate = $checkDateStmt->get_result()->fetch_assoc()['count'] > 0;

        if (!$isValidDate) {
            $modalTitle = 'Invalid Booking Date';
            $modalBody = 'Selected date is not an approved booking for this lab.';
            $modalClass = 'bg-danger text-white';
        } else {
            $dupStmt = $conn->prepare("SELECT * FROM usage_logs WHERE lab_id = ? AND student_id = ? AND date = ?");
            $dupStmt->bind_param("iis", $lab_id, $student_id, $date);
            $dupStmt->execute();
            $dupResult = $dupStmt->get_result();

            if ($dupResult->num_rows > 0) {
                $modalTitle = 'Duplicate Entry';
                $modalBody = 'This usage log already exists for this student on the selected date.';
                $modalClass = 'bg-warning text-dark';
            } else {
                $insertStmt = $conn->prepare("INSERT INTO usage_logs (lab_id, student_id, date, activity) VALUES (?, ?, ?, ?)");
                $insertStmt->bind_param("iiss", $lab_id, $student_id, $date, $activity);

                if ($insertStmt->execute()) {
                    $modalTitle = 'Success';
                    $modalBody = 'Lab usage logged successfully.';
                    $modalClass = 'bg-success text-white';
                } else {
                    $modalTitle = 'Database Error';
                    $modalBody = 'Error: ' . htmlspecialchars($insertStmt->error);
                    $modalClass = 'bg-danger text-white';
                }
            }
        }

        $showModal = true;
    }
}
?>
<?php $page_title = 'Log Lab Usage — Lab Booking System'; $active_page = 'usage'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-head">
  <h1 class="page-title">Log Lab Usage</h1>
  <p class="page-subtitle">Record student activity for an approved session</p>
</div>
<div class="panel panel--narrow">
    <form method="post" novalidate>
      <div class="mb-3">
        <label for="lab_id">Lab</label>
        <select id="lab_id" name="lab_id" class="form-select" required>
          <option value="" disabled selected></option>
          <?php foreach ($labs as $lab): ?>
            <option value="<?= htmlspecialchars($lab['lab_id']) ?>"><?= htmlspecialchars($lab['lab_name']) ?> (ID: <?= $lab['lab_id'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="student_id">Student</label>
        <select id="student_id" name="student_id" class="form-select" required>
          <option value="" disabled selected></option>
          <?php foreach ($students as $student): ?>
            <option value="<?= htmlspecialchars($student['stu_id']) ?>"><?= htmlspecialchars($student['name']) ?> (ID: <?= $student['stu_id'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="date">Date</label>
        <select id="date" name="date" class="form-select" required>
          <option value="" disabled selected></option>
        </select>
      </div>

      <div class="mb-3">
        <label for="activity">Activity</label>
        <input type="text" id="activity" name="activity" class="form-control" required />
      </div>

      <button type="submit" name="submit" class="btn-meridian btn-meridian--copper">Log Usage</button>
    </form>
</div>


  <!-- Feedback Modal -->
  <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header <?= $modalClass ?>">
          <h5 class="modal-title" id="feedbackModalLabel"><?= $modalTitle ?></h5>
          <button type="button" class="btn-close <?= strpos($modalClass, 'text-white') !== false ? 'btn-close-white' : '' ?>" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-dark">
          <?= $modalBody ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <?php if ($showModal): ?>
  <script>
    const feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
    window.addEventListener('load', () => feedbackModal.show());
  </script>
  <?php endif; ?>

  <script>
    document.getElementById('lab_id').addEventListener('change', function () {
      const labId = this.value;
      const dateSelect = document.getElementById('date');
      dateSelect.innerHTML = '<option value="" disabled selected>Loading...</option>';

      fetch('get_approved_dates.php?lab_id=' + encodeURIComponent(labId))
        .then(res => res.json())
        .then(dates => {
          dateSelect.innerHTML = '<option value="" disabled selected>-- Select Date --</option>';
          dates.forEach(date => {
            const opt = document.createElement('option');
            opt.value = date;
            opt.textContent = date;
            dateSelect.appendChild(opt);
          });
        })
        .catch(() => {
          dateSelect.innerHTML = '<option value="" disabled>Error loading dates</option>';
        });
    });
  </script>
<?php include 'includes/layout_end.php'; ?>
</body>
</html>
