<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<nav class="navbar-dark-custom" style="display:flex;align-items:center;justify-content:space-between;padding:0.6rem 1.5rem;position:sticky;top:0;z-index:1000;">
  <div style="display:flex;align-items:center;gap:1.5rem;">
    <a href="index.php" class="navbar-brand-custom">
      <div style="width:32px;height:32px;background:linear-gradient(135deg,#6c63ff,#43c6ac);border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <i class="fas fa-graduation-cap" style="color:#fff;font-size:0.85rem;"></i>
      </div>
      <span style="font-size:1rem;"><?= htmlspecialchars($_SESSION['school_name'] ?? 'Admin') ?></span>
    </a>
    <div style="display:flex;gap:0.25rem;flex-wrap:wrap;" id="navLinks">
      <a href="index.php"    class="nav-link-custom <?= $current_page=='index.php'   ?'active':'' ?>"><i class="fas fa-home"></i> Dashboard</a>
      <a href="class.php"    class="nav-link-custom <?= $current_page=='class.php'   ?'active':'' ?>"><i class="fas fa-chalkboard"></i> Classes</a>
      <a href="subject.php"  class="nav-link-custom <?= $current_page=='subject.php' ?'active':'' ?>"><i class="fas fa-book"></i> Subjects</a>
      <a href="student.php"  class="nav-link-custom <?= $current_page=='student.php' ?'active':'' ?>"><i class="fas fa-user-graduate"></i> Students</a>
      <a href="teacher.php"  class="nav-link-custom <?= $current_page=='teacher.php' ?'active':'' ?>"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
      <a href="notice.php"   class="nav-link-custom <?= $current_page=='notice.php'  ?'active':'' ?>"><i class="fas fa-bell"></i> Notices</a>
      <a href="complaint.php" class="nav-link-custom <?= $current_page=='complaint.php' ?'active':'' ?>"><i class="fas fa-comment-alt"></i> Complaints</a>
    </div>
  </div>
  <div style="display:flex;align-items:center;gap:0.75rem;">
    <a href="profile.php" class="nav-link-custom" title="Profile">
      <div class="avatar-circle" style="width:32px;height:32px;font-size:0.85rem;">
        <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
      </div>
    </a>
    <a href="../logout.php" class="nav-link-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>
