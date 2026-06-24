<?php
session_start();
include "../DB_connection.php";

$role     = $_POST['role']     ?? '';
$password = $_POST['password'] ?? '';

if (!in_array($role, ['Admin', 'Teacher', 'Student'])) {
    header("Location: ../login.php?error=Invalid+role+selected");
    exit;
}

if (empty($password)) {
    header("Location: ../login.php?error=Password+is+required");
    exit;
}

// ── Admin Login ──────────────────────────────────────────────
if ($role === 'Admin') {
    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        header("Location: ../login.php?error=Email+is+required");
        exit;
    }
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']     = $user['admin_id'];
        $_SESSION['user_name']   = $user['name'];
        $_SESSION['school_name'] = $user['school_name'];
        $_SESSION['role']        = 'Admin';
        header("Location: ../admin/index.php");
        exit;
    } else {
        header("Location: ../login.php?error=Invalid+email+or+password");
        exit;
    }
}

// ── Teacher Login ─────────────────────────────────────────────
if ($role === 'Teacher') {
    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        header("Location: ../login.php?error=Email+is+required");
        exit;
    }
    $stmt = $conn->prepare("SELECT t.*, c.class_name, s.sub_name
                             FROM teachers t
                             LEFT JOIN classes c ON t.class_id = c.class_id
                             LEFT JOIN subjects s ON t.subject_id = s.subject_id
                             WHERE t.email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']    = $user['teacher_id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['email']      = $user['email'];
        $_SESSION['class_id']   = $user['class_id'];
        $_SESSION['class_name'] = $user['class_name'] ?? '';
        $_SESSION['subject_id'] = $user['subject_id'];
        $_SESSION['sub_name']   = $user['sub_name'] ?? '';
        $_SESSION['admin_id']   = $user['admin_id'];
        $_SESSION['role']       = 'Teacher';
        header("Location: ../Teacher/index.php");
        exit;
    } else {
        header("Location: ../login.php?error=Invalid+email+or+password");
        exit;
    }
}

// ── Student Login ─────────────────────────────────────────────
if ($role === 'Student') {
    $student_name = trim($_POST['student_name'] ?? '');
    $roll_num     = intval($_POST['roll_num']   ?? 0);

    if (empty($student_name) || $roll_num <= 0) {
        header("Location: ../login.php?error=Name+and+roll+number+are+required");
        exit;
    }
    $stmt = $conn->prepare("SELECT s.*, c.class_name
                             FROM students s
                             LEFT JOIN classes c ON s.class_id = c.class_id
                             WHERE s.name = ? AND s.roll_num = ?");
    $stmt->execute([$student_name, $roll_num]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']    = $user['student_id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['roll_num']   = $user['roll_num'];
        $_SESSION['class_id']   = $user['class_id'];
        $_SESSION['class_name'] = $user['class_name'] ?? '';
        $_SESSION['admin_id']   = $user['admin_id'];
        $_SESSION['role']       = 'Student';
        header("Location: ../Student/index.php");
        exit;
    } else {
        header("Location: ../login.php?error=Invalid+name,+roll+number+or+password");
        exit;
    }
}
