<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<nav class="navbar-dark-custom" style="display:flex;align-items:center;justify-content:space-between;padding:0.6rem 1.5rem;position:sticky;top:0;z-index:1000;">
  <div style="display:flex;align-items:center;gap:1.5rem;">
    <a href="index.php" class="navbar-brand-custom">
      <div style="width:32px;height:32px;background:linear-gradient(135deg,#3fb950,#43c6ac);border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <i class="fas fa-chalkboard-teacher" style="color:#fff;font-size:0.85rem;"></i>
      </div>
      <span style="font-size:1rem;">Teacher Portal</span>
    </a>
    <div style="display:flex;gap:0.25rem;">
      <a href="index.php"           class="nav-link-custom <?= $current_page=='index.php'          ?'active':'' ?>"><i class="fas fa-home"></i> Dashboard</a>
      <a href="class-details.php"   class="nav-link-custom <?= $current_page=='class-details.php'  ?'active':'' ?>"><i class="fas fa-chalkboard"></i> My Class</a>
      <a href="attendance.php"      class="nav-link-custom <?= $current_page=='attendance.php'      ?'active':'' ?>"><i class="fas fa-calendar-check"></i> Attendance</a>
      <a href="marks.php"           class="nav-link-custom <?= $current_page=='marks.php'           ?'active':'' ?>"><i class="fas fa-chart-bar"></i> Marks</a>
      <a href="profile.php"         class="nav-link-custom <?= $current_page=='profile.php'         ?'active':'' ?>"><i class="fas fa-user"></i> Profile</a>
    </div>
  </div>
  <div style="display:flex;align-items:center;gap:0.75rem;">
    <div class="avatar-circle" style="width:32px;height:32px;font-size:0.85rem;background:linear-gradient(135deg,#3fb950,#43c6ac);">
      <?= strtoupper(substr($_SESSION['user_name'] ?? 'T', 0, 1)) ?>
    </div>
    <a href="../logout.php" class="nav-link-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>
