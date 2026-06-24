<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$classes  = getAllClasses($conn, $admin_id);
$teachers = getFreeTeachers($conn, $admin_id);
$preselect_class = intval($_GET['class_id'] ?? 0);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Subject - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Add Subject</h1>
    <p class="page-subtitle"><a href="subject.php" style="color:var(--text-secondary);">Subjects</a> / Add</p></div>
  </div>
  <?php if (isset($_GET['error'])): ?><div class="alert-custom alert-danger-custom"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
  <div class="form-card">
    <form method="post" action="req/subject-add.php">
      <div class="mb-3">
        <label class="form-label-custom">Subject Name</label>
        <input type="text" name="sub_name" class="form-control-custom" placeholder="e.g. Mathematics" required>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Subject Code</label>
        <input type="text" name="sub_code" class="form-control-custom" placeholder="e.g. MATH-01" required>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Sessions (total per semester)</label>
        <input type="number" name="sessions" class="form-control-custom" value="20" min="1" required>
      </div>
      <div class="mb-3">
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
      <div class="mb-4">
        <label class="form-label-custom">Assign Teacher (optional)</label>
        <select name="teacher_id" class="form-select-custom">
          <option value="">-- No Teacher (assign later) --</option>
          <?php foreach ($teachers as $t): ?>
            <option value="<?= $t['teacher_id'] ?>"><?= htmlspecialchars($t['name']) ?> (<?= htmlspecialchars($t['email']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="display:flex;gap:0.75rem;">
        <button type="submit" class="btn-primary-custom"><i class="fas fa-save"></i> Create Subject</button>
        <a href="subject.php" class="btn-edit-custom"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
