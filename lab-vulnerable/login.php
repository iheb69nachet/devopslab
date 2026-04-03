<?php
// ============================================================
// VULNERABLE CODE — FOR EDUCATIONAL PURPOSES ONLY
// Vulnerability: user input is concatenated directly into SQL.
// Attack payloads to try:
//   username: ' OR '1'='1         (bypass auth completely)
//   username: admin'--             (login as admin, ignore password)
//   username: ' OR 1=1 LIMIT 1--  (first row)
// ============================================================
require 'includes/db.php';
require 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];  // VULNERABLE: raw user input
    $password = $_POST['password'];  // VULNERABLE: raw user input

    // VULNERABLE: string concatenation builds the SQL query
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

    // Uncomment to see the injected query in the browser:
    // echo "<pre>DEBUG SQL: $sql</pre>";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        // VULNERABLE: XSS — output not escaped
        $message = "<h2>Welcome, " . $user['username'] . "! (role: " . $user['role'] . ")</h2>";
    } else {
        $message = "<p class='error'>Invalid credentials.</p>";
    }
}
?>

<h1>Login</h1>

<?= $message ?>

<form method="POST" action="/login.php">
  <label>Username:<br><input type="text" name="username" autofocus></label><br>
  <label>Password:<br><input type="text" name="password"></label><br>
  <button type="submit">Log in</button>
</form>

<details style="margin-top:30px">
  <summary style="color:#ffaa00;cursor:pointer">Hint: attack payloads</summary>
  <ul>
    <li>Username: <code>' OR '1'='1</code> — Password: <code>anything</code></li>
    <li>Username: <code>admin'--</code> — Password: <code>wrong</code></li>
    <li>Username: <code>' OR 1=1 LIMIT 1 --</code> — Password: <code>anything</code></li>
  </ul>
</details>

</body></html>
