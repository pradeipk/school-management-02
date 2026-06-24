<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$classes = getAllClasses($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Classes - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title"><i class="fas fa-chalkboard"></i> Classes</h1>
    <p class="page-subtitle">Manage all classes in <?= htmlspecialchars($_SESSION['school_name']) ?></p></div>
    <a href="class-add.php" class="btn-primary-custom"><i class="fas fa-plus"></i> Add Class</a>
  </div>
  <?php if (isset($_GET['success'])): ?><div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>

  <?php if (empty($classes)): ?>
    <div class="empty-state card-custom"><i class="fas fa-chalkboard"></i><p>No classes yet. <a href="class-add.php" style="color:var(--primary-light);">Add your first class</a>.</p></div>
  <?php else: ?>
  <div class="table-wrapper">
    <table class="table-custom w-100">
      <thead><tr>
        <th>#</th><th>Class Name</th><th>Subjects</th><th>Students</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($classes as $i => $c): ?>
        <tr>
          <td style="color:var(--text-secondary);"><?= $i+1 ?></td>
          <td><strong><?= htmlspecialchars($c['class_name']) ?></strong></td>
          <td><span style="color:var(--info);"><?= $c['subject_count'] ?> subjects</span></td>
          <td><span style="color:var(--success);"><?= $c['student_count'] ?> students</span></td>
          <td style="display:flex;gap:0.4rem;flex-wrap:wrap;">
            <a href="class-view.php?id=<?= $c['class_id'] ?>" class="btn-view-custom"><i class="fas fa-eye"></i> View</a>
            <a href="class-edit.php?id=<?= $c['class_id'] ?>" class="btn-edit-custom"><i class="fas fa-edit"></i> Edit</a>
            <a href="req/class-delete.php?id=<?= $c['class_id'] ?>" class="btn-danger-custom"
               onclick="return confirm('Delete this class? All related students/subjects will be removed!')">
               <i class="fas fa-trash"></i> Delete</a>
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
