<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id = $_SESSION['user_id'];
$class_id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM classes WHERE class_id=? AND admin_id=?");
$stmt->execute([$class_id, $admin_id]);
header("Location: ../class.php?success=Class+deleted"); exit;
