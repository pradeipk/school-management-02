<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id  = $_SESSION['user_id'];
$subject_id = intval($_GET['id'] ?? 0);
$subject   = getSubjectById($conn, $subject_id, $admin_id);
if (!$subject) { header("Location: subject.php?error=Subject+not+found"); exit; }
$classes  = getAllClasses($conn, $admin_id);
$teachers = getFreeTeachers($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Subject - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Edit Subject</h1>
    <p class="page-subtitle"><a href="subject.php" style="color:var(--text-secondary);">Subjects</a> / Edit</p></div>
  </div>
  <div class="form-card">
    <form method="post" action="req/subject-edit.php">
      <input type="hidden" name="subject_id" value="<?= $subject['subject_id'] ?>">
      <div class="mb-3">
        <label class="form-label-custom">Subject Name</label>
        <input type="text" name="sub_name" class="form-control-custom" value="<?= htmlspecialchars($subject['sub_name']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Subject Code</label>
        <input type="text" name="sub_code" class="form-control-custom" value="<?= htmlspecialchars($subject['sub_code']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Sessions</label>
        <input type="number" name="sessions" class="form-control-custom" value="<?= $subject['sessions'] ?>" min="1" required>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Class</label>
        <select name="class_id" class="form-select-custom" required>
          <?php foreach ($classes as $c): ?>
            <option value="<?= $c['class_id'] ?>" <?= $c['class_id'] == $subject['class_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['class_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-4">
        <label class="form-label-custom">Assign Teacher</label>
        <select name="teacher_id" class="form-select-custom">
          <option value="">-- No Teacher --</option>
          <?php foreach ($teachers as $t): ?>
            <option value="<?= $t['teacher_id'] ?>" <?= $t['teacher_id'] == $subject['teacher_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($t['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="display:flex;gap:0.75rem;">
        <button type="submit" class="btn-primary-custom"><i class="fas fa-save"></i> Save Changes</button>
        <a href="subject.php" class="btn-edit-custom"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
