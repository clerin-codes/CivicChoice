<?php
// PROJECT: CivicChoice | Include at the top of any page that requires login
if (!isset($_SESSION['user_id'])) {
    $next = urlencode($_SERVER['REQUEST_URI'] ?? '');
    header('Location: /civicChoice/login.php' . ($next ? '?next=' . $next : ''));
    exit;
}
