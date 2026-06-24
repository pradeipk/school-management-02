<?php
include "inc/auth.php";
include "../DB_connection.php";

$student_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];

// All subjects in the student's class with marks and attendance
$stmt = $conn->prepare("
    SELECT
        s.subject_id, s.sub_name, s.sub_code, s.sessions,
        t.name  AS teacher_name,
        er.marks_obtained,
        COUNT(sa.id)                                               AS total_sessions,
        SUM(CASE WHEN sa.status='Present' THEN 1 ELSE 0 END)      AS attended,
        SUM(CASE WHEN sa.status='Absent'  THEN 1 ELSE 0 END)      AS absences
    FROM subjects s
    LEFT JOIN teachers t            ON s.teacher_id   = t.teacher_id
    LEFT JOIN exam_results er       ON er.subject_id  = s.subject_id  AND er.student_id = ?
    LEFT JOIN student_attendance sa ON sa.subject_id  = s.subject_id  AND sa.student_id = ?
    WHERE s.class_id = ? AND s.admin_id = ?
    GROUP BY s.subject_id
    ORDER BY s.sub_name
");
$stmt->execute([$student_id, $student_id, $class_id, $admin_id]);
$subjects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Subjects - Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="fas fa-book"></i> My Subjects</h1>
      <p class="page-subtitle">Marks &amp; attendance for <?= htmlspecialchars($_SESSION['class_name']) ?></p>
    </div>
  </div>

  <?php if (empty($subjects)): ?>
    <div class="empty-state card-custom">
      <i class="fas fa-book-open"></i>
      <p>No subjects assigned to your class yet.</p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($subjects as $s):
        $att_pct = ($s['total_sessions'] > 0) ? round(($s['attended'] / $s['total_sessions']) * 100) : 0;
        $marks   = $s['marks_obtained'];
        $marks_color = $marks !== null ? ($marks >= 75 ? 'var(--success)' : ($marks >= 50 ? 'var(--warning)' : 'var(--danger)')) : 'var(--text-secondary)';
        $att_color   = $att_pct >= 75 ? 'var(--success)' : 'var(--danger)';
      ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-custom" style="height:100%;">
          <!-- Subject header -->
          <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1rem;">
            <div>
              <div style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1rem;">
                <?= htmlspecialchars($s['sub_name']) ?>
              </div>
              <div style="font-size:0.72rem;color:var(--text-secondary);margin-top:0.15rem;">
                <?= htmlspecialchars($s['sub_code']) ?>
              </div>
            </div>
            <span style="background:rgba(108,99,255,0.15);color:var(--primary-light);padding:0.2rem 0.65rem;border-radius:999px;font-size:0.72rem;font-weight:600;">
              <?= $s['sessions'] ?> sessions
            </span>
          </div>

          <!-- Teacher -->
          <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:1rem;padding-bottom:0.75rem;border-bottom:1px solid var(--border);">
            <div class="avatar-circle" style="width:26px;height:26px;font-size:0.65rem;background:linear-gradient(135deg,#3fb950,#43c6ac);">
              <?= strtoupper(substr($s['teacher_name'] ?? 'T', 0, 1)) ?>
            </div>
            <span style="font-size:0.82rem;color:var(--text-secondary);">
              <?= $s['teacher_name'] ? htmlspecialchars($s['teacher_name']) : 'No teacher' ?>
            </span>
          </div>

          <!-- Marks -->
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
            <span style="font-size:0.8rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.05em;">Marks</span>
            <span style="font-size:1.5rem;font-weight:700;color:<?= $marks_color ?>;">
              <?= $marks !== null ? number_format($marks, 1) : '—' ?>
              <?php if ($marks !== null): ?>
                <span style="font-size:0.75rem;color:var(--text-secondary);">/100</span>
              <?php endif; ?>
            </span>
          </div>

          <!-- Attendance bar -->
          <div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.35rem;">
              <span style="font-size:0.8rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.05em;">Attendance</span>
              <span style="font-size:0.85rem;font-weight:700;color:<?= $att_color ?>;"><?= $att_pct ?>%</span>
            </div>
            <div class="progress-custom">
              <div class="progress-bar-custom" style="width:<?= $att_pct ?>%;background:<?= $att_color ?>;"></div>
            </div>
            <div style="font-size:0.72rem;color:var(--text-secondary);margin-top:0.25rem;">
              <?= $s['attended'] ?> present &bull; <?= $s['absences'] ?> absent &bull; <?= $s['total_sessions'] ?> total
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
