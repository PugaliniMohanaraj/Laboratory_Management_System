<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$role = strtolower($_SESSION['role']);
$allowed_roles = ['admin', 'lab_to'];

if (!in_array($role, $allowed_roles)) {
    include 'unauthorized.php';
    exit();
}

$showModal = false;
$modalClass = "";
$modalTitle = "";
$modalBody = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $status = 'Approved';
        $modalBody = "Equipment request $request_id has been <strong>approved</strong>.";
        $modalTitle = "Approved";
        $modalClass = "bg-success text-white";
    } elseif ($action === 'reject') {
        $status = 'Rejected';
        $modalBody = "Equipment request $request_id has been <strong>rejected</strong>.";
        $modalTitle = "Rejected";
        $modalClass = "bg-danger text-white";
    } else {
        $status = null;
        $modalBody = "Invalid action specified.";
        $modalTitle = "Error";
        $modalClass = "bg-danger text-white";
    }

    if ($status !== null) {
        $stmt = $conn->prepare("UPDATE lab_equipment SET status = ? WHERE equipment_id = ?");
        $stmt->bind_param("si", $status, $request_id);
        if (!$stmt->execute()) {
            $modalTitle = "Error";
            $modalClass = "bg-danger text-white";
            $modalBody = "Failed to update request #$request_id.<br>Error: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }

    $showModal = true;
}

$requests = $conn->query("SELECT le.*, s.name AS student_name, l.lab_name 
    FROM lab_equipment le 
    JOIN students s ON le.student_id = s.stu_id 
    JOIN labs l ON le.lab_id = l.lab_id 
    WHERE le.status = 'Pending' 
    ORDER BY le.usage_date ASC");

$page_title = 'Equipment Requests — Lab Booking System';
$active_page = 'equipment_requests';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-head">
  <h1 class="page-title">Equipment Requests</h1>
  <p class="page-subtitle">Review pending equipment usage requests</p>
</div>
<div class="panel panel--wide">

      <?php if ($requests && $requests->num_rows > 0): ?>
        <div class="data-table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Lab</th>
                <th>Equipment</th>
                <th>Date</th>
                <th>Condition</th>
                <th>Remarks</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $requests->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['equipment_id']) ?></td>
                  <td><?= htmlspecialchars($row['student_name']) ?></td>
                  <td><?= htmlspecialchars($row['lab_name']) ?></td>
                  <td><?= htmlspecialchars($row['equipment_name']) ?></td>
                  <td><?= htmlspecialchars($row['usage_date']) ?></td>
                  <td><?= htmlspecialchars($row['condition']) ?></td>
                  <td><?= htmlspecialchars($row['remarks']) ?></td>
                  <td>
                    <form method="post" class="d-inline">
                      <input type="hidden" name="request_id" value="<?= htmlspecialchars($row['equipment_id']) ?>">
                      <button type="submit" name="action" value="approve" class="btn-approve-sm">Approve</button>
                    </form>
                    <form method="post" class="d-inline">
                      <input type="hidden" name="request_id" value="<?= htmlspecialchars($row['equipment_id']) ?>">
                      <button type="submit" name="action" value="reject" class="btn-reject-sm">Reject</button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert-info-app">No pending equipment requests found.</div>
      <?php endif; ?>
</div>

<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header <?= $modalClass ?>">
        <h5 class="modal-title" id="statusModalLabel"><?= $modalTitle ?></h5>
        <button type="button" class="btn-close <?= strpos($modalClass, 'text-white') !== false ? 'btn-close-white' : '' ?>" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><?= $modalBody ?></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($showModal): ?>
<script>
  const statusModal = new bootstrap.Modal(document.getElementById('statusModal'));
  statusModal.show();
</script>
<?php endif; ?>
<?php include 'includes/layout_end.php'; ?>
</body>
</html>
