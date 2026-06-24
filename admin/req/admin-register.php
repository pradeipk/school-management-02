<?php
// ── Admin Registration ──────────────────────────────────────
session_start();
include "../../DB_connection.php";

$name        = trim($_POST['name'] ?? '');
$email       = trim($_POST['email'] ?? '');
$password    = $_POST['password'] ?? '';
$confirm_pwd = $_POST['confirm_password'] ?? '';
$school_name = trim($_POST['school_name'] ?? '');

if (empty($name) || empty($email) || empty($password) || empty($school_name)) {
    header("Location: ../register.php?error=All+fields+are+required"); exit;
}
if ($password !== $confirm_pwd) {
    header("Location: ../register.php?error=Passwords+do+not+match"); exit;
}
// Check duplicate
$stmt = $conn->prepare("SELECT admin_id FROM admin WHERE email=? OR school_name=?");
$stmt->execute([$email, $school_name]);
if ($stmt->rowCount() > 0) {
    header("Location: ../register.php?error=Email+or+school+name+already+exists"); exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admin (name,email,password,school_name) VALUES (?,?,?,?)");
$stmt->execute([$name, $email, $hash, $school_name]);

$_SESSION['user_id']     = $conn->lastInsertId();
$_SESSION['user_name']   = $name;
$_SESSION['school_name'] = $school_name;
$_SESSION['role']        = 'Admin';
header("Location: ../index.php?success=Welcome+to+School+Management+System!");
exit;
