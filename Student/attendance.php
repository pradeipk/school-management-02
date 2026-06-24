<?php
include "inc/auth.php";
include "../DB_connection.php";

$student_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];

// Subjects with attendance records
$stmt = $conn->prepare("
    SELECT
        s.subject_id, s.sub_name, s.sub_code, s.sessions AS max_sessions,
        COUNT(sa.id)                                              AS total,
        SUM(CASE WHEN sa.status='Present' THEN 1 ELSE 0 END)     AS present,
        SUM(CASE WHEN sa.status='Absent'  THEN 1 ELSE 0 END)     AS absent
    FROM subjects s
    LEFT JOIN student_attendance sa ON sa.subject_id=s.subject_id AND sa.student_id=?
    WHERE s.class_id=? AND s.admin_id=?
    GROUP BY s.subject_id
    ORDER BY s.sub_name
");
$stmt->execute([$student_id, $class_id, $admin_id]);
$subjects_summary = $stmt->fetchAll();

// Detailed records for selected subject
$sel_subject = intval($_GET['subject_id'] ?? 0);
$records = [];
if ($sel_subject) {
    $stmt2 = $conn->prepare("SELECT sa.*, sub.sub_name
        FROM student_attendance sa
        JOIN subjects sub ON sa.subject_id=sub.subject_id
        WHERE sa.student_id=? AND sa.subject_id=?
        ORDER BY sa.date DESC");
    $stmt2->execute([$student_id, $sel_subject]);
    $records = $stmt2->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Attendance - Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="fas fa-calendar-check"></i> My Attendance</h1>
      <p class="page-subtitle">Attendance record across all subjects</p>
    </div>
  </div>

  <!-- Summary cards per subject -->
  <div class="row g-3 mb-4">
    <?php foreach ($subjects_summary as $s):
      $pct = ($s['total'] > 0) ? round(($s['present'] / $s['total']) * 100) : 0;
      $color = $pct >= 75 ? 'var(--success)' : ($pct >= 60 ? 'var(--warning)' : 'var(--danger)');
    ?>
    <div class="col-6 col-md-4">
      <a href="attendance.php?subject_id=<?= $s['subject_id'] ?>"
         class="stat-card" style="text-decoration:none;color:inherit;flex-direction:column;align-items:flex-start;gap:0.5rem;">
        <div style="display:flex;justify-content:space-between;width:100%;align-items:center;">
          <div style="font-weight:700;font-size:0.9rem;"><?= htmlspecialchars($s['sub_name']) ?></div>
          <span style="font-size:1.5rem;font-weight:800;color:<?= $color ?>;"><?= $pct ?>%</span>
        </div>
        <div class="progress-custom" style="width:100%;">
          <div class="progress-bar-custom" style="width:<?= $pct ?>%;background:<?= $color ?>;"></div>
        </div>
        <div style="font-size:0.72rem;color:var(--text-secondary);">
          <?= $s['present'] ?> Present &bull; <?= $s['absent'] ?> Absent &bull; <?= $s['total'] ?> Total
          <?php if ($pct < 75 && $s['total'] > 0): ?>
            &bull; <span style="color:var(--danger);font-weight:600;">Low!</span>
          <?php endif; ?>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Detailed records -->
  <?php if ($sel_subject && !empty($records)): ?>
  <div class="card-custom">
    <h2 class="section-title">
      <i class="fas fa-list-ul" style="color:var(--primary-light);"></i>
      Detailed Records — <?= htmlspecialchars($records[0]['sub_name']) ?>
    </h2>
    <div class="table-wrapper" style="border:none;">
      <table class="table-custom w-100">
        <thead><tr><th>#</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($records as $i => $r): ?>
          <tr>
            <td style="color:var(--text-secondary);"><?= $i + 1 ?></td>
            <td><?= date('l, d M Y', strtotime($r['date'])) ?></td>
            <td><span class="badge-<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php elseif ($sel_subject): ?>
    <div class="empty-state card-custom">
      <i class="fas fa-calendar"></i>
      <p>No attendance records for this subject yet.</p>
    </div>
  <?php else: ?>
    <div class="alert-custom alert-info-custom">
      <i class="fas fa-info-circle"></i>
      Click on any subject above to view detailed day-by-day records.
    </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
