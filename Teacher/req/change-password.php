<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Teacher') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";

$teacher_id      = $_SESSION['user_id'];
$current_password = $_POST['current_password'] ?? '';
$new_password    = $_POST['new_password']     ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (empty($current_password) || empty($new_password)) {
    header("Location: ../profile.php?pw_error=All+fields+are+required"); exit;
}
if ($new_password !== $confirm_password) {
    header("Location: ../profile.php?pw_error=Passwords+do+not+match"); exit;
}
if (strlen($new_password) < 6) {
    header("Location: ../profile.php?pw_error=Password+must+be+at+least+6+characters"); exit;
}

$stmt = $conn->prepare("SELECT password FROM teachers WHERE teacher_id=?");
$stmt->execute([$teacher_id]);
$row = $stmt->fetch();

if (!$row || !password_verify($current_password, $row['password'])) {
    header("Location: ../profile.php?pw_error=Current+password+is+incorrect"); exit;
}

$hash = password_hash($new_password, PASSWORD_DEFAULT);
$conn->prepare("UPDATE teachers SET password=? WHERE teacher_id=?")->execute([$hash, $teacher_id]);
header("Location: ../profile.php?pw_success=Password+updated+successfully");
exit;
