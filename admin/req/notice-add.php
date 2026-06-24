<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id = $_SESSION['user_id'];
$title    = trim($_POST['title']   ?? '');
$details  = trim($_POST['details'] ?? '');
$date     = $_POST['date'] ?? date('Y-m-d');
if (empty($title) || empty($details)) { header("Location: ../notice-add.php?error=All+fields+required"); exit; }
$conn->prepare("INSERT INTO notices (title,details,date,admin_id) VALUES (?,?,?,?)")->execute([$title, $details, $date, $admin_id]);
header("Location: ../notice.php?success=Notice+posted+successfully"); exit;
