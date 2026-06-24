<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$subject_id = intval($_POST['subject_id'] ?? 0);
$sub_name   = trim($_POST['sub_name'] ?? '');
$sub_code   = trim($_POST['sub_code'] ?? '');
$sessions   = intval($_POST['sessions'] ?? 1);
$class_id   = intval($_POST['class_id'] ?? 0);
$teacher_id = intval($_POST['teacher_id'] ?? 0) ?: null;
$stmt = $conn->prepare("UPDATE subjects SET sub_name=?,sub_code=?,sessions=?,class_id=?,teacher_id=? WHERE subject_id=? AND admin_id=?");
$stmt->execute([$sub_name, $sub_code, $sessions, $class_id, $teacher_id, $subject_id, $admin_id]);
header("Location: ../subject.php?success=Subject+updated+successfully"); exit;
