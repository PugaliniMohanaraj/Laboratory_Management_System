<?php
session_start();
include 'db.php';

$page_title = 'Lab Schedule — Lab Booking System';
$active_page = 'schedule';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-head">
  <h1 class="page-title">Lab Schedule</h1>
  <p class="page-subtitle">Approved bookings and upcoming sessions</p>
</div>
<div class="panel panel--wide">
      <div class="data-table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Lab ID</th>
              <th>Lab Name</th>
              <th>Booking Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "
              SELECT l.lab_id, l.lab_name, b.booking_date
              FROM labs l
              JOIN lab_bookings b ON l.lab_id = b.lab_id
              WHERE b.status = 'Approved'
              ORDER BY b.booking_date DESC
            ";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['lab_id']}</td>
                        <td>" . htmlspecialchars($row['lab_name']) . "</td>
                        <td>{$row['booking_date']}</td>
                        <td><span class='badge-approved'>Approved</span></td>
                      </tr>";
              }
            } else {
              echo "<tr class='empty-row'><td colspan='4'>No approved bookings found.</td></tr>";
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
