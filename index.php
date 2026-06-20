<?php
session_start();
include 'db.php';

$labCount = $conn->query("SELECT COUNT(*) as count FROM labs")->fetch_assoc()['count'];
$pendingCount = $conn->query("SELECT COUNT(*) as count FROM lab_bookings WHERE status = 'Pending'")->fetch_assoc()['count'];
$approvedCount = $conn->query("SELECT COUNT(*) as count FROM lab_bookings WHERE status = 'Approved'")->fetch_assoc()['count'];

$page_title = 'Dashboard — LabSync Engineering';
$active_page = 'dashboard';
$dash_title = 'Administrator';
$dash_actions = [
  ['href' => 'register_lab.php', 'icon' => 'bi-plus-square', 'label' => 'Register Lab'],
  ['href' => 'book_lab.php', 'icon' => 'bi-calendar2-week', 'label' => 'Book Lab'],
  ['href' => 'approve_booking.php', 'icon' => 'bi-patch-check', 'label' => 'Approve Booking'],
  ['href' => 'usage_log.php', 'icon' => 'bi-journal-richtext', 'label' => 'Log Lab Usage'],
  ['href' => 'log_equipment.php', 'icon' => 'bi-wrench-adjustable', 'label' => 'Equipment Usage'],
  ['href' => 'process_equipment_request_stu.php', 'icon' => 'bi-inboxes', 'label' => 'Equipment Requests'],
  ['href' => 'view_report.php', 'icon' => 'bi-activity', 'label' => 'View Reports'],
  ['href' => 'lab_usage_report.php', 'icon' => 'bi-calendar3', 'label' => 'Lab Schedule'],
];
include 'includes/dashboard_template.php';
