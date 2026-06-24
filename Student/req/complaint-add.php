<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Student') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";

$student_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$complaint  = trim($_POST['complaint'] ?? '');
$date       = $_POST['date'] ?? date('Y-m-d');

if (empty($complaint)) {
    header("Location: ../complaint.php?error=Complaint+cannot+be+empty"); exit;
}
if (strlen($complaint) < 10) {
    header("Location: ../complaint.php?error=Complaint+must+be+at+least+10+characters"); exit;
}

$conn->prepare("INSERT INTO complaints (student_id, complaint, date, admin_id) VALUES (?,?,?,?)")
     ->execute([$student_id, $complaint, $date, $admin_id]);

header("Location: ../complaint.php?success=Your+complaint+has+been+submitted+successfully");
exit;
