<?php
include "inc/auth.php";
include "../DB_connection.php";

$admin_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM admin WHERE admin_id=?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

// Quick counts
include "data/admin_data.php";
$counts = getDashboardCounts($conn, $admin_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Profile</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="fas fa-user-shield"></i> Admin Profile</h1>
      <p class="page-subtitle">Manage your account</p>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card-custom" style="text-align:center;">
        <div class="avatar-circle" style="width:90px;height:90px;font-size:2.2rem;margin:0 auto 1rem;">
          <?= strtoupper(substr($admin['name'], 0, 1)) ?>
        </div>
        <h2 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1.4rem;">
          <?= htmlspecialchars($admin['name']) ?>
        </h2>
        <div style="display:inline-flex;align-items:center;gap:0.4rem;background:rgba(108,99,255,0.15);border:1px solid rgba(108,99,255,0.3);color:var(--primary-light);border-radius:999px;padding:0.3rem 0.9rem;font-size:0.8rem;font-weight:600;margin-top:0.5rem;margin-bottom:1.5rem;">
          <i class="fas fa-shield-alt"></i> Administrator
        </div>

        <!-- School stats -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;text-align:left;border-top:1px solid var(--border);padding-top:1.25rem;">
          <?php $stat_items = [
            ['Students',   $counts['students'],   'var(--primary-light)'],
            ['Teachers',   $counts['teachers'],   'var(--success)'],
            ['Classes',    $counts['classes'],    'var(--info)'],
            ['Subjects',   $counts['subjects'],   'var(--warning)'],
          ]; ?>
          <?php foreach ($stat_items as [$label, $val, $color]): ?>
          <div style="background:var(--dark-3);border-radius:8px;padding:0.75rem;text-align:center;">
            <div style="font-size:1.5rem;font-weight:700;color:<?= $color ?>;"><?= $val ?></div>
            <div style="font-size:0.72rem;color:var(--text-secondary);"><?= $label ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <div class="card-custom mb-4">
        <h2 class="section-title"><i class="fas fa-info-circle" style="color:var(--info);"></i> Account Details</h2>
        <?php $rows = [
          ['fas fa-user',        'Full Name',    $admin['name']],
          ['fas fa-envelope',    'Email',        $admin['email']],
          ['fas fa-school',      'School Name',  $admin['school_name']],
          ['fas fa-calendar',    'Registered',   date('d M Y', strtotime($admin['created_at']))],
        ]; ?>
        <?php foreach ($rows as [$icon, $label, $value]): ?>
        <div style="display:flex;align-items:center;gap:1rem;padding:0.85rem 0;border-bottom:1px solid var(--border);">
          <div style="width:36px;height:36px;border-radius:8px;background:rgba(108,99,255,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="<?= $icon ?>" style="color:var(--primary-light);font-size:0.9rem;"></i>
          </div>
          <div style="flex:1;">
            <div style="font-size:0.75rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.05em;"><?= $label ?></div>
            <div style="font-weight:600;margin-top:0.1rem;"><?= htmlspecialchars($value) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-lock" style="color:var(--warning);"></i> Change Password</h2>
        <?php if (isset($_GET['pw_error'])): ?>
          <div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['pw_error']) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['pw_success'])): ?>
          <div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['pw_success']) ?></div>
        <?php endif; ?>
        <form method="post" action="req/admin-change-password.php" style="max-width:360px;">
          <div class="mb-3">
            <label class="form-label-custom">Current Password</label>
            <input type="password" name="current_password" class="form-control-custom" required>
          </div>
          <div class="mb-3">
            <label class="form-label-custom">New Password</label>
            <input type="password" name="new_password" class="form-control-custom" required minlength="6">
          </div>
          <div class="mb-4">
            <label class="form-label-custom">Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control-custom" required>
          </div>
          <button type="submit" class="btn-primary-custom"><i class="fas fa-key"></i> Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
