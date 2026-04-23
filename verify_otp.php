<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Verify OTP';
$pageCSS   = 'auth';
session_start();

if (!isset($_SESSION['reset_email'])) {
    header('Location: /civicChoice/forgot_password.php');
    exit;
}

$error = htmlspecialchars($_GET['error'] ?? '');
$errorMessages = [
    'invalid' => 'The code you entered is incorrect or has expired. Please try again.',
];
$errorText = $errorMessages[$error] ?? ($error ?: '');

$maskedEmail = '';
if (!empty($_SESSION['reset_email'])) {
    $parts = explode('@', $_SESSION['reset_email']);
    $maskedEmail = substr($parts[0], 0, 2) . '***@' . ($parts[1] ?? '');
}

include 'includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card" style="text-align: center;">
    <h1>&#128241; Enter OTP</h1>
    <p class="auth-subtitle">
      We sent a 6-digit code to <strong><?= htmlspecialchars($maskedEmail) ?></strong>.<br>
      Valid for 15 minutes.
    </p>

    <?php if ($errorText): ?>
      <div class="alert alert-error" style="text-align: left;"><?= htmlspecialchars($errorText) ?></div>
    <?php endif; ?>

    <form method="POST" action="/civicChoice/actions/do_verify_otp.php" novalidate
          id="otp-form">

      <!-- Single hidden field that receives the concatenated OTP -->
      <input type="hidden" name="otp" id="otp-hidden">

      <!-- Visual 6-box OTP input -->
      <div class="otp-inputs" id="otp-boxes">
        <?php for ($i = 0; $i < 6; $i++): ?>
          <input type="text" maxlength="1" inputmode="numeric"
                 pattern="[0-9]" aria-label="Digit <?= $i + 1 ?>"
                 class="otp-digit">
        <?php endfor; ?>
      </div>

      <button type="submit" class="btn-primary" style="width: 100%; text-align: center;">
        Verify Code &#10003;
      </button>
    </form>

    <div class="form-footer" style="margin-top: 1.25rem;">
      Wrong email? <a href="/civicChoice/forgot_password.php">Start over</a>
    </div>
  </div>
</div>

<script>
// Auto-advance OTP boxes and populate hidden field on submit
(function () {
  const boxes  = Array.from(document.querySelectorAll('.otp-digit'));
  const hidden = document.getElementById('otp-hidden');
  const form   = document.getElementById('otp-form');

  boxes.forEach((box, i) => {
    box.addEventListener('input', () => {
      // Keep only last digit entered
      box.value = box.value.replace(/\D/g, '').slice(-1);
      if (box.value && i < boxes.length - 1) {
        boxes[i + 1].focus();
      }
    });
    box.addEventListener('keydown', (e) => {
      if (e.key === 'Backspace' && !box.value && i > 0) {
        boxes[i - 1].focus();
      }
    });
  });

  form.addEventListener('submit', () => {
    hidden.value = boxes.map(b => b.value).join('');
  });
})();
</script>

<?php include 'includes/footer.php'; ?>
