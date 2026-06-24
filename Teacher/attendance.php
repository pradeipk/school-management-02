<?php
include "inc/auth.php";
include "../DB_connection.php";

$teacher_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];
$subject_id = $_SESSION['subject_id'];

// Subjects in class for filter
$stmt = $conn->prepare("SELECT * FROM subjects WHERE class_id=? AND admin_id=? ORDER BY sub_name");
$stmt->execute([$class_id, $admin_id]);
$subjects = $stmt->fetchAll();

$sel_subject = intval($_GET['subject_id'] ?? ($subject_id ?: ($subjects[0]['subject_id'] ?? 0)));
$sel_date    = $_GET['date'] ?? date('Y-m-d');

// Students in class
$stmt = $conn->prepare("SELECT s.*, sa.status
    FROM students s
    LEFT JOIN student_attendance sa ON sa.student_id=s.student_id AND sa.subject_id=? AND sa.date=?
    WHERE s.class_id=? ORDER BY s.roll_num");
$stmt->execute([$sel_subject, $sel_date, $class_id]);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance - Teacher</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title"><i class="fas fa-calendar-check"></i> Mark Attendance</h1>
    <p class="page-subtitle">Record daily attendance for your class</p></div>
  </div>
  <?php if (isset($_GET['success'])): ?><div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>

  <!-- Filter bar -->
  <div class="card-custom mb-4">
    <form method="get" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end;">
      <div>
        <label class="form-label-custom">Subject</label>
        <select name="subject_id" class="form-select-custom" style="min-width:180px;">
          <?php foreach ($subjects as $sub): ?>
            <option value="<?= $sub['subject_id'] ?>" <?= $sel_subject == $sub['subject_id'] ? 'selected' : '' ?>><?= htmlspecialchars($sub['sub_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="form-label-custom">Date</label>
        <input type="date" name="date" value="<?= htmlspecialchars($sel_date) ?>" class="form-control-custom" max="<?= date('Y-m-d') ?>">
      </div>
      <button type="submit" class="btn-primary-custom"><i class="fas fa-filter"></i> Load</button>
    </form>
  </div>

  <?php if (!empty($students)): ?>
  <form method="post" action="req/attendance-mark.php">
    <input type="hidden" name="subject_id" value="<?= $sel_subject ?>">
    <input type="hidden" name="date"       value="<?= htmlspecialchars($sel_date) ?>">
    <div class="table-wrapper mb-3">
      <table class="table-custom w-100">
        <thead><tr><th>Roll</th><th>Name</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($students as $st): ?>
          <tr>
            <td style="color:var(--text-secondary);font-weight:600;"><?= $st['roll_num'] ?></td>
            <td><?= htmlspecialchars($st['name']) ?></td>
            <td>
              <div style="display:flex;gap:0.75rem;">
                <label style="display:flex;align-items:center;gap:0.4rem;cursor:pointer;">
                  <input type="radio" name="status[<?= $st['student_id'] ?>]" value="Present" <?= ($st['status'] ?? '') === 'Present' ? 'checked' : ($st['status'] ? '' : 'checked') ?>>
                  <span class="badge-present">Present</span>
                </label>
                <label style="display:flex;align-items:center;gap:0.4rem;cursor:pointer;">
                  <input type="radio" name="status[<?= $st['student_id'] ?>]" value="Absent" <?= ($st['status'] ?? '') === 'Absent' ? 'checked' : '' ?>>
                  <span class="badge-absent">Absent</span>
                </label>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <button type="submit" class="btn-success-custom"><i class="fas fa-save"></i> Save Attendance</button>
  </form>
  <?php else: ?>
    <div class="empty-state card-custom"><i class="fas fa-user-graduate"></i><p>No students in this class.</p></div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
