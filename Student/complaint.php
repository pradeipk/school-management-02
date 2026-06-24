<?php
include "inc/auth.php";
include "../DB_connection.php";

$student_id = $_SESSION['user_id'];
$admin_id   = $_SESSION['admin_id'];

// Load this student's previous complaints
$stmt = $conn->prepare("SELECT * FROM complaints WHERE student_id=? ORDER BY created_at DESC");
$stmt->execute([$student_id]);
$complaints = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Complaints - Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="fas fa-comment-alt"></i> Complaints</h1>
      <p class="page-subtitle">Submit and view your complaints</p>
    </div>
  </div>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert-custom alert-success-custom">
      <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?>
    </div>
  <?php endif; ?>
  <?php if (isset($_GET['error'])): ?>
    <div class="alert-custom alert-danger-custom">
      <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- Submit Form -->
    <div class="col-md-5">
      <div class="form-card" style="max-width:100%;">
        <h2 class="section-title">
          <i class="fas fa-plus-circle" style="color:var(--primary-light);"></i> New Complaint
        </h2>
        <form method="post" action="req/complaint-add.php">
          <div class="mb-3">
            <label class="form-label-custom">Date</label>
            <input type="date" name="date" class="form-control-custom" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mb-4">
            <label class="form-label-custom">Your Complaint</label>
            <textarea name="complaint" class="form-control-custom" rows="6"
              placeholder="Describe your complaint in detail..."
              style="resize:vertical;" required></textarea>
          </div>
          <button type="submit" class="btn-primary-custom w-100" style="justify-content:center;">
            <i class="fas fa-paper-plane"></i> Submit Complaint
          </button>
        </form>
      </div>
    </div>

    <!-- Previous Complaints -->
    <div class="col-md-7">
      <div class="card-custom" style="height:100%;">
        <h2 class="section-title">
          <i class="fas fa-history" style="color:var(--accent);"></i>
          My Complaints (<?= count($complaints) ?>)
        </h2>
        <?php if (empty($complaints)): ?>
          <div class="empty-state">
            <i class="fas fa-comment-slash"></i>
            <p>You haven't submitted any complaints yet.</p>
          </div>
        <?php else: ?>
          <?php foreach ($complaints as $c): ?>
            <div class="card-custom" style="background:var(--dark-3);border-left:3px solid var(--primary);margin-bottom:0.75rem;padding:1rem;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
                <span style="font-size:0.75rem;color:var(--text-secondary);">
                  <i class="fas fa-calendar-alt"></i>
                  <?= date('d M Y', strtotime($c['date'])) ?>
                </span>
                <span style="font-size:0.7rem;color:var(--text-secondary);">
                  Submitted: <?= date('d M Y H:i', strtotime($c['created_at'])) ?>
                </span>
              </div>
              <p style="color:var(--text-primary);margin:0;font-size:0.9rem;line-height:1.6;">
                <?= nl2br(htmlspecialchars($c['complaint'])) ?>
              </p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
