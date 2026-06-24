<?php
include "inc/auth.php";
include "../DB_connection.php";
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Class - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Add New Class</h1>
    <p class="page-subtitle"><a href="class.php" style="color:var(--text-secondary);">Classes</a> / Add</p></div>
  </div>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
  <div class="form-card">
    <form method="post" action="req/class-add.php">
      <div class="mb-4">
        <label class="form-label-custom">Class Name</label>
        <input type="text" name="class_name" class="form-control-custom" placeholder="e.g. Class 1A" required>
      </div>
      <div style="display:flex;gap:0.75rem;">
        <button type="submit" class="btn-primary-custom"><i class="fas fa-save"></i> Create Class</button>
        <a href="class.php" class="btn-edit-custom"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
