<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$subject_id = intval($_GET['id'] ?? 0);
$conn->prepare("DELETE FROM subjects WHERE subject_id=? AND admin_id=?")->execute([$subject_id, $admin_id]);
header("Location: ../subject.php?success=Subject+deleted"); exit;
