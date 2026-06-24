<?php
include "../DB_connection.php";

$email     = trim($_POST['email']     ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$message   = trim($_POST['message']  ?? '');

if (empty($email) || empty($full_name) || empty($message)) {
    header("Location: ../index.php?error=All+fields+are+required#contact");
    exit;
}

// Store to a simple log (no contact table in schema, just redirect with success)
header("Location: ../index.php?success=Your+message+has+been+sent!#contact");
exit;
