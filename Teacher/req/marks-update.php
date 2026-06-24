<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Teacher') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";

$teacher_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];

$subject_id = intval($_POST['subject_id'] ?? 0);
$marks_data = $_POST['marks'] ?? [];

if (!$subject_id || empty($marks_data)) {
    header("Location: ../marks.php?error=Missing+data"); exit;
}

$stmt = $conn->prepare("INSERT INTO exam_results (student_id, subject_id, marks_obtained, admin_id)
    VALUES (?,?,?,?)
    ON DUPLICATE KEY UPDATE marks_obtained=VALUES(marks_obtained)");

foreach ($marks_data as $student_id => $marks) {
    $student_id = intval($student_id);
    $marks      = floatval($marks);
    if ($marks < 0 || $marks > 100) continue;
    $stmt->execute([$student_id, $subject_id, $marks, $admin_id]);
}

header("Location: ../marks.php?subject_id=$subject_id&success=Marks+saved+successfully");
exit;
