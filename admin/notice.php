<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id = $_SESSION['user_id'];
$notices  = getAllNotices($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notices - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title"><i class="fas fa-bell"></i> Notices</h1>
    <p class="page-subtitle">School-wide announcements</p></div>
    <a href="notice-add.php" class="btn-primary-custom"><i class="fas fa-plus"></i> Post Notice</a>
  </div>
  <?php if (isset($_GET['success'])): ?><div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>
  <?php if (empty($notices)): ?>
    <div class="empty-state card-custom"><i class="fas fa-bell-slash"></i><p>No notices posted.</p></div>
  <?php else: ?>
    <?php foreach ($notices as $n): ?>
    <div class="notice-card" style="margin-bottom:0.75rem;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.5rem;">
        <div class="notice-title-text" style="font-size:1rem;"><?= htmlspecialchars($n['title']) ?></div>
        <div style="display:flex;gap:0.4rem;flex-shrink:0;">
          <span class="notice-date"><?= date('d M Y', strtotime($n['date'])) ?></span>
          <a href="notice-edit.php?id=<?= $n['notice_id'] ?>" class="btn-edit-custom" style="padding:0.25rem 0.6rem;font-size:0.75rem;"><i class="fas fa-edit"></i></a>
          <a href="req/notice-delete.php?id=<?= $n['notice_id'] ?>" class="btn-danger-custom" style="padding:0.25rem 0.6rem;font-size:0.75rem;"
             onclick="return confirm('Delete notice?')"><i class="fas fa-trash"></i></a>
        </div>
      </div>
      <div class="notice-details"><?= nl2br(htmlspecialchars($n['details'])) ?></div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
