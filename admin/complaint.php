<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id   = $_SESSION['user_id'];
$complaints = getAllComplaints($conn, $admin_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Complaints - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title"><i class="fas fa-comment-alt"></i> Complaints</h1>
    <p class="page-subtitle"><?= count($complaints) ?> complaints received</p></div>
  </div>
  <?php if (isset($_GET['success'])): ?><div class="alert-custom alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>
  <?php if (empty($complaints)): ?>
    <div class="empty-state card-custom"><i class="fas fa-comment-slash"></i><p>No complaints received.</p></div>
  <?php else: ?>
    <?php foreach ($complaints as $c): ?>
    <div class="card-custom" style="margin-bottom:0.75rem;border-left:3px solid var(--danger);">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.5rem;">
        <div>
          <div style="font-weight:600;"><?= htmlspecialchars($c['student_name']) ?></div>
          <div style="font-size:0.75rem;color:var(--text-secondary);">Roll #<?= $c['roll_num'] ?> &bull; <?= htmlspecialchars($c['class_name'] ?? '') ?></div>
        </div>
        <div style="display:flex;align-items:center;gap:0.75rem;">
          <span style="font-size:0.75rem;color:var(--text-secondary);"><?= date('d M Y', strtotime($c['date'])) ?></span>
          <a href="req/complaint-delete.php?id=<?= $c['complaint_id'] ?>" class="btn-danger-custom" style="padding:0.3rem 0.6rem;font-size:0.75rem;"
             onclick="return confirm('Delete this complaint?')"><i class="fas fa-trash"></i></a>
        </div>
      </div>
      <p style="color:var(--text-primary);margin:0;font-size:0.9rem;"><?= nl2br(htmlspecialchars($c['complaint'])) ?></p>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
