<?php
session_start();
include 'db.php';

$page_title = 'Lab Usage Reports — Lab Booking System';
$active_page = 'reports';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-head">
  <h1 class="page-title">Lab Usage Reports</h1>
  <p class="page-subtitle">Overview of recorded lab activity</p>
</div>
<div class="panel panel--wide">
      <div class="data-table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Lab ID</th>
              <th>Student ID</th>
              <th>Date</th>
              <th>Activity</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT * FROM usage_logs");
            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['lab_id']}</td>
                        <td>{$row['student_id']}</td>
                        <td>{$row['date']}</td>
                        <td>" . htmlspecialchars($row['activity']) . "</td>
                      </tr>";
              }
            } else {
              echo "<tr class='empty-row'><td colspan='4'>No usage records found.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'includes/layout_end.php'; ?>
</body>
</html>
