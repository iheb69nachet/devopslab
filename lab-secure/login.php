<?php
// ============================================================
// SECURE CODE
// Fix 1: PDO prepared statement — user input never touches SQL string
// Fix 2: password_verify() against bcrypt hash (not plaintext compare)
// Fix 3: htmlspecialchars() on all output (XSS prevention)
// ============================================================
require 'includes/db.php';
require 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // SECURE: ? placeholder — user input is bound as a parameter, not embedded in SQL
    $stmt = $pdo->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // SECURE: constant-time bcrypt comparison
    if ($user && password_verify($password, $user['password_hash'])) {
        $safe_name = htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8');
        $safe_role = htmlspecialchars($user['role'],     ENT_QUOTES, 'UTF-8');
        $message   = "<h2>Welcome, {$safe_name}! (role: {$safe_role})</h2>";
    } else {
        $message = "<p class='error'>Invalid credentials.</p>";
    }
}
?>

<h1>Login</h1>

<?= $message ?>

<form method="POST" action="/login.php">
  <label>Username:<br><input type="text" name="username" autofocus></label><br>
  <label>Password:<br><input type="password" name="password"></label><br>
  <button type="submit">Log in</button>
</form>

<p style="color:#aaa;font-size:0.85em">Test credentials: admin / password123</p>

<details style="margin-top:30px">
  <summary style="color:#aaffaa;cursor:pointer">Try the same attack payloads — they should fail</summary>
  <ul>
    <li>Username: <code>' OR '1'='1</code> → <em>Invalid credentials</em></li>
    <li>Username: <code>admin'--</code> → <em>Invalid credentials</em></li>
  </ul>
</details>

</body></html>
