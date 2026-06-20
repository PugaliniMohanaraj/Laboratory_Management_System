<?php
session_start();
include 'db.php';

$page_title = 'Student Dashboard — LabSync Engineering';
$active_page = 'dashboard';
$show_stats = false;
$dash_title = 'Student';
$dash_actions = [
  ['href' => 'usage_log.php', 'icon' => 'bi-journal-richtext', 'label' => 'Log Lab Usage'],
  ['href' => 'log_equipment.php', 'icon' => 'bi-wrench-adjustable', 'label' => 'Log Equipment'],
  ['href' => 'view_report.php', 'icon' => 'bi-activity', 'label' => 'View Reports'],
  ['href' => 'lab_usage_report.php', 'icon' => 'bi-calendar3', 'label' => 'Lab Schedule'],
];
include 'includes/dashboard_template.php';
