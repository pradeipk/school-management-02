<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$name       = trim($_POST['name']   ?? '');
$email      = trim($_POST['email']  ?? '');
$class_id   = intval($_POST['class_id']   ?? 0) ?: null;
$subject_id = intval($_POST['subject_id'] ?? 0) ?: null;
$password   = $_POST['password']         ?? '';
$confirm    = $_POST['confirm_password'] ?? '';
if (empty($name) || empty($email) || empty($password)) {
    header("Location: ../teacher-add.php?error=Required+fields+missing"); exit;
}
if ($password !== $confirm) {
    header("Location: ../teacher-add.php?error=Passwords+do+not+match"); exit;
}
$chk = $conn->prepare("SELECT teacher_id FROM teachers WHERE email=?");
$chk->execute([$email]);
if ($chk->rowCount() > 0) {
    header("Location: ../teacher-add.php?error=Email+already+exists"); exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO teachers (name,email,password,admin_id,class_id,subject_id) VALUES (?,?,?,?,?,?)");
$stmt->execute([$name, $email, $hash, $admin_id, $class_id, $subject_id]);
$teacher_id = $conn->lastInsertId();
// Link subject to teacher
if ($subject_id) {
    $conn->prepare("UPDATE subjects SET teacher_id=? WHERE subject_id=? AND admin_id=?")->execute([$teacher_id, $subject_id, $admin_id]);
}
header("Location: ../teacher.php?success=Teacher+added+successfully"); exit;
