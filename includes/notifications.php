<?php
/**
 * Build role-based notification items for the topbar panel.
 * Expects $conn and $_SESSION to be available.
 */
$notifications = [];
$notif_count = 0;

if (!isset($conn) || !($conn instanceof mysqli)) {
    return;
}

$role = $_SESSION['role'] ?? '';
$user_id = (int) ($_SESSION['user_id'] ?? 0);

try {
    if (in_array($role, ['Admin', 'Lab_TO'], true)) {
        $pending = $conn->query("SELECT COUNT(*) AS c FROM lab_bookings WHERE status = 'Pending'");
        if ($pending && ($row = $pending->fetch_assoc()) && (int) $row['c'] > 0) {
            $count = (int) $row['c'];
            $notifications[] = [
                'icon' => 'bi-calendar-check',
                'title' => $count . ' booking' . ($count > 1 ? 's' : '') . ' awaiting approval',
                'meta' => 'Pending review',
                'href' => 'approve_booking.php',
                'alert' => true,
            ];
        }
    }

    if ($role === 'Student' && $user_id > 0) {
        $stuStmt = $conn->prepare('SELECT stu_id FROM students WHERE user_id = ? LIMIT 1');
        $stuStmt->bind_param('i', $user_id);
        $stuStmt->execute();
        $stuResult = $stuStmt->get_result();
        if ($stuResult->num_rows === 1) {
            $stu_id = (int) $stuResult->fetch_assoc()['stu_id'];
            $eqStmt = $conn->prepare("SELECT COUNT(*) AS c FROM lab_equipment WHERE student_id = ? AND status = 'Pending'");
            if ($eqStmt) {
                $eqStmt->bind_param('i', $stu_id);
                $eqStmt->execute();
                $eqRow = $eqStmt->get_result()->fetch_assoc();
                if ($eqRow && (int) $eqRow['c'] > 0) {
                    $count = (int) $eqRow['c'];
                    $notifications[] = [
                        'icon' => 'bi-tools',
                        'title' => $count . ' equipment request' . ($count > 1 ? 's' : '') . ' pending',
                        'meta' => 'Awaiting Lab TO approval',
                        'href' => 'log_equipment.php',
                        'alert' => true,
                    ];
                }
            }
        }
    }

    if (empty($notifications)) {
        $notifications[] = [
            'icon' => 'bi-check-circle',
            'title' => 'You are all caught up',
            'meta' => 'No new alerts',
            'href' => '',
        ];
    }
} catch (Throwable $e) {
    $notifications = [[
        'icon' => 'bi-info-circle',
        'title' => 'Notifications unavailable',
        'meta' => 'Please refresh the page',
        'href' => '',
    ]];
}

$notif_count = count(array_filter($notifications, fn($n) => !empty($n['alert'])));
