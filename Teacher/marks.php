<?php
include "inc/auth.php";
include "../DB_connection.php";

$teacher_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];
$subject_id = $_SESSION['subject_id'];

$stmt = $conn->prepare("SELECT * FROM subjects WHERE class_id=? AND admin_id=? ORDER BY sub_name");
$stmt->execute([$class_id, $admin_id]);
$subjects = $stmt->fetchAll();

$sel_subject = intval($_GET['subject_id'] ?? ($subject_id ?: ($subjects[0]['subject_id'] ?? 0)));

$stmt = $conn->prepare("SELECT s.*, er.marks_obtained
    FROM students s
    LEFT JOIN exam_results er ON er.student_id=s.student_id AND er.subject_id=?
    WHERE s.class_id=? ORDER BY s.roll_num");
$stmt->execute([$sel_subject, $class_id]);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Marks - Teacher</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title"><i class="fas fa-chart-bar"></i> Update Exam Marks</h1>
    <p class="page-subtitle">Enter marks per subject for your students</p></div>
  </div>
  <?php if (isset($_GET['success'])): ?><div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>

  <!-- Subject filter -->
  <div class="card-custom mb-4">
    <form method="get" style="display:flex;gap:1rem;align-items:flex-end;flex-wrap:wrap;">
      <div>
        <label class="form-label-custom">Subject</label>
        <select name="subject_id" class="form-select-custom" style="min-width:200px;">
          <?php foreach ($subjects as $sub): ?>
            <option value="<?= $sub['subject_id'] ?>" <?= $sel_subject == $sub['subject_id'] ? 'selected' : '' ?>><?= htmlspecialchars($sub['sub_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn-primary-custom"><i class="fas fa-filter"></i> Load Students</button>
    </form>
  </div>

  <?php if (!empty($students)): ?>
  <form method="post" action="req/marks-update.php">
    <input type="hidden" name="subject_id" value="<?= $sel_subject ?>">
    <div class="table-wrapper mb-3">
      <table class="table-custom w-100">
        <thead><tr><th>Roll</th><th>Name</th><th>Marks Obtained</th></tr></thead>
        <tbody>
          <?php foreach ($students as $st): ?>
          <tr>
            <td style="color:var(--text-secondary);font-weight:600;"><?= $st['roll_num'] ?></td>
            <td><?= htmlspecialchars($st['name']) ?></td>
            <td>
              <input type="number" name="marks[<?= $st['student_id'] ?>]"
                value="<?= $st['marks_obtained'] ?? '' ?>"
                class="form-control-custom"
                style="max-width:120px;"
                min="0" max="100" step="0.5" placeholder="0 - 100">
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <button type="submit" class="btn-success-custom"><i class="fas fa-save"></i> Save Marks</button>
  </form>
  <?php else: ?>
    <div class="empty-state card-custom"><i class="fas fa-user-graduate"></i><p>No students found.</p></div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
