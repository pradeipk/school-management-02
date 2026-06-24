<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$student_id = intval($_POST['student_id'] ?? 0);
$name       = trim($_POST['name']    ?? '');
$roll_num   = intval($_POST['roll_num'] ?? 0);
$email      = trim($_POST['email']   ?? '');
$class_id   = intval($_POST['class_id']  ?? 0);
$password   = $_POST['password'] ?? '';
if ($password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE students SET name=?,roll_num=?,email=?,class_id=?,password=? WHERE student_id=? AND admin_id=?");
    $stmt->execute([$name, $roll_num, $email ?: null, $class_id, $hash, $student_id, $admin_id]);
} else {
    $stmt = $conn->prepare("UPDATE students SET name=?,roll_num=?,email=?,class_id=? WHERE student_id=? AND admin_id=?");
    $stmt->execute([$name, $roll_num, $email ?: null, $class_id, $student_id, $admin_id]);
}
header("Location: ../student-view.php?id=$student_id&success=Updated"); exit;
