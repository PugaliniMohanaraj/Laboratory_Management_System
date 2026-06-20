<?php
session_start();
include 'db.php';

$labCount = $conn->query("SELECT COUNT(*) as count FROM labs")->fetch_assoc()['count'];
$pendingCount = $conn->query("SELECT COUNT(*) as count FROM lab_bookings WHERE status = 'Pending'")->fetch_assoc()['count'];
$approvedCount = $conn->query("SELECT COUNT(*) as count FROM lab_bookings WHERE status = 'Approved'")->fetch_assoc()['count'];

$page_title = 'Lab TO Dashboard — LabSync Engineering';
$active_page = 'dashboard';
$dash_title = 'Lab Technical Officer';
$dash_actions = [
  ['href' => 'approve_booking.php', 'icon' => 'bi-patch-check', 'label' => 'Approve Booking'],
  ['href' => 'process_equipment_request_stu.php', 'icon' => 'bi-inboxes', 'label' => 'Equipment Requests'],
  ['href' => 'view_report.php', 'icon' => 'bi-activity', 'label' => 'View Reports'],
  ['href' => 'lab_usage_report.php', 'icon' => 'bi-calendar3', 'label' => 'Lab Schedule'],
];
include 'includes/dashboard_template.php';
