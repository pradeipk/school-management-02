<?php
include "inc/auth.php";
include "../DB_connection.php";

$teacher_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];
$class_id   = $_SESSION['class_id'];
$subject_id = $_SESSION['subject_id'];

if (!$class_id) {
    header("Location: index.php?error=No+class+assigned");
    exit;
}

// Students in class
$stmt = $conn->prepare("SELECT * FROM students WHERE class_id=? ORDER BY roll_num");
$stmt->execute([$class_id]);
$students = $stmt->fetchAll();

// Subjects in class
$stmt2 = $conn->prepare("SELECT s.*, t.name as teacher_name FROM subjects s LEFT JOIN teachers t ON s.teacher_id=t.teacher_id WHERE s.class_id=? ORDER BY s.sub_name");
$stmt2->execute([$class_id]);
$subjects = $stmt2->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Class - Teacher</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="fas fa-chalkboard"></i> <?= htmlspecialchars($_SESSION['class_name']) ?></h1>
      <p class="page-subtitle">Class details &amp; students</p>
    </div>
    <div style="display:flex;gap:0.5rem;">
      <a href="attendance.php" class="btn-success-custom"><i class="fas fa-calendar-check"></i> Mark Attendance</a>
      <a href="marks.php" class="btn-primary-custom"><i class="fas fa-chart-bar"></i> Update Marks</a>
    </div>
  </div>

  <div class="row g-4">
    <!-- Subjects -->
    <div class="col-md-4">
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-book" style="color:var(--accent);"></i> Subjects (<?= count($subjects) ?>)</h2>
        <?php foreach ($subjects as $s): ?>
          <div style="padding:0.6rem 0;border-bottom:1px solid var(--border);">
            <div style="font-weight:600;"><?= htmlspecialchars($s['sub_name']) ?></div>
            <div style="font-size:0.75rem;color:var(--text-secondary);"><?= htmlspecialchars($s['sub_code']) ?> &bull; <?= $s['sessions'] ?> sessions &bull; <?= htmlspecialchars($s['teacher_name'] ?? 'Unassigned') ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Students -->
    <div class="col-md-8">
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-users" style="color:var(--primary-light);"></i> Students (<?= count($students) ?>)</h2>
        <?php if (empty($students)): ?>
          <div class="empty-state"><i class="fas fa-user-graduate"></i><p>No students enrolled.</p></div>
        <?php else: ?>
        <div class="table-wrapper" style="border:none;">
          <table class="table-custom w-100">
            <thead><tr><th>Roll</th><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($students as $st): ?>
              <tr>
                <td style="color:var(--text-secondary);font-weight:600;"><?= $st['roll_num'] ?></td>
                <td>
                  <div style="display:flex;align-items:center;gap:0.5rem;">
                    <div class="avatar-circle" style="width:28px;height:28px;font-size:0.7rem;"><?= strtoupper(substr($st['name'],0,1)) ?></div>
                    <?= htmlspecialchars($st['name']) ?>
                  </div>
                </td>
                <td>
                  <a href="student-view.php?id=<?= $st['student_id'] ?>" class="btn-view-custom" style="padding:0.3rem 0.6rem;font-size:0.75rem;"><i class="fas fa-eye"></i> View</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
