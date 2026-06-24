<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$class_id = intval($_GET['id'] ?? 0);
$class    = getClassById($conn, $class_id, $admin_id);
if (!$class) { header("Location: class.php?error=Class+not+found"); exit; }
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Class - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Edit Class</h1>
    <p class="page-subtitle"><a href="class.php" style="color:var(--text-secondary);">Classes</a> / Edit</p></div>
  </div>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
  <div class="form-card">
    <form method="post" action="req/class-edit.php">
      <input type="hidden" name="class_id" value="<?= $class['class_id'] ?>">
      <div class="mb-4">
        <label class="form-label-custom">Class Name</label>
        <input type="text" name="class_name" class="form-control-custom" value="<?= htmlspecialchars($class['class_name']) ?>" required>
      </div>
      <div style="display:flex;gap:0.75rem;">
        <button type="submit" class="btn-primary-custom"><i class="fas fa-save"></i> Save Changes</button>
        <a href="class.php" class="btn-edit-custom"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
