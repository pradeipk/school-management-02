<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$students = getAllStudents($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title"><i class="fas fa-user-graduate"></i> Students</h1>
    <p class="page-subtitle"><?= count($students) ?> students enrolled</p></div>
    <a href="student-add.php" class="btn-primary-custom"><i class="fas fa-user-plus"></i> Add Student</a>
  </div>
  <?php if (isset($_GET['success'])): ?><div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>

  <!-- Search -->
  <div style="margin-bottom:1rem;">
    <input type="text" id="searchInput" class="form-control-custom" placeholder="🔍  Search students by name, roll or class..." style="max-width:400px;">
  </div>

  <?php if (empty($students)): ?>
    <div class="empty-state card-custom"><i class="fas fa-user-graduate"></i><p>No students yet. <a href="student-add.php" style="color:var(--primary-light);">Add a student</a>.</p></div>
  <?php else: ?>
  <div class="table-wrapper">
    <table class="table-custom w-100" id="studentsTable">
      <thead><tr><th>Roll No</th><th>Name</th><th>Class</th><th>Email</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($students as $s): ?>
        <tr>
          <td style="color:var(--text-secondary);font-weight:600;"><?= $s['roll_num'] ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:0.6rem;">
              <div class="avatar-circle" style="width:32px;height:32px;font-size:0.75rem;"><?= strtoupper(substr($s['name'],0,1)) ?></div>
              <strong><?= htmlspecialchars($s['name']) ?></strong>
            </div>
          </td>
          <td><?= htmlspecialchars($s['class_name'] ?? '-') ?></td>
          <td style="color:var(--text-secondary);font-size:0.85rem;"><?= htmlspecialchars($s['email'] ?? '-') ?></td>
          <td style="display:flex;gap:0.4rem;">
            <a href="student-view.php?id=<?= $s['student_id'] ?>" class="btn-view-custom"><i class="fas fa-eye"></i></a>
            <a href="student-edit.php?id=<?= $s['student_id'] ?>" class="btn-edit-custom"><i class="fas fa-edit"></i></a>
            <a href="req/student-delete.php?id=<?= $s['student_id'] ?>" class="btn-danger-custom"
               onclick="return confirm('Delete student <?= addslashes($s['name']) ?>?')"><i class="fas fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('searchInput').addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('#studentsTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
</script>
</body></html>
