<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$class_id   = intval($_POST['class_id'] ?? 0);
$class_name = trim($_POST['class_name'] ?? '');
if (empty($class_name)) { header("Location: ../class-edit.php?id=$class_id&error=Name+required"); exit; }
$stmt = $conn->prepare("UPDATE classes SET class_name=? WHERE class_id=? AND admin_id=?");
$stmt->execute([$class_name, $class_id, $admin_id]);
header("Location: ../class.php?success=Class+updated+successfully"); exit;
