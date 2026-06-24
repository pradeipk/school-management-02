<?php session_start(); ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Admin - School Management System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body class="body-login">
<div class="login-container" style="position:relative;z-index:1;">
  <div style="width:100%;max-width:520px;">
    <div style="margin-bottom:1.5rem;">
      <a href="../login.php" class="nav-link-custom" style="display:inline-flex;align-items:center;gap:0.4rem;">
        <i class="fas fa-arrow-left"></i> Back to Login
      </a>
    </div>
    <div class="login-card" style="max-width:100%;">
      <div style="text-align:center;margin-bottom:2rem;">
        <div style="width:64px;height:64px;background:linear-gradient(135deg,#6c63ff,#43c6ac);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
          <i class="fas fa-school" style="color:#fff;font-size:1.75rem;"></i>
        </div>
        <h1 class="login-title">Register Your School</h1>
        <p class="login-subtitle">Create an admin account to get started</p>
      </div>
      <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
      <form method="post" action="req/admin-register.php">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label-custom">School Name</label>
            <input type="text" name="school_name" class="form-control-custom" placeholder="e.g. Sunrise Academy" required>
          </div>
          <div class="col-12">
            <label class="form-label-custom">Admin Full Name</label>
            <input type="text" name="name" class="form-control-custom" placeholder="Your full name" required>
          </div>
          <div class="col-12">
            <label class="form-label-custom">Email</label>
            <input type="email" name="email" class="form-control-custom" placeholder="admin@school.com" required>
          </div>
          <div class="col-md-6">
            <label class="form-label-custom">Password</label>
            <input type="password" name="password" class="form-control-custom" placeholder="Min. 6 chars" required minlength="6">
          </div>
          <div class="col-md-6">
            <label class="form-label-custom">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control-custom" placeholder="Repeat" required>
          </div>
        </div>
        <button type="submit" class="btn-primary-custom w-100" style="justify-content:center;padding:0.75rem;margin-top:1.5rem;">
          <i class="fas fa-school"></i> Register School
        </button>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
