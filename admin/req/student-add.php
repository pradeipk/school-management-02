<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$name       = trim($_POST['name']    ?? '');
$roll_num   = intval($_POST['roll_num'] ?? 0);
$email      = trim($_POST['email']   ?? '');
$class_id   = intval($_POST['class_id']  ?? 0);
$password   = $_POST['password']         ?? '';
$confirm    = $_POST['confirm_password'] ?? '';
if (empty($name) || !$roll_num || !$class_id || empty($password)) {
    header("Location: ../student-add.php?error=Required+fields+missing"); exit;
}
if ($password !== $confirm) {
    header("Location: ../student-add.php?error=Passwords+do+not+match"); exit;
}
// Check roll number uniqueness in class
$chk = $conn->prepare("SELECT student_id FROM students WHERE roll_num=? AND class_id=? AND admin_id=?");
$chk->execute([$roll_num, $class_id, $admin_id]);
if ($chk->rowCount() > 0) {
    header("Location: ../student-add.php?error=Roll+number+already+exists+in+this+class"); exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO students (name,roll_num,email,password,class_id,admin_id) VALUES (?,?,?,?,?,?)");
$stmt->execute([$name, $roll_num, $email ?: null, $hash, $class_id, $admin_id]);
header("Location: ../student.php?success=Student+added+successfully"); exit;
