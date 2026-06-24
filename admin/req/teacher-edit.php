<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$teacher_id = intval($_POST['teacher_id'] ?? 0);
$name       = trim($_POST['name']   ?? '');
$email      = trim($_POST['email']  ?? '');
$class_id   = intval($_POST['class_id']   ?? 0) ?: null;
$subject_id = intval($_POST['subject_id'] ?? 0) ?: null;
$password   = $_POST['password'] ?? '';
if ($password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE teachers SET name=?,email=?,class_id=?,subject_id=?,password=? WHERE teacher_id=? AND admin_id=?");
    $stmt->execute([$name, $email, $class_id, $subject_id, $hash, $teacher_id, $admin_id]);
} else {
    $stmt = $conn->prepare("UPDATE teachers SET name=?,email=?,class_id=?,subject_id=? WHERE teacher_id=? AND admin_id=?");
    $stmt->execute([$name, $email, $class_id, $subject_id, $teacher_id, $admin_id]);
}
header("Location: ../teacher-view.php?id=$teacher_id&success=Updated"); exit;
