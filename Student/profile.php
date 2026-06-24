<?php
include "inc/auth.php";
include "../DB_connection.php";

$student_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];

// Full student record
$stmt = $conn->prepare("SELECT s.*, c.class_name FROM students s
    LEFT JOIN classes c ON s.class_id = c.class_id
    WHERE s.student_id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

// Counts
$stmt2 = $conn->prepare("SELECT COUNT(*) FROM subjects WHERE class_id=? AND admin_id=?");
$stmt2->execute([$class_id, $admin_id]); $sub_count = $stmt2->fetchColumn();

$stmt3 = $conn->prepare("SELECT
    COUNT(*) as total,
    SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present
    FROM student_attendance WHERE student_id=?");
$stmt3->execute([$student_id]); $att = $stmt3->fetch();
$att_pct = ($att['total'] > 0) ? round(($att['present'] / $att['total']) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="fas fa-user"></i> My Profile</h1>
      <p class="page-subtitle">Your personal information</p>
    </div>
  </div>

  <div class="row g-4">
    <!-- Profile Card -->
    <div class="col-md-4">
      <div class="card-custom" style="text-align:center;">
        <div class="avatar-circle" style="width:90px;height:90px;font-size:2.2rem;margin:0 auto 1rem;background:linear-gradient(135deg,#58a6ff,#6c63ff);">
          <?= strtoupper(substr($student['name'], 0, 1)) ?>
        </div>
        <h2 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1.4rem;">
          <?= htmlspecialchars($student['name']) ?>
        </h2>
        <div style="display:inline-flex;align-items:center;gap:0.4rem;background:rgba(88,166,255,0.15);border:1px solid rgba(88,166,255,0.3);color:var(--info);border-radius:999px;padding:0.3rem 0.9rem;font-size:0.8rem;font-weight:600;margin-top:0.5rem;">
          <i class="fas fa-user-graduate"></i> Student
        </div>

        <!-- Quick stats -->
        <div style="display:flex;justify-content:space-around;margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--border);">
          <div>
            <div style="font-size:1.5rem;font-weight:700;color:var(--accent);"><?= $sub_count ?></div>
            <div style="font-size:0.72rem;color:var(--text-secondary);">Subjects</div>
          </div>
          <div>
            <div style="font-size:1.5rem;font-weight:700;color:<?= $att_pct >= 75 ? 'var(--success)' : 'var(--danger)' ?>;">
              <?= $att_pct ?>%
            </div>
            <div style="font-size:0.72rem;color:var(--text-secondary);">Attendance</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Info + Password -->
    <div class="col-md-8">
      <div class="card-custom mb-4">
        <h2 class="section-title"><i class="fas fa-info-circle" style="color:var(--info);"></i> Account Details</h2>
        <?php $rows = [
          ['fas fa-user',          'Full Name',    $student['name']],
          ['fas fa-hashtag',       'Roll Number',  '#' . $student['roll_num']],
          ['fas fa-chalkboard',    'Class',        $student['class_name'] ?? 'N/A'],
          ['fas fa-envelope',      'Email',        $student['email'] ?: 'Not set'],
          ['fas fa-calendar-plus', 'Enrolled',     date('d M Y', strtotime($student['created_at']))],
        ]; ?>
        <?php foreach ($rows as [$icon, $label, $value]): ?>
        <div style="display:flex;align-items:center;gap:1rem;padding:0.85rem 0;border-bottom:1px solid var(--border);">
          <div style="width:36px;height:36px;border-radius:8px;background:rgba(88,166,255,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="<?= $icon ?>" style="color:var(--info);font-size:0.9rem;"></i>
          </div>
          <div style="flex:1;">
            <div style="font-size:0.75rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.05em;"><?= $label ?></div>
            <div style="font-weight:600;margin-top:0.1rem;"><?= htmlspecialchars($value) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Change Password -->
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-lock" style="color:var(--warning);"></i> Change Password</h2>
        <?php if (isset($_GET['pw_error'])): ?>
          <div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['pw_error']) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['pw_success'])): ?>
          <div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['pw_success']) ?></div>
        <?php endif; ?>
        <form method="post" action="req/change-password.php" style="max-width:360px;">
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
