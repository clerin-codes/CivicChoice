<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Login';
$pageCSS   = 'auth';
session_start();

// Already logged in → redirect
if (isset($_SESSION['user_id'])) {
    header('Location: /civicChoice/index.php');
    exit;
}

$error   = htmlspecialchars($_GET['error']   ?? '');
$success = htmlspecialchars($_GET['success'] ?? '');
$reset   = isset($_GET['reset']) && $_GET['reset'] === 'success';

// Map error codes to friendly messages
$errorMessages = [
    'missing'  => 'Please enter your email and password.',
    'invalid'  => 'Invalid email or password. Please try again.',
];
$errorText = $errorMessages[$error] ?? ($error ?: '');

include 'includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <h1>&#128274; Welcome Back</h1>
    <p class="auth-subtitle">Log in to vote on local culture</p>

    <?php if ($errorText): ?>
      <div class="alert alert-error"><?= htmlspecialchars($errorText) ?></div>
    <?php endif; ?>

    <?php if ($reset): ?>
      <div class="alert alert-success">Password reset successful! Please log in with your new password.</div>
    <?php endif; ?>

    <form method="POST" action="/civicChoice/actions/do_login.php" novalidate>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com"
               required autocomplete="email">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Your password"
               required autocomplete="current-password">
      </div>

      <div style="text-align: right; margin-top: -0.5rem; margin-bottom: 1.25rem;">
        <a href="/civicChoice/forgot_password.php" style="font-size: 0.9rem; color: #6b7280;">
          Forgot password?
        </a>
      </div>

      <button type="submit" class="btn-primary" style="width: 100%; text-align: center;">
        Log In &#128205;
      </button>
    </form>

    <div class="form-footer">
      New here? <a href="/civicChoice/register.php">Create an account</a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
