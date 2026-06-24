<?php
include "inc/auth.php";
include "../DB_connection.php";
include "data/admin_data.php";
$admin_id  = $_SESSION['user_id'];
$student_id = intval($_GET['id'] ?? 0);
$student   = getStudentById($conn, $student_id, $admin_id);
if (!$student) { header("Location: student.php?error=Student+not+found"); exit; }
$classes = getAllClasses($conn, $admin_id);
$results = getStudentResults($conn, $student_id);
$attendance = getStudentAttendance($conn, $student_id);
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Profile - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head><body>
<?php include "inc/navbar.php"; ?>
<div class="main-content">
  <div class="page-header">
    <div><h1 class="page-title">Student Profile</h1>
    <p class="page-subtitle"><a href="student.php" style="color:var(--text-secondary);">Students</a> / View</p></div>
    <div style="display:flex;gap:0.5rem;">
      <a href="student-edit.php?id=<?= $student_id ?>" class="btn-edit-custom"><i class="fas fa-edit"></i> Edit</a>
      <a href="req/student-delete.php?id=<?= $student_id ?>" class="btn-danger-custom"
         onclick="return confirm('Delete this student?')"><i class="fas fa-trash"></i> Delete</a>
    </div>
  </div>

  <div class="row g-4">
    <!-- Student Info -->
    <div class="col-md-4">
      <div class="card-custom" style="text-align:center;">
        <div class="avatar-circle" style="width:80px;height:80px;font-size:2rem;margin:0 auto 1rem;">
          <?= strtoupper(substr($student['name'],0,1)) ?>
        </div>
        <h3 style="font-family:'Poppins',sans-serif;font-weight:700;"><?= htmlspecialchars($student['name']) ?></h3>
        <div style="color:var(--text-secondary);font-size:0.875rem;margin-bottom:1rem;">Roll #<?= $student['roll_num'] ?></div>
        <div style="text-align:left;border-top:1px solid var(--border);padding-top:1rem;">
          <div style="display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--border);">
            <span style="color:var(--text-secondary);font-size:0.85rem;">Class</span>
            <span style="font-weight:600;"><?= htmlspecialchars($student['class_name'] ?? '-') ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--border);">
            <span style="color:var(--text-secondary);font-size:0.85rem;">Email</span>
            <span style="font-size:0.85rem;"><?= htmlspecialchars($student['email'] ?? '-') ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;padding:0.4rem 0;">
            <span style="color:var(--text-secondary);font-size:0.85rem;">Joined</span>
            <span style="font-size:0.85rem;"><?= date('d M Y', strtotime($student['created_at'])) ?></span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <!-- Exam Results -->
      <div class="card-custom mb-4">
        <h2 class="section-title"><i class="fas fa-chart-bar" style="color:var(--accent);"></i> Exam Results</h2>
        <?php if (empty($results)): ?>
          <div class="empty-state"><i class="fas fa-chart-bar"></i><p>No exam results recorded.</p></div>
        <?php else: ?>
          <?php foreach ($results as $r): ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:0.65rem 0;border-bottom:1px solid var(--border);">
              <div>
                <div style="font-weight:600;"><?= htmlspecialchars($r['sub_name']) ?></div>
                <div style="font-size:0.75rem;color:var(--text-secondary);"><?= htmlspecialchars($r['sub_code']) ?></div>
              </div>
              <div style="text-align:right;">
                <div style="font-size:1.25rem;font-weight:700;color:<?= $r['marks_obtained'] >= 50 ? 'var(--success)' : 'var(--danger)' ?>;">
                  <?= number_format($r['marks_obtained'], 1) ?>
                </div>
                <div style="font-size:0.75rem;color:var(--text-secondary);">marks</div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- Attendance -->
      <div class="card-custom">
        <h2 class="section-title"><i class="fas fa-calendar-check" style="color:var(--primary-light);"></i> Recent Attendance</h2>
        <?php if (empty($attendance)): ?>
          <div class="empty-state"><i class="fas fa-calendar"></i><p>No attendance records.</p></div>
        <?php else: ?>
          <div class="table-wrapper" style="border:none;">
            <table class="table-custom w-100">
              <thead><tr><th>Date</th><th>Subject</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach (array_slice($attendance, 0, 10) as $a): ?>
                <tr>
                  <td><?= date('d M Y', strtotime($a['date'])) ?></td>
                  <td><?= htmlspecialchars($a['sub_name']) ?></td>
                  <td><span class="badge-<?= strtolower($a['status']) ?>"><?= $a['status'] ?></span></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
