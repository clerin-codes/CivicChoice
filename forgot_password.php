<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Forgot Password';
$pageCSS   = 'auth';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: /civicChoice/index.php');
    exit;
}

$error   = htmlspecialchars($_GET['error'] ?? '');
$success = htmlspecialchars($_GET['success'] ?? '');

include 'includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <h1>&#128273; Forgot Password</h1>
    <p class="auth-subtitle">Enter your email and we'll send you a reset code</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="/civicChoice/actions/do_forgot_password.php" novalidate>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com"
               required autocomplete="email">
      </div>
      <button type="submit" class="btn-primary" style="width: 100%; text-align: center;">
        Send Reset Code &#128140;
      </button>
    </form>

    <div class="form-footer">
      Remembered it? <a href="/civicChoice/login.php">Back to Login</a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
