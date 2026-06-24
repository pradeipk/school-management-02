<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$teacher_id = intval($_GET['id'] ?? 0);
$conn->prepare("DELETE FROM teachers WHERE teacher_id=? AND admin_id=?")->execute([$teacher_id, $admin_id]);
header("Location: ../teacher.php?success=Teacher+deleted"); exit;
