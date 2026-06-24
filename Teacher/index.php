<?php
include "inc/auth.php";
include "../DB_connection.php";

$teacher_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];
$subject_id = $_SESSION['subject_id'];

// Get class students
$students = [];
if ($class_id) {
    $stmt = $conn->prepare("SELECT s.*, cl.class_name FROM students s JOIN classes cl ON s.class_id=cl.class_id WHERE s.class_id=? ORDER BY s.roll_num");
    $stmt->execute([$class_id]);
    $students = $stmt->fetchAll();
}

// Get subjects in teacher's class
$subjects = [];
if ($class_id) {
    $stmt = $conn->prepare("SELECT * FROM subjects WHERE class_id=? AND admin_id=? ORDER BY sub_name");
    $stmt->execute([$class_id, $admin_id]);
    $subjects = $stmt->fetchAll();
}

// Stats
$student_count  = count($students);
$subject_count  = count($subjects);
$stmt = $conn->prepare("SELECT COUNT(*) FROM notices WHERE admin_id=?");
$stmt->execute([$admin_id]); $notice_count = $stmt->fetchColumn();
$stmt2 = $conn->prepare("SELECT * FROM notices WHERE admin_id=? ORDER BY created_at DESC LIMIT 5");
$stmt2->execute([$admin_id]); $notices = $stmt2->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Teacher Dashboard</h1>
      <p class="page-subtitle">Welcome, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> — <?= htmlspecialchars($_SESSION['class_name'] ?: 'No class assigned') ?></p>
    </div>
    <span style="color:var(--text-secondary);font-size:0.85rem;"><i class="fas fa-clock"></i> <?= date('D, d M Y') ?></span>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $student_count ?></div>
          <div class="stat-label">My Students</div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-book"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $subject_count ?></div>
          <div class="stat-label">Class Subjects</div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <div class="stat-icon teal"><i class="fas fa-bell"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $notice_count ?></div>
          <div class="stat-label">Notices</div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Quick Actions -->
    <div class="col-md-4">
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-bolt" style="color:var(--warning);"></i> Quick Actions</h2>
        <div style="display:flex;flex-direction:column;gap:0.75rem;">
          <a href="class-details.php" class="btn-primary-custom" style="justify-content:center;">
            <i class="fas fa-chalkboard"></i> View My Class
          </a>
          <a href="attendance.php" class="btn-success-custom" style="justify-content:center;">
            <i class="fas fa-calendar-check"></i> Mark Attendance
          </a>
          <a href="marks.php" class="btn-edit-custom" style="justify-content:center;">
            <i class="fas fa-chart-bar"></i> Update Marks
          </a>
        </div>
        <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--border);">
          <div style="font-size:0.8rem;color:var(--text-secondary);">My Subject</div>
          <div style="font-weight:600;color:var(--accent);"><?= htmlspecialchars($_SESSION['sub_name'] ?: 'Not assigned') ?></div>
        </div>
      </div>
    </div>

    <!-- Recent Notices -->
    <div class="col-md-8">
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-bell" style="color:var(--accent);"></i> School Notices</h2>
        <?php if (empty($notices)): ?>
          <div class="empty-state"><i class="fas fa-bell-slash"></i><p>No notices posted.</p></div>
        <?php else: ?>
          <?php foreach ($notices as $n): ?>
            <div class="notice-card">
              <div style="display:flex;justify-content:space-between;">
                <div class="notice-title-text"><?= htmlspecialchars($n['title']) ?></div>
                <span class="notice-date"><?= date('d M Y', strtotime($n['date'])) ?></span>
              </div>
              <div class="notice-details"><?= htmlspecialchars(substr($n['details'], 0, 120)) ?>...</div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
