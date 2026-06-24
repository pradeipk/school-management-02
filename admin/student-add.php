<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$classes  = getAllClasses($conn, $admin_id);
$preselect_class = intval($_GET['class_id'] ?? 0);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Student - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Add Student</h1>
    <p class="page-subtitle"><a href="student.php" style="color:var(--text-secondary);">Students</a> / Add</p></div>
  </div>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
  <div class="form-card">
    <form method="post" action="req/student-add.php">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label-custom">Full Name</label>
          <input type="text" name="name" class="form-control-custom" placeholder="Student full name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Roll Number</label>
          <input type="number" name="roll_num" class="form-control-custom" placeholder="e.g. 1" min="1" required>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Email (optional)</label>
          <input type="email" name="email" class="form-control-custom" placeholder="student@email.com">
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Class</label>
          <select name="class_id" class="form-select-custom" required>
            <option value="">-- Select Class --</option>
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c['class_id'] ?>" <?= $preselect_class == $c['class_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['class_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Password</label>
          <input type="password" name="password" class="form-control-custom" placeholder="Min. 6 characters" required minlength="6">
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Confirm Password</label>
          <input type="password" name="confirm_password" class="form-control-custom" placeholder="Repeat password" required>
        </div>
      </div>
      <div style="display:flex;gap:0.75rem;margin-top:1.5rem;">
        <button type="submit" class="btn-primary-custom"><i class="fas fa-user-plus"></i> Add Student</button>
        <a href="student.php" class="btn-edit-custom"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
