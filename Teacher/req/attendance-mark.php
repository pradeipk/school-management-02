<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Teacher') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";

$teacher_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];

$subject_id = intval($_POST['subject_id'] ?? 0);
$date       = $_POST['date'] ?? date('Y-m-d');
$statuses   = $_POST['status'] ?? [];

if (!$subject_id || empty($statuses)) {
    header("Location: ../attendance.php?error=Missing+data"); exit;
}

// Upsert attendance for each student
$stmt = $conn->prepare("INSERT INTO student_attendance (student_id, subject_id, date, status, admin_id)
    VALUES (?,?,?,?,?)
    ON DUPLICATE KEY UPDATE status=VALUES(status)");

foreach ($statuses as $student_id => $status) {
    $student_id = intval($student_id);
    if (!in_array($status, ['Present', 'Absent'])) continue;
    $stmt->execute([$student_id, $subject_id, $date, $status, $admin_id]);
}

header("Location: ../attendance.php?subject_id=$subject_id&date=" . urlencode($date) . "&success=Attendance+saved+successfully");
exit;
