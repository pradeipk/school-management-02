<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id  = $_SESSION['user_id'];
$notice_id = intval($_POST['notice_id'] ?? 0);
$title     = trim($_POST['title']   ?? '');
$details   = trim($_POST['details'] ?? '');
$date      = $_POST['date'] ?? date('Y-m-d');
$conn->prepare("UPDATE notices SET title=?,details=?,date=? WHERE notice_id=? AND admin_id=?")->execute([$title, $details, $date, $notice_id, $admin_id]);
header("Location: ../notice.php?success=Notice+updated+successfully"); exit;
