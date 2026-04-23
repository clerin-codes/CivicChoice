<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Register';
$pageCSS   = 'auth';
session_start();

// Already logged in → redirect
if (isset($_SESSION['user_id'])) {
    header('Location: /civicChoice/index.php');
    exit;
}

require_once 'config/db.php';

// Fetch areas for dropdown
$areas = $pdo->query('SELECT id, name FROM areas ORDER BY name ASC')->fetchAll();

// Error/success messages
$error   = htmlspecialchars($_GET['error'] ?? '');
$success = htmlspecialchars($_GET['success'] ?? '');

include 'includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card" style="max-width: 520px;">
    <h1>&#128221; Join CivicChoice</h1>
    <p class="auth-subtitle">Register to vote on local cultural products</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="/civicChoice/actions/do_register.php" novalidate>

      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="e.g. Priya Sivakumar"
               maxlength="150" required autocomplete="name">
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com"
               maxlength="200" required autocomplete="email">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Min 8 characters"
               minlength="8" required autocomplete="new-password">
        <span class="password-hint">At least 8 characters.</span>
      </div>

      <div class="form-group">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password"
               placeholder="Repeat your password" required autocomplete="new-password">
      </div>

      <div class="form-group">
        <label for="area_id">Your Area</label>
        <select id="area_id" name="area_id" required>
          <option value="">— Select your area —</option>
          <?php foreach ($areas as $area): ?>
            <option value="<?= (int)$area['id'] ?>">
              <?= htmlspecialchars($area['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="interests">Interests <span style="color:#9ca3af;">(optional)</span></label>
        <textarea id="interests" name="interests" rows="3"
                  placeholder="e.g. Art, Live Music, Heritage crafts..."
                  maxlength="1000"></textarea>
      </div>

      <button type="submit" class="btn-primary" style="width:100%; text-align:center;">
        Create Account &#128640;
      </button>
    </form>

    <div class="form-footer">
      Already have an account? <a href="/civicChoice/login.php">Log in</a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
