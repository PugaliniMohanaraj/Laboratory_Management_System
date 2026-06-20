<?php
session_start();
include 'db.php';

$labCount = $conn->query("SELECT COUNT(*) as count FROM labs")->fetch_assoc()['count'];
$pendingCount = $conn->query("SELECT COUNT(*) as count FROM lab_bookings WHERE status = 'Pending'")->fetch_assoc()['count'];
$approvedCount = $conn->query("SELECT COUNT(*) as count FROM lab_bookings WHERE status = 'Approved'")->fetch_assoc()['count'];

$page_title = 'Instructor Dashboard — LabSync Engineering';
$active_page = 'dashboard';
$dash_title = 'Instructor';
$dash_actions = [
  ['href' => 'register_lab.php', 'icon' => 'bi-plus-square', 'label' => 'Register Lab'],
  ['href' => 'book_lab.php', 'icon' => 'bi-calendar2-week', 'label' => 'Book Lab'],
  ['href' => 'view_report.php', 'icon' => 'bi-activity', 'label' => 'View Reports'],
  ['href' => 'lab_usage_report.php', 'icon' => 'bi-calendar3', 'label' => 'Lab Schedule'],
];
include 'includes/dashboard_template.php';
