<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Reset Password';
$pageCSS   = 'auth';
session_start();

// Guard: must have gone through OTP verification
if (!isset($_SESSION['can_reset'])) {
    header('Location: /civicChoice/login.php');
    exit;
}

$error = htmlspecialchars($_GET['error'] ?? '');

include 'includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <h1>&#128274; New Password</h1>
    <p class="auth-subtitle">Choose a strong new password for your account</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="/civicChoice/actions/do_reset_password.php" novalidate>
      <div class="form-group">
        <label for="password">New Password</label>
        <input type="password" id="password" name="password"
               placeholder="Min 8 characters" minlength="8"
               required autocomplete="new-password">
        <span class="password-hint">At least 8 characters.</span>
      </div>

      <div class="form-group">
        <label for="confirm_password">Confirm New Password</label>
        <input type="password" id="confirm_password" name="confirm_password"
               placeholder="Repeat your new password" required autocomplete="new-password">
      </div>

      <button type="submit" class="btn-primary" style="width: 100%; text-align: center;">
        Reset Password &#128274;
      </button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
