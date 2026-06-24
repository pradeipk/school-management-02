<?php
include "inc/auth.php";
include "../DB_connection.php";

$teacher_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$student_id = intval($_GET['id'] ?? 0);

// Verify student belongs to teacher's class
$stmt = $conn->prepare("SELECT s.*, c.class_name FROM students s
    JOIN classes c ON s.class_id = c.class_id
    WHERE s.student_id = ? AND s.class_id = ?");
$stmt->execute([$student_id, $_SESSION['class_id']]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: class-details.php?error=Student+not+found+in+your+class");
    exit;
}

// Exam results
$stmt2 = $conn->prepare("SELECT er.*, sub.sub_name, sub.sub_code FROM exam_results er
    JOIN subjects sub ON er.subject_id = sub.subject_id
    WHERE er.student_id = ? ORDER BY sub.sub_name");
$stmt2->execute([$student_id]);
$results = $stmt2->fetchAll();

// Attendance summary per subject
$stmt3 = $conn->prepare("SELECT sub.sub_name,
    COUNT(*) as total,
    SUM(CASE WHEN sa.status='Present' THEN 1 ELSE 0 END) as present,
    SUM(CASE WHEN sa.status='Absent'  THEN 1 ELSE 0 END) as absent
    FROM student_attendance sa
    JOIN subjects sub ON sa.subject_id = sub.subject_id
    WHERE sa.student_id = ? GROUP BY sa.subject_id, sub.sub_name ORDER BY sub.sub_name");
$stmt3->execute([$student_id]);
$attendance_summary = $stmt3->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Detail - Teacher</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Student Detail</h1>
      <p class="page-subtitle">
        <a href="class-details.php" style="color:var(--text-secondary);">My Class</a> / <?= htmlspecialchars($student['name']) ?>
      </p>
    </div>
    <a href="attendance.php" class="btn-success-custom">
      <i class="fas fa-calendar-check"></i> Mark Attendance
    </a>
  </div>

  <div class="row g-4">
    <!-- Student Info Card -->
    <div class="col-md-4">
      <div class="card-custom" style="text-align:center;">
        <div class="avatar-circle" style="width:80px;height:80px;font-size:2rem;margin:0 auto 1rem;">
          <?= strtoupper(substr($student['name'], 0, 1)) ?>
        </div>
        <h3 style="font-family:'Poppins',sans-serif;font-weight:700;margin-bottom:0.25rem;">
          <?= htmlspecialchars($student['name']) ?>
        </h3>
        <div style="color:var(--text-secondary);font-size:0.875rem;margin-bottom:1.5rem;">
          Roll #<?= $student['roll_num'] ?> &bull; <?= htmlspecialchars($student['class_name']) ?>
        </div>
        <div style="text-align:left;border-top:1px solid var(--border);padding-top:1rem;">
          <?php $info_rows = [
            ['Email', $student['email'] ?: 'Not set'],
            ['Joined', date('d M Y', strtotime($student['created_at']))],
          ]; ?>
          <?php foreach ($info_rows as [$lbl, $val]): ?>
          <div style="display:flex;justify-content:space-between;padding:0.45rem 0;border-bottom:1px solid var(--border);">
            <span style="color:var(--text-secondary);font-size:0.8rem;"><?= $lbl ?></span>
            <span style="font-size:0.85rem;font-weight:500;"><?= htmlspecialchars($val) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <!-- Exam Results -->
      <div class="card-custom mb-4">
        <h2 class="section-title">
          <i class="fas fa-chart-bar" style="color:var(--accent);"></i> Exam Results
        </h2>
        <?php if (empty($results)): ?>
          <div class="empty-state"><i class="fas fa-chart-bar"></i><p>No results recorded yet.</p></div>
        <?php else: ?>
          <?php foreach ($results as $r): ?>
            <?php $pct = $r['marks_obtained']; $color = $pct >= 75 ? 'var(--success)' : ($pct >= 50 ? 'var(--warning)' : 'var(--danger)'); ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:0.65rem 0;border-bottom:1px solid var(--border);">
              <div>
                <div style="font-weight:600;"><?= htmlspecialchars($r['sub_name']) ?></div>
                <div style="font-size:0.75rem;color:var(--text-secondary);"><?= htmlspecialchars($r['sub_code']) ?></div>
              </div>
              <div style="text-align:right;">
                <span style="font-size:1.5rem;font-weight:700;color:<?= $color ?>;">
                  <?= number_format($r['marks_obtained'], 1) ?>
                </span>
                <span style="color:var(--text-secondary);font-size:0.8rem;">/100</span>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- Attendance Summary -->
      <div class="card-custom">
        <h2 class="section-title">
          <i class="fas fa-calendar-check" style="color:var(--primary-light);"></i> Attendance Summary
        </h2>
        <?php if (empty($attendance_summary)): ?>
          <div class="empty-state"><i class="fas fa-calendar"></i><p>No attendance records yet.</p></div>
        <?php else: ?>
          <?php foreach ($attendance_summary as $a): ?>
            <?php $pct = $a['total'] > 0 ? round(($a['present'] / $a['total']) * 100) : 0; ?>
            <div style="margin-bottom:1rem;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.3rem;">
                <span style="font-weight:600;font-size:0.9rem;"><?= htmlspecialchars($a['sub_name']) ?></span>
                <span style="font-size:0.8rem;color:var(--text-secondary);">
                  <?= $a['present'] ?>/<?= $a['total'] ?> &bull;
                  <span style="color:<?= $pct >= 75 ? 'var(--success)' : 'var(--danger)' ?>;font-weight:700;"><?= $pct ?>%</span>
                </span>
              </div>
              <div class="progress-custom">
                <div class="progress-bar-custom" style="width:<?= $pct ?>%;background:<?= $pct >= 75 ? 'var(--success)' : 'var(--danger)' ?>;"></div>
              </div>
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
