<?php
session_start();
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'Admin')   { header("Location: admin/index.php"); exit; }
    if ($_SESSION['role'] === 'Teacher') { header("Location: Teacher/index.php"); exit; }
    if ($_SESSION['role'] === 'Student') { header("Location: Student/index.php"); exit; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Login to the School Management System as Admin, Teacher, or Student.">
  <title>Login - School Management System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-login">
  <div class="login-container" style="position:relative;z-index:1;">
    <div style="width:100%;max-width:440px;">

      <!-- Back to home -->
      <div style="margin-bottom:1.5rem;">
        <a href="index.php" class="nav-link-custom" style="display:inline-flex;align-items:center;gap:0.4rem;">
          <i class="fas fa-arrow-left"></i> Back to Home
        </a>
      </div>

      <div class="login-card">
        <!-- Logo / Brand -->
        <div style="text-align:center;margin-bottom:2rem;">
          <div style="width:64px;height:64px;background:linear-gradient(135deg,#6c63ff,#43c6ac);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <i class="fas fa-graduation-cap" style="color:#fff;font-size:1.75rem;"></i>
          </div>
          <h1 class="login-title">Welcome Back</h1>
          <p class="login-subtitle">Sign in to access your portal</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
          <div class="alert-custom alert-danger-custom">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($_GET['error']) ?>
          </div>
        <?php endif; ?>

        <form method="post" action="req/login.php" id="loginForm">
          <!-- Role selector tabs -->
          <div style="display:flex;gap:0.5rem;background:var(--dark-3);border-radius:10px;padding:4px;margin-bottom:1.5rem;">
            <label style="flex:1;text-align:center;cursor:pointer;">
              <input type="radio" name="role" value="Admin" style="display:none;" id="roleAdmin">
              <div class="role-tab" data-role="Admin">
                <i class="fas fa-user-shield"></i><br>
                <span>Admin</span>
              </div>
            </label>
            <label style="flex:1;text-align:center;cursor:pointer;">
              <input type="radio" name="role" value="Teacher" style="display:none;" id="roleTeacher">
              <div class="role-tab" data-role="Teacher">
                <i class="fas fa-chalkboard-teacher"></i><br>
                <span>Teacher</span>
              </div>
            </label>
            <label style="flex:1;text-align:center;cursor:pointer;">
              <input type="radio" name="role" value="Student" style="display:none;" id="roleStudent" checked>
              <div class="role-tab role-tab-active" data-role="Student">
                <i class="fas fa-user-graduate"></i><br>
                <span>Student</span>
              </div>
            </label>
          </div>

          <!-- Admin / Teacher fields -->
          <div id="emailFields">
            <div class="mb-3">
              <label class="form-label-custom">Email Address</label>
              <div style="position:relative;">
                <i class="fas fa-envelope" style="position:absolute;left:0.9rem;top:50%;transform:translateY(-50%);color:var(--text-secondary);font-size:0.875rem;"></i>
                <input type="email" name="email" id="emailInput" class="form-control-custom" placeholder="email@school.com" style="padding-left:2.5rem;">
              </div>
            </div>
          </div>

          <!-- Student fields -->
          <div id="studentFields" style="display:none;">
            <div class="mb-3">
              <label class="form-label-custom">Full Name</label>
              <div style="position:relative;">
                <i class="fas fa-user" style="position:absolute;left:0.9rem;top:50%;transform:translateY(-50%);color:var(--text-secondary);font-size:0.875rem;"></i>
                <input type="text" name="student_name" id="studentNameInput" class="form-control-custom" placeholder="Your full name" style="padding-left:2.5rem;">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label-custom">Roll Number</label>
              <div style="position:relative;">
                <i class="fas fa-id-badge" style="position:absolute;left:0.9rem;top:50%;transform:translateY(-50%);color:var(--text-secondary);font-size:0.875rem;"></i>
                <input type="number" name="roll_num" id="rollNumInput" class="form-control-custom" placeholder="Your roll number" style="padding-left:2.5rem;">
              </div>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label-custom">Password</label>
            <div style="position:relative;">
              <i class="fas fa-lock" style="position:absolute;left:0.9rem;top:50%;transform:translateY(-50%);color:var(--text-secondary);font-size:0.875rem;"></i>
              <input type="password" name="password" class="form-control-custom" placeholder="••••••••" style="padding-left:2.5rem;" required>
            </div>
          </div>

          <button type="submit" class="btn-primary-custom w-100" style="justify-content:center;padding:0.75rem;font-size:0.95rem;">
            <i class="fas fa-sign-in-alt"></i> Sign In
          </button>
        </form>

        <div style="text-align:center;margin-top:1.25rem;">
          <a href="admin/register.php" style="color:var(--text-secondary);font-size:0.8rem;text-decoration:none;">
            New school? <span style="color:var(--primary-light);">Register Admin →</span>
          </a>
        </div>
      </div>

      <div class="footer-text">
        &copy; <?= date('Y') ?> School Management System
      </div>
    </div>
  </div>

  <style>
    .role-tab {
      padding: 0.5rem 0.25rem;
      border-radius: 8px;
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--text-secondary);
      transition: all 0.2s ease;
    }
    .role-tab i { font-size: 1.1rem; margin-bottom: 0.2rem; }
    .role-tab-active {
      background: var(--primary);
      color: #fff;
    }
  </style>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const radios = document.querySelectorAll('input[name="role"]');
    const tabs   = document.querySelectorAll('.role-tab');
    const emailFields   = document.getElementById('emailFields');
    const studentFields = document.getElementById('studentFields');
    const emailInput    = document.getElementById('emailInput');
    const studentName   = document.getElementById('studentNameInput');
    const rollNum       = document.getElementById('rollNumInput');

    // Set default selected
    document.getElementById('roleStudent').checked = true;
    emailFields.style.display = 'none';
    studentFields.style.display = 'block';
    emailInput.removeAttribute('required');
    studentName.setAttribute('required', '');
    rollNum.setAttribute('required', '');

    radios.forEach(radio => {
      radio.addEventListener('change', () => {
        tabs.forEach(t => t.classList.remove('role-tab-active'));
        document.querySelector(`.role-tab[data-role="${radio.value}"]`).classList.add('role-tab-active');

        if (radio.value === 'Student') {
          emailFields.style.display = 'none';
          studentFields.style.display = 'block';
          emailInput.removeAttribute('required');
          studentName.setAttribute('required', '');
          rollNum.setAttribute('required', '');
        } else {
          emailFields.style.display = 'block';
          studentFields.style.display = 'none';
          emailInput.setAttribute('required', '');
          studentName.removeAttribute('required');
          rollNum.removeAttribute('required');
        }
      });
    });

    // Click on tab labels
    document.querySelectorAll('label').forEach(lbl => {
      lbl.addEventListener('click', () => {
        const radio = lbl.querySelector('input[type="radio"]');
        if (radio) {
          radio.checked = true;
          radio.dispatchEvent(new Event('change'));
        }
      });
    });
  </script>
</body>
</html>
