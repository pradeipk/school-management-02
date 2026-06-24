<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$class_id = intval($_GET['id'] ?? 0);
$class    = getClassById($conn, $class_id, $admin_id);
if (!$class) { header("Location: class.php?error=Class+not+found"); exit; }
$students = getClassStudents($conn, $class_id);
$subjects = getClassSubjects($conn, $class_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Class Details - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="fas fa-chalkboard"></i> <?= htmlspecialchars($class['class_name']) ?></h1>
      <p class="page-subtitle"><a href="class.php" style="color:var(--text-secondary);">Classes</a> / Detail</p>
    </div>
    <div style="display:flex;gap:0.5rem;">
      <a href="class-edit.php?id=<?= $class_id ?>" class="btn-edit-custom"><i class="fas fa-edit"></i> Edit</a>
      <a href="student-add.php?class_id=<?= $class_id ?>" class="btn-primary-custom"><i class="fas fa-user-plus"></i> Add Student</a>
      <a href="subject-add.php?class_id=<?= $class_id ?>" class="btn-success-custom"><i class="fas fa-plus"></i> Add Subject</a>
    </div>
  </div>

  <div class="row g-4">
    <!-- Subjects -->
    <div class="col-md-5">
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-book" style="color:var(--accent);"></i> Subjects (<?= count($subjects) ?>)</h2>
        <?php if (empty($subjects)): ?>
          <div class="empty-state"><i class="fas fa-book-open"></i><p>No subjects for this class.</p></div>
        <?php else: ?>
          <?php foreach ($subjects as $s): ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:0.65rem 0;border-bottom:1px solid var(--border);">
              <div>
                <div style="font-weight:600;"><?= htmlspecialchars($s['sub_name']) ?></div>
                <div style="font-size:0.75rem;color:var(--text-secondary);"><?= htmlspecialchars($s['sub_code']) ?> &bull; <?= $s['sessions'] ?> sessions &bull; <?= $s['teacher_name'] ? htmlspecialchars($s['teacher_name']) : '<span style="color:var(--warning);">No teacher</span>' ?></div>
              </div>
              <a href="subject-edit.php?id=<?= $s['subject_id'] ?>" class="btn-edit-custom" style="padding:0.3rem 0.6rem;font-size:0.75rem;"><i class="fas fa-edit"></i></a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Students -->
    <div class="col-md-7">
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-users" style="color:var(--primary-light);"></i> Students (<?= count($students) ?>)</h2>
        <?php if (empty($students)): ?>
          <div class="empty-state"><i class="fas fa-user-graduate"></i><p>No students enrolled.</p></div>
        <?php else: ?>
          <div class="table-wrapper" style="border:none;">
            <table class="table-custom w-100">
              <thead><tr><th>Roll No</th><th>Name</th><th>Actions</th></tr></thead>
              <tbody>
                <?php foreach ($students as $st): ?>
                <tr>
                  <td style="color:var(--text-secondary);"><?= $st['roll_num'] ?></td>
                  <td><?= htmlspecialchars($st['name']) ?></td>
                  <td style="display:flex;gap:0.3rem;">
                    <a href="student-view.php?id=<?= $st['student_id'] ?>" class="btn-view-custom" style="padding:0.3rem 0.6rem;font-size:0.75rem;"><i class="fas fa-eye"></i></a>
                    <a href="student-edit.php?id=<?= $st['student_id'] ?>" class="btn-edit-custom" style="padding:0.3rem 0.6rem;font-size:0.75rem;"><i class="fas fa-edit"></i></a>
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
