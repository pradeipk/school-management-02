<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id  = $_SESSION['user_id'];
$notice_id = intval($_GET['id'] ?? 0);
$notice    = getNoticeById($conn, $notice_id, $admin_id);
if (!$notice) { header("Location: notice.php?error=Notice+not+found"); exit; }
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Notice - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Edit Notice</h1>
    <p class="page-subtitle"><a href="notice.php" style="color:var(--text-secondary);">Notices</a> / Edit</p></div>
  </div>
  <div class="form-card">
    <form method="post" action="req/notice-edit.php">
      <input type="hidden" name="notice_id" value="<?= $notice['notice_id'] ?>">
      <div class="mb-3">
        <label class="form-label-custom">Title</label>
        <input type="text" name="title" class="form-control-custom" value="<?= htmlspecialchars($notice['title']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Date</label>
        <input type="date" name="date" class="form-control-custom" value="<?= $notice['date'] ?>" required>
      </div>
      <div class="mb-4">
        <label class="form-label-custom">Details</label>
        <textarea name="details" class="form-control-custom" rows="5" style="resize:vertical;" required><?= htmlspecialchars($notice['details']) ?></textarea>
      </div>
      <div style="display:flex;gap:0.75rem;">
        <button type="submit" class="btn-primary-custom"><i class="fas fa-save"></i> Save Changes</button>
        <a href="notice.php" class="btn-edit-custom"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
