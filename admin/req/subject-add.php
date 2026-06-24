<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id  = $_SESSION['user_id'];
$sub_name  = trim($_POST['sub_name']  ?? '');
$sub_code  = trim($_POST['sub_code']  ?? '');
$sessions  = intval($_POST['sessions'] ?? 1);
$class_id  = intval($_POST['class_id'] ?? 0);
$teacher_id = intval($_POST['teacher_id'] ?? 0) ?: null;
if (empty($sub_name) || empty($sub_code) || !$class_id) {
    header("Location: ../subject-add.php?error=Required+fields+missing"); exit;
}
$stmt = $conn->prepare("INSERT INTO subjects (sub_name,sub_code,sessions,class_id,admin_id,teacher_id) VALUES (?,?,?,?,?,?)");
$stmt->execute([$sub_name, $sub_code, $sessions, $class_id, $admin_id, $teacher_id]);
// Update teacher's subject_id if teacher selected
if ($teacher_id) {
    $conn->prepare("UPDATE teachers SET subject_id=? WHERE teacher_id=? AND admin_id=?")->execute([$conn->lastInsertId(), $teacher_id, $admin_id]);
}
header("Location: ../subject.php?success=Subject+added+successfully"); exit;
