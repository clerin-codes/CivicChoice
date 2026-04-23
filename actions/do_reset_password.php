<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// POST handler: Reset password
session_start();
require_once '../config/db.php';

// Guard: must have been set by do_verify_otp.php
if (!isset($_SESSION['can_reset'])) {
    header('Location: /civicChoice/login.php');
    exit;
}

$userId  = (int)$_SESSION['can_reset'];
$pass    = $_POST['password']         ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$redirect = '/civicChoice/reset_password.php';

if (strlen($pass) < 8) {
    header("Location: $redirect?error=" . urlencode('Password must be at least 8 characters.'));
    exit;
}
if ($pass !== $confirm) {
    header("Location: $redirect?error=" . urlencode('Passwords do not match.'));
    exit;
}

$hash = password_hash($pass, PASSWORD_BCRYPT);
$stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
$stmt->execute([$hash, $userId]);

// Clean up reset session keys
unset($_SESSION['can_reset'], $_SESSION['reset_email']);

header('Location: /civicChoice/login.php?reset=success');
exit;
