<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../../login.php"); exit; }
include "../../DB_connection.php";
$admin_id     = $_SESSION['user_id'];
$complaint_id = intval($_GET['id'] ?? 0);
$conn->prepare("DELETE FROM complaints WHERE complaint_id=? AND admin_id=?")->execute([$complaint_id, $admin_id]);
header("Location: ../complaint.php?success=Complaint+deleted"); exit;
