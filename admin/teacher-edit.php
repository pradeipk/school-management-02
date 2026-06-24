<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id  = $_SESSION['user_id'];
$teacher_id = intval($_GET['id'] ?? 0);
$teacher   = getTeacherById($conn, $teacher_id, $admin_id);
if (!$teacher) { header("Location: teacher.php?error=Teacher+not+found"); exit; }
$classes  = getAllClasses($conn, $admin_id);
$subjects = getAllSubjects($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Teacher - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Edit Teacher</h1>
    <p class="page-subtitle"><a href="teacher.php" style="color:var(--text-secondary);">Teachers</a> / Edit</p></div>
  </div>
  <div class="form-card">
    <form method="post" action="req/teacher-edit.php">
      <input type="hidden" name="teacher_id" value="<?= $teacher['teacher_id'] ?>">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label-custom">Full Name</label>
          <input type="text" name="name" class="form-control-custom" value="<?= htmlspecialchars($teacher['name']) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Email</label>
          <input type="email" name="email" class="form-control-custom" value="<?= htmlspecialchars($teacher['email']) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Assign Class</label>
          <select name="class_id" class="form-select-custom">
            <option value="">-- No Class --</option>
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c['class_id'] ?>" <?= $c['class_id'] == $teacher['class_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['class_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Assign Subject</label>
          <select name="subject_id" class="form-select-custom">
            <option value="">-- No Subject --</option>
            <?php foreach ($subjects as $s): ?>
              <option value="<?= $s['subject_id'] ?>" <?= $s['subject_id'] == $teacher['subject_id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['sub_name']) ?> (<?= htmlspecialchars($s['class_name'] ?? '') ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label-custom">New Password (leave blank to keep current)</label>
          <input type="password" name="password" class="form-control-custom" placeholder="Enter new password or leave blank">
        </div>
      </div>
      <div style="display:flex;gap:0.75rem;margin-top:1.5rem;">
        <button type="submit" class="btn-primary-custom"><i class="fas fa-save"></i> Save Changes</button>
        <a href="teacher-view.php?id=<?= $teacher_id ?>" class="btn-edit-custom"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
