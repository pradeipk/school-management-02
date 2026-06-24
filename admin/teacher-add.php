<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$classes  = getAllClasses($conn, $admin_id);
$subjects = getAllSubjects($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Teacher - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Add Teacher</h1>
    <p class="page-subtitle"><a href="teacher.php" style="color:var(--text-secondary);">Teachers</a> / Add</p></div>
  </div>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
  <div class="form-card">
    <form method="post" action="req/teacher-add.php">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label-custom">Full Name</label>
          <input type="text" name="name" class="form-control-custom" placeholder="Teacher full name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Email</label>
          <input type="email" name="email" class="form-control-custom" placeholder="teacher@school.com" required>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Assign Class</label>
          <select name="class_id" class="form-select-custom">
            <option value="">-- No Class --</option>
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c['class_id'] ?>"><?= htmlspecialchars($c['class_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Assign Subject</label>
          <select name="subject_id" class="form-select-custom">
            <option value="">-- No Subject --</option>
            <?php foreach ($subjects as $s): ?>
              <option value="<?= $s['subject_id'] ?>"><?= htmlspecialchars($s['sub_name']) ?> (<?= htmlspecialchars($s['class_name'] ?? '') ?>)</option>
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
        <button type="submit" class="btn-primary-custom"><i class="fas fa-user-plus"></i> Add Teacher</button>
        <a href="teacher.php" class="btn-edit-custom"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
