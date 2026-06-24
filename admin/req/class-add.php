<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id  = $_SESSION['user_id'];
$class_name = trim($_POST['class_name'] ?? '');
if (empty($class_name)) { header("Location: ../class-add.php?error=Class+name+required"); exit; }
$stmt = $conn->prepare("INSERT INTO classes (class_name, admin_id) VALUES (?,?)");
$stmt->execute([$class_name, $admin_id]);
header("Location: ../class.php?success=Class+added+successfully"); exit;
