<?php
// ============================================================
// SECURE CODE
// Fix 1: Named PDO placeholder — wildcards added in PHP, not by user
// Fix 2: htmlspecialchars() on every echoed value (XSS prevention)
// Fix 3: Only SELECT 3 specific columns — no * wildcard
// ============================================================
require 'includes/db.php';
require 'includes/header.php';

$results = [];
$ran     = false;

if (isset($_GET['q'])) {
    $ran = true;
    $q   = trim($_GET['q'] ?? '');

    // SECURE: user input goes into a parameter, % wildcards are added here in PHP
    $stmt = $pdo->prepare("SELECT id, username, email FROM users WHERE username LIKE :search");
    $stmt->execute([':search' => '%' . $q . '%']);
    $results = $stmt->fetchAll();
}

$safe_q = htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<h1>Search Users</h1>

<form method="GET" action="/search.php">
  <input type="text" name="q" value="<?= $safe_q ?>" placeholder="username…">
  <button type="submit">Search</button>
</form>

<?php if ($ran): ?>
  <p><?= count($results) ?> result(s) for: <code><?= $safe_q ?></code></p>
  <?php foreach ($results as $row): ?>
    <div class="result">
      id=<?= (int)$row['id'] ?> |
      <?= htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') ?> |
      <?= htmlspecialchars($row['email'],    ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<details style="margin-top:30px">
  <summary style="color:#aaffaa;cursor:pointer">Try the UNION payload — it should fail</summary>
  <ul>
    <li><code>?q=%' UNION SELECT 1,number,expiry FROM credit_cards-- </code> → 0 results</li>
  </ul>
</details>

</body></html>
