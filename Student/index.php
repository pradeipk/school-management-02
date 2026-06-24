<?php
include "inc/auth.php";
include "../DB_connection.php";

$student_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];

// Subjects for this class
$stmt = $conn->prepare("SELECT COUNT(*) FROM subjects WHERE class_id=?");
$stmt->execute([$class_id]); $subject_count = $stmt->fetchColumn();

// Overall attendance %
$stmt = $conn->prepare("SELECT
    COUNT(*) as total,
    SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present
    FROM student_attendance WHERE student_id=?");
$stmt->execute([$student_id]); $att = $stmt->fetch();
$att_pct = ($att['total'] > 0) ? round(($att['present'] / $att['total']) * 100) : 0;

// Avg marks
$stmt = $conn->prepare("SELECT AVG(marks_obtained) as avg_marks, COUNT(*) as total FROM exam_results WHERE student_id=?");
$stmt->execute([$student_id]); $marks_data = $stmt->fetch();
$avg_marks = $marks_data['avg_marks'] ? number_format($marks_data['avg_marks'], 1) : 'N/A';

// Recent notices
$stmt = $conn->prepare("SELECT * FROM notices WHERE admin_id=? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$admin_id]); $notices = $stmt->fetchAll();

// My recent subjects with marks
$stmt = $conn->prepare("SELECT s.sub_name, s.sub_code, er.marks_obtained
    FROM subjects s
    LEFT JOIN exam_results er ON er.subject_id=s.subject_id AND er.student_id=?
    WHERE s.class_id=? ORDER BY s.sub_name");
$stmt->execute([$student_id, $class_id]); $my_subjects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">

  <!-- Header -->
  <div class="page-header">
    <div>
      <h1 class="page-title">My Dashboard</h1>
      <p class="page-subtitle">
        Welcome back, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
        &mdash; <?= htmlspecialchars($_SESSION['class_name'] ?: 'Class not assigned') ?>
        &bull; Roll #<?= $_SESSION['roll_num'] ?>
      </p>
    </div>
    <span style="color:var(--text-secondary);font-size:0.85rem;">
      <i class="fas fa-clock"></i> <?= date('D, d M Y') ?>
    </span>
  </div>

  <!-- Stats row -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-book"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $subject_count ?></div>
          <div class="stat-label">Subjects</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <a href="attendance.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon" style="background:rgba(<?= $att_pct >= 75 ? '63,185,80' : '248,81,73' ?>,0.15);color:var(--<?= $att_pct >= 75 ? 'success' : 'danger' ?>);">
          <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-info">
          <div class="stat-number"><?= $att_pct ?>%</div>
          <div class="stat-label">Attendance</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="subjects.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon teal"><i class="fas fa-star"></i></div>
        <div class="stat-info">
          <div class="stat-number"><?= $avg_marks ?></div>
          <div class="stat-label">Avg Marks</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="complaint.php" class="stat-card" style="text-decoration:none;color:inherit;">
        <div class="stat-icon red"><i class="fas fa-comment-alt"></i></div>
        <div class="stat-info">
          <div class="stat-number"><i class="fas fa-plus"></i></div>
          <div class="stat-label">Complaint</div>
        </div>
      </a>
    </div>
  </div>

  <div class="row g-4">
    <!-- My Subjects & Marks -->
    <div class="col-md-5">
      <div class="card-custom">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;border-bottom:1px solid var(--border);padding-bottom:0.75rem;">
          <h2 class="section-title" style="margin:0;border:none;padding:0;">
            <i class="fas fa-book" style="color:var(--accent);"></i> My Subjects
          </h2>
          <a href="subjects.php" style="color:var(--primary-light);font-size:0.8rem;text-decoration:none;">View all →</a>
        </div>
        <?php if (empty($my_subjects)): ?>
          <div class="empty-state"><i class="fas fa-book-open"></i><p>No subjects assigned.</p></div>
        <?php else: ?>
          <?php foreach ($my_subjects as $s): ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:0.65rem 0;border-bottom:1px solid var(--border);">
              <div>
                <div style="font-weight:600;font-size:0.9rem;"><?= htmlspecialchars($s['sub_name']) ?></div>
                <div style="font-size:0.72rem;color:var(--text-secondary);"><?= htmlspecialchars($s['sub_code']) ?></div>
              </div>
              <?php if ($s['marks_obtained'] !== null): ?>
                <span style="font-weight:700;font-size:1.1rem;color:<?= $s['marks_obtained'] >= 50 ? 'var(--success)' : 'var(--danger)' ?>;">
                  <?= number_format($s['marks_obtained'], 1) ?>
                </span>
              <?php else: ?>
                <span style="color:var(--text-secondary);font-size:0.8rem;">Pending</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- School Notices -->
    <div class="col-md-7">
      <div class="card-custom">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;border-bottom:1px solid var(--border);padding-bottom:0.75rem;">
          <h2 class="section-title" style="margin:0;border:none;padding:0;">
            <i class="fas fa-bell" style="color:var(--warning);"></i> School Notices
          </h2>
        </div>
        <?php if (empty($notices)): ?>
          <div class="empty-state"><i class="fas fa-bell-slash"></i><p>No notices posted.</p></div>
        <?php else: ?>
          <?php foreach ($notices as $n): ?>
            <div class="notice-card">
              <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div class="notice-title-text"><?= htmlspecialchars($n['title']) ?></div>
                <span class="notice-date"><?= date('d M', strtotime($n['date'])) ?></span>
              </div>
              <div class="notice-details"><?= htmlspecialchars(substr($n['details'], 0, 110)) ?>...</div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
