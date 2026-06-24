<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$teachers = getAllTeachers($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teachers - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title"><i class="fas fa-chalkboard-teacher"></i> Teachers</h1>
    <p class="page-subtitle"><?= count($teachers) ?> teachers registered</p></div>
    <a href="teacher-add.php" class="btn-primary-custom"><i class="fas fa-user-plus"></i> Add Teacher</a>
  </div>
  <?php if (isset($_GET['success'])): ?><div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
  <?php if (empty($teachers)): ?>
    <div class="empty-state card-custom"><i class="fas fa-chalkboard-teacher"></i><p>No teachers yet. <a href="teacher-add.php" style="color:var(--primary-light);">Add a teacher</a>.</p></div>
  <?php else: ?>
  <div class="table-wrapper">
    <table class="table-custom w-100">
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Class</th><th>Subject</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($teachers as $i => $t): ?>
        <tr>
          <td style="color:var(--text-secondary);"><?= $i+1 ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:0.6rem;">
              <div class="avatar-circle" style="width:32px;height:32px;font-size:0.75rem;background:linear-gradient(135deg,#3fb950,#43c6ac);">
                <?= strtoupper(substr($t['name'],0,1)) ?>
              </div>
              <strong><?= htmlspecialchars($t['name']) ?></strong>
            </div>
          </td>
          <td style="color:var(--text-secondary);font-size:0.85rem;"><?= htmlspecialchars($t['email']) ?></td>
          <td><?= $t['class_name'] ? htmlspecialchars($t['class_name']) : '<span style="color:var(--warning);font-size:0.8rem;">Unassigned</span>' ?></td>
          <td><?= $t['sub_name']  ? htmlspecialchars($t['sub_name'])  : '<span style="color:var(--warning);font-size:0.8rem;">Unassigned</span>' ?></td>
          <td style="display:flex;gap:0.4rem;">
            <a href="teacher-view.php?id=<?= $t['teacher_id'] ?>" class="btn-view-custom"><i class="fas fa-eye"></i></a>
            <a href="teacher-edit.php?id=<?= $t['teacher_id'] ?>" class="btn-edit-custom"><i class="fas fa-edit"></i></a>
            <a href="req/teacher-delete.php?id=<?= $t['teacher_id'] ?>" class="btn-danger-custom"
               onclick="return confirm('Delete teacher <?= addslashes($t['name']) ?>?')"><i class="fas fa-trash"></i></a>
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
