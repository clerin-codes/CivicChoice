<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// POST handler: Vote (YES or NO) — returns JSON
session_start();
header('Content-Type: application/json; charset=utf-8');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

require_once '../config/db.php';

$userId    = (int)$_SESSION['user_id'];
$productId = (int)($_POST['product_id'] ?? 0);
$vote      = $_POST['vote'] ?? '';

// Validate inputs
if (!$productId || !in_array($vote, ['yes', 'no'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
    exit;
}

// Verify product exists
$pCheck = $pdo->prepare('SELECT id FROM products WHERE id = ?');
$pCheck->execute([$productId]);
if (!$pCheck->fetch()) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit;
}

// Insert or update vote (one vote per user per product)
$stmt = $pdo->prepare(
    'INSERT INTO votes (user_id, product_id, vote) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE vote = VALUES(vote)'
);
$stmt->execute([$userId, $productId, $vote]);

// Fetch updated counts
$countStmt = $pdo->prepare(
    'SELECT SUM(CASE WHEN vote=\'yes\' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN vote=\'no\'  THEN 1 ELSE 0 END) AS no_count
     FROM votes WHERE product_id = ?'
);
$countStmt->execute([$productId]);
$counts = $countStmt->fetch();

echo json_encode([
    'success'   => true,
    'yes_count' => (int)($counts['yes_count'] ?? 0),
    'no_count'  => (int)($counts['no_count']  ?? 0),
    'user_vote' => $vote,
]);
exit;
