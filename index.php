<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'Admin')   { header("Location: admin/index.php"); exit; }
    if ($_SESSION['role'] === 'Teacher') { header("Location: Teacher/index.php"); exit; }
    if ($_SESSION['role'] === 'Student') { header("Location: Student/index.php"); exit; }
}

include "DB_connection.php";

// Get school name for display
$school_name = "Sunrise Academy";
try {
    $stmt = $conn->query("SELECT name, school_name FROM admin LIMIT 1");
    $school = $stmt->fetch();
    if ($school) $school_name = $school['school_name'];
} catch (Exception $e) { /* silently fail */ }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($school_name) ?> - Modern School Management System for admins, teachers, and students.">
  <title><?= htmlspecialchars($school_name) ?> - School Management System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-home">

<!-- Navbar -->
<nav class="navbar-dark-custom d-flex align-items-center justify-content-between px-4 py-2" style="position:relative;z-index:10;">
  <a href="index.php" class="navbar-brand-custom">
    <div style="width:36px;height:36px;background:linear-gradient(135deg,#6c63ff,#43c6ac);border-radius:8px;display:flex;align-items:center;justify-content:center;">
      <i class="fas fa-graduation-cap" style="color:#fff;font-size:1rem;"></i>
    </div>
    <span><?= htmlspecialchars($school_name) ?></span>
  </a>
  <div class="d-flex gap-2">
    <a href="#about" class="nav-link-custom">About</a>
    <a href="#contact" class="nav-link-custom">Contact</a>
    <a href="login.php" class="btn-primary-custom">
      <i class="fas fa-sign-in-alt"></i> Login
    </a>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero-section" style="min-height:100vh;position:relative;z-index:1;">
  <div style="max-width:700px;margin:0 auto;text-align:center;">
    <div class="hero-badge">🎓 Smart School Management</div>
    <h1 class="hero-title">Welcome to<br><?= htmlspecialchars($school_name) ?></h1>
    <p class="hero-desc">A modern, all-in-one school management platform for administrators, teachers, and students.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="login.php" class="btn-primary-custom" style="font-size:1rem;padding:0.75rem 2rem;">
        <i class="fas fa-sign-in-alt"></i> Get Started
      </a>
      <a href="#about" class="btn-edit-custom" style="font-size:1rem;padding:0.75rem 2rem;">
        Learn More
      </a>
    </div>
  </div>

  <!-- Floating cards decoration -->
  <div style="position:absolute;bottom:2rem;left:50%;transform:translateX(-50%);display:flex;gap:1rem;flex-wrap:wrap;justify-content:center;">
    <div class="stat-card" style="background:rgba(22,27,34,0.8);backdrop-filter:blur(20px);padding:1rem 1.5rem;min-width:150px;">
      <div class="stat-icon purple"><i class="fas fa-users"></i></div>
      <div class="stat-info">
        <div class="stat-number" style="font-size:1.5rem;">3</div>
        <div class="stat-label">User Roles</div>
      </div>
    </div>
    <div class="stat-card" style="background:rgba(22,27,34,0.8);backdrop-filter:blur(20px);padding:1rem 1.5rem;min-width:150px;">
      <div class="stat-icon green"><i class="fas fa-chart-line"></i></div>
      <div class="stat-info">
        <div class="stat-number" style="font-size:1.5rem;">100%</div>
        <div class="stat-label">Tracked</div>
      </div>
    </div>
    <div class="stat-card" style="background:rgba(22,27,34,0.8);backdrop-filter:blur(20px);padding:1rem 1.5rem;min-width:150px;">
      <div class="stat-icon blue"><i class="fas fa-shield-alt"></i></div>
      <div class="stat-info">
        <div class="stat-number" style="font-size:1.5rem;">Secure</div>
        <div class="stat-label">Access Control</div>
      </div>
    </div>
  </div>
</section>

<!-- About Section -->
<section id="about" style="position:relative;z-index:1;padding:5rem 1.5rem;">
  <div style="max-width:900px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:3rem;">
      <h2 style="font-family:'Poppins',sans-serif;font-size:2rem;font-weight:700;color:var(--text-primary);">
        Everything Your School Needs
      </h2>
      <p style="color:var(--text-secondary);">Manage your entire school from one powerful platform.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card-custom text-center">
          <div style="width:56px;height:56px;background:rgba(108,99,255,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem;color:var(--primary-light);">
            <i class="fas fa-user-shield"></i>
          </div>
          <h5 style="font-family:'Poppins',sans-serif;font-weight:600;color:var(--text-primary);">Admin Panel</h5>
          <p style="color:var(--text-secondary);font-size:0.875rem;">Full control over classes, subjects, students, teachers, and notices.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-custom text-center">
          <div style="width:56px;height:56px;background:rgba(63,185,80,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem;color:var(--success);">
            <i class="fas fa-chalkboard-teacher"></i>
          </div>
          <h5 style="font-family:'Poppins',sans-serif;font-weight:600;color:var(--text-primary);">Teacher Portal</h5>
          <p style="color:var(--text-secondary);font-size:0.875rem;">Mark attendance, update grades, and manage class activities.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-custom text-center">
          <div style="width:56px;height:56px;background:rgba(88,166,255,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem;color:var(--info);">
            <i class="fas fa-user-graduate"></i>
          </div>
          <h5 style="font-family:'Poppins',sans-serif;font-weight:600;color:var(--text-primary);">Student Portal</h5>
          <p style="color:var(--text-secondary);font-size:0.875rem;">View marks, attendance, notices, and submit complaints.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" style="position:relative;z-index:1;padding:4rem 1.5rem;border-top:1px solid var(--border);">
  <div style="max-width:560px;margin:0 auto;">
    <h2 style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;color:var(--text-primary);text-align:center;margin-bottom:2rem;">Contact Us</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['success'])): ?>
      <div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <div class="form-card" style="max-width:100%;">
      <form method="post" action="req/contact.php">
        <div class="mb-3">
          <label class="form-label-custom">Email Address</label>
          <input type="email" name="email" class="form-control-custom" placeholder="your@email.com" required>
        </div>
        <div class="mb-3">
          <label class="form-label-custom">Full Name</label>
          <input type="text" name="full_name" class="form-control-custom" placeholder="John Doe" required>
        </div>
        <div class="mb-4">
          <label class="form-label-custom">Message</label>
          <textarea name="message" class="form-control-custom" rows="4" placeholder="Your message..." style="resize:none;" required></textarea>
        </div>
        <button type="submit" class="btn-primary-custom w-100" style="justify-content:center;">
          <i class="fas fa-paper-plane"></i> Send Message
        </button>
      </form>
    </div>
  </div>
</section>

<!-- Footer -->
<div class="footer-text">
  Copyright &copy; <?= date('Y') ?> <?= htmlspecialchars($school_name) ?>. All rights reserved. Built with ❤️ using PHP & MySQL.
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
