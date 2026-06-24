<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id  = $_SESSION['user_id'];
$teacher_id = intval($_GET['id'] ?? 0);
$teacher   = getTeacherById($conn, $teacher_id, $admin_id);
if (!$teacher) { header("Location: teacher.php?error=Teacher+not+found"); exit; }
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Profile - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Teacher Profile</h1>
    <p class="page-subtitle"><a href="teacher.php" style="color:var(--text-secondary);">Teachers</a> / View</p></div>
    <div style="display:flex;gap:0.5rem;">
      <a href="teacher-edit.php?id=<?= $teacher_id ?>" class="btn-edit-custom"><i class="fas fa-edit"></i> Edit</a>
      <a href="req/teacher-delete.php?id=<?= $teacher_id ?>" class="btn-danger-custom"
         onclick="return confirm('Delete this teacher?')"><i class="fas fa-trash"></i> Delete</a>
    </div>
  </div>
  <div class="card-custom" style="max-width:500px;">
    <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:1.5rem;padding-bottom:1.5rem;border-bottom:1px solid var(--border);">
      <div class="avatar-circle" style="width:70px;height:70px;font-size:1.75rem;background:linear-gradient(135deg,#3fb950,#43c6ac);">
        <?= strtoupper(substr($teacher['name'],0,1)) ?>
      </div>
      <div>
        <h3 style="font-family:'Poppins',sans-serif;margin:0;font-weight:700;"><?= htmlspecialchars($teacher['name']) ?></h3>
        <div style="color:var(--text-secondary);"><?= htmlspecialchars($teacher['email']) ?></div>
      </div>
    </div>
    <?php $rows = [
      ['Class', $teacher['class_name'] ?? 'Unassigned'],
      ['Subject', $teacher['sub_name'] ?? 'Unassigned'],
      ['Joined', date('d M Y', strtotime($teacher['created_at']))],
    ]; ?>
    <?php foreach ($rows as [$label, $val]): ?>
      <div style="display:flex;justify-content:space-between;padding:0.6rem 0;border-bottom:1px solid var(--border);">
        <span style="color:var(--text-secondary);font-size:0.85rem;"><?= $label ?></span>
        <span style="font-weight:600;"><?= htmlspecialchars($val) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
