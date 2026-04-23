<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// POST handler: Verify OTP
session_start();
require_once '../config/db.php';

$email = $_SESSION['reset_email'] ?? null;
$otp   = trim($_POST['otp'] ?? '');

if (!$email || !$otp) {
    header('Location: /civicChoice/forgot_password.php');
    exit;
}

// OTP must be exactly 6 digits
if (!preg_match('/^\d{6}$/', $otp)) {
    header('Location: /civicChoice/verify_otp.php?error=invalid');
    exit;
}

// Validate OTP: join users to get user matching email, token must match, not used, not expired
$stmt = $pdo->prepare(
    'SELECT ot.id, ot.user_id
       FROM otp_tokens ot
       JOIN users u ON u.id = ot.user_id
      WHERE u.email = ?
        AND ot.token = ?
        AND ot.used = 0
        AND ot.expires_at > NOW()
      LIMIT 1'
);
$stmt->execute([$email, $otp]);
$token = $stmt->fetch();

if ($token) {
    // Mark token as used to prevent replay
    $pdo->prepare('UPDATE otp_tokens SET used = 1 WHERE id = ?')->execute([$token['id']]);

    $_SESSION['can_reset'] = (int)$token['user_id'];
    unset($_SESSION['reset_email']); // Clean up
    header('Location: /civicChoice/reset_password.php');
} else {
    header('Location: /civicChoice/verify_otp.php?error=invalid');
}
exit;
