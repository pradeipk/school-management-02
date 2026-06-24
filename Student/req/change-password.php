<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Student') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";

$student_id      = $_SESSION['user_id'];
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

$stmt = $conn->prepare("SELECT password FROM students WHERE student_id=?");
$stmt->execute([$student_id]);
$row = $stmt->fetch();

if (!$row || !password_verify($current_password, $row['password'])) {
    header("Location: ../profile.php?pw_error=Current+password+is+incorrect"); exit;
}

$hash = password_hash($new_password, PASSWORD_DEFAULT);
$conn->prepare("UPDATE students SET password=? WHERE student_id=?")->execute([$hash, $student_id]);
header("Location: ../profile.php?pw_success=Password+updated+successfully");
exit;
