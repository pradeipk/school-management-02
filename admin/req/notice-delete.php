<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id   = $_SESSION['user_id'];
$notice_id  = intval($_GET['id'] ?? 0);
$conn->prepare("DELETE FROM notices WHERE notice_id=? AND admin_id=?")->execute([$notice_id, $admin_id]);
header("Location: ../notice.php?success=Notice+deleted"); exit;
