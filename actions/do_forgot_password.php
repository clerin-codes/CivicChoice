<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// POST handler: Forgot password — generate OTP and send email
session_start();
require_once '../config/db.php';

$email = trim($_POST['email'] ?? '');
$redirect = '/civicChoice/forgot_password.php';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: $redirect?error=" . urlencode('Please enter a valid email address.'));
    exit;
}

// Look up user by email
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    // Generate cryptographically safe 6-digit OTP
    $otp     = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    // Remove any old tokens for this user then insert a fresh one
    $pdo->prepare('DELETE FROM otp_tokens WHERE user_id = ?')->execute([$user['id']]);
    $stmt = $pdo->prepare(
        'INSERT INTO otp_tokens (user_id, token, expires_at, used) VALUES (?, ?, ?, 0)'
    );
    $stmt->execute([$user['id'], $otp, $expires]);

    // Send email
    // NOTE: On XAMPP, configure php.ini SMTP settings for real delivery.
    // For local testing the OTP is stored in the DB and can be retrieved via phpMyAdmin.
    $subject = 'CivicChoice — Password Reset Code';
    $message = "Your CivicChoice password reset code is: $otp\n\n"
             . "This code expires in 15 minutes.\n"
             . "If you didn't request this, please ignore this email.";
    $headers = 'From: noreply@civicchoice.lk';

    @mail($email, $subject, $message, $headers);

    $_SESSION['reset_email'] = $email;
    header('Location: /civicChoice/verify_otp.php');
} else {
    // Don't reveal whether the email exists — show same success message
    $_SESSION['reset_email'] = $email; // will fail at OTP verification, not here
    header('Location: /civicChoice/verify_otp.php');
}
exit;
