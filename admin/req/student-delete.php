<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$student_id = intval($_GET['id'] ?? 0);
$conn->prepare("DELETE FROM students WHERE student_id=? AND admin_id=?")->execute([$student_id, $admin_id]);
header("Location: ../student.php?success=Student+deleted"); exit;
