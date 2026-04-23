<?php
/**
 * CivicChoice — One-time admin password hash generator
 * 
 * HOW TO USE:
 *   1. Open http://localhost/civicChoice/gen_hash.php in your browser
 *   2. Copy the bcrypt hash shown on screen
 *   3. Paste it into phpMyAdmin:
 *      UPDATE users SET password = 'PASTE_HASH_HERE' WHERE email = 'admin@civicChoice.lk';
 *   4. DELETE this file immediately after use!
 * 
 * Change 'your_admin_password' below to your desired admin password.
 */

$password = 'Admin@1234'; // <-- CHANGE THIS before running

$hash = password_hash($password, PASSWORD_BCRYPT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CivicChoice — Password Hash Generator</title>
  <style>
    body { font-family: monospace; background:#1e1e2e; color:#cdd6f4; padding:2rem; }
    .box { background:#313244; padding:1.5rem; border-radius:8px; max-width:700px; }
    .hash { color:#a6e3a1; word-break:break-all; font-size:1rem; margin:1rem 0; }
    .warn { color:#f38ba8; margin-top:1rem; font-size:0.9rem; }
    button { background:#89b4fa; color:#1e1e2e; border:none; padding:0.5rem 1rem;
             border-radius:4px; cursor:pointer; font-family:monospace; }
  </style>
</head>
<body>
  <div class="box">
    <h2>&#128274; Bcrypt Hash Generated</h2>
    <p>Password: <strong><?= htmlspecialchars($password) ?></strong></p>
    <p>Hash:</p>
    <div class="hash" id="hash"><?= htmlspecialchars($hash) ?></div>
    <button onclick="navigator.clipboard.writeText(document.getElementById('hash').textContent)
                      .then(()=>alert('Copied!'))">
      Copy to clipboard
    </button>
    <p>Run this SQL in phpMyAdmin:</p>
    <pre style="background:#45475a; padding:1rem; border-radius:4px; overflow-x:auto;">UPDATE users SET password = '<?= htmlspecialchars($hash) ?>'
WHERE email = 'admin@civicChoice.lk';</pre>
    <p class="warn">&#9888; DELETE this file (gen_hash.php) immediately after use!</p>
  </div>
</body>
</html>
