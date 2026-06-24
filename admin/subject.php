<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$subjects = getAllSubjects($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Subjects - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title"><i class="fas fa-book"></i> Subjects</h1>
    <p class="page-subtitle">All subjects across all classes</p></div>
    <a href="subject-add.php" class="btn-primary-custom"><i class="fas fa-plus"></i> Add Subject</a>
  </div>
  <?php if (isset($_GET['success'])): ?><div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>

  <?php if (empty($subjects)): ?>
    <div class="empty-state card-custom"><i class="fas fa-book"></i><p>No subjects yet. <a href="subject-add.php" style="color:var(--primary-light);">Add a subject</a>.</p></div>
  <?php else: ?>
  <div class="table-wrapper">
    <table class="table-custom w-100">
      <thead><tr><th>#</th><th>Subject</th><th>Code</th><th>Class</th><th>Sessions</th><th>Teacher</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($subjects as $i => $s): ?>
        <tr>
          <td style="color:var(--text-secondary);"><?= $i+1 ?></td>
          <td><strong><?= htmlspecialchars($s['sub_name']) ?></strong></td>
          <td><span style="background:rgba(108,99,255,0.15);color:var(--primary-light);padding:0.2rem 0.6rem;border-radius:999px;font-size:0.75rem;font-weight:600;"><?= htmlspecialchars($s['sub_code']) ?></span></td>
          <td><?= htmlspecialchars($s['class_name'] ?? '-') ?></td>
          <td><?= $s['sessions'] ?></td>
          <td><?= $s['teacher_name'] ? htmlspecialchars($s['teacher_name']) : '<span style="color:var(--warning);font-size:0.8rem;">Unassigned</span>' ?></td>
          <td style="display:flex;gap:0.4rem;">
            <a href="subject-edit.php?id=<?= $s['subject_id'] ?>" class="btn-edit-custom"><i class="fas fa-edit"></i> Edit</a>
            <a href="req/subject-delete.php?id=<?= $s['subject_id'] ?>" class="btn-danger-custom"
               onclick="return confirm('Delete this subject?')"><i class="fas fa-trash"></i> Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
