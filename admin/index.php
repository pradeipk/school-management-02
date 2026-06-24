<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";

$admin_id = $_SESSION['user_id'];
$counts   = getDashboardCounts($conn, $admin_id);
$notices  = getRecentNotices($conn, $admin_id, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - <?= htmlspecialchars($_SESSION['school_name'] ?? '') ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>

<div class="main-content">

  <!-- Page header -->
  <div class="page-header">
    <div>
      <h1 class="page-title">Dashboard</h1>
      <p class="page-subtitle">Welcome back, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> — <?= htmlspecialchars($_SESSION['school_name']) ?></p>
    </div>
    <span style="color:var(--text-secondary);font-size:0.85rem;"><i class="fas fa-clock"></i> <?= date('D, d M Y') ?></span>
  </div>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div>
  <?php endif; ?>
  <?php if (isset($_GET['error'])): ?>
    <div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <!-- Stats Grid -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
      <a href="student.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon purple"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $counts['students'] ?></div>
          <div class="stat-label">Students</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <a href="teacher.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon green"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $counts['teachers'] ?></div>
          <div class="stat-label">Teachers</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <a href="class.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon blue"><i class="fas fa-chalkboard"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $counts['classes'] ?></div>
          <div class="stat-label">Classes</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <a href="subject.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon orange"><i class="fas fa-book"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $counts['subjects'] ?></div>
          <div class="stat-label">Subjects</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <a href="notice.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon teal"><i class="fas fa-bell"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $counts['notices'] ?></div>
          <div class="stat-label">Notices</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <a href="complaint.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon red"><i class="fas fa-comment-alt"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $counts['complaints'] ?></div>
          <div class="stat-label">Complaints</div>
        </div>
      </a>
    </div>
  </div>

  <!-- Quick Actions + Recent Notices -->
  <div class="row g-4">
    <!-- Quick Actions -->
    <div class="col-md-5">
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-bolt" style="color:var(--warning);"></i> Quick Actions</h2>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
          <a href="class-add.php" class="btn-primary-custom" style="justify-content:center;padding:0.75rem;">
            <i class="fas fa-plus"></i> Add Class
          </a>
          <a href="subject-add.php" class="btn-success-custom" style="justify-content:center;padding:0.75rem;">
            <i class="fas fa-plus"></i> Add Subject
          </a>
          <a href="student-add.php" class="btn-edit-custom" style="justify-content:center;padding:0.75rem;">
            <i class="fas fa-user-plus"></i> Add Student
          </a>
          <a href="teacher-add.php" class="btn-view-custom" style="justify-content:center;padding:0.75rem;">
            <i class="fas fa-user-plus"></i> Add Teacher
          </a>
          <a href="notice-add.php" class="btn-danger-custom" style="justify-content:center;padding:0.75rem;grid-column:span 2;">
            <i class="fas fa-bell"></i> Post Notice
          </a>
        </div>
      </div>
    </div>

    <!-- Recent Notices -->
    <div class="col-md-7">
      <div class="card-custom" style="height:100%;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;border-bottom:1px solid var(--border);padding-bottom:0.75rem;">
          <h2 class="section-title" style="margin:0;border:none;padding:0;"><i class="fas fa-bell" style="color:var(--accent);"></i> Recent Notices</h2>
          <a href="notice-add.php" class="btn-primary-custom" style="padding:0.4rem 0.85rem;font-size:0.8rem;">
            <i class="fas fa-plus"></i> Add
          </a>
        </div>
        <?php if (empty($notices)): ?>
          <div class="empty-state">
            <i class="fas fa-bell-slash"></i>
            <p>No notices posted yet.</p>
          </div>
        <?php else: ?>
          <?php foreach ($notices as $n): ?>
            <div class="notice-card">
              <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div class="notice-title-text"><?= htmlspecialchars($n['title']) ?></div>
                <span class="notice-date"><?= date('d M Y', strtotime($n['date'])) ?></span>
              </div>
              <div class="notice-details"><?= htmlspecialchars(substr($n['details'], 0, 100)) ?><?= strlen($n['details']) > 100 ? '...' : '' ?></div>
            </div>
          <?php endforeach; ?>
          <a href="notice.php" style="color:var(--primary-light);font-size:0.8rem;text-decoration:none;display:block;margin-top:0.5rem;">View all notices →</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div>

<div class="footer-text">&copy; <?= date('Y') ?> <?= htmlspecialchars($_SESSION['school_name'] ?? 'School') ?> — Admin Panel</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
