<?php
// ============================================================
// VULNERABLE CODE — FOR EDUCATIONAL PURPOSES ONLY
// Vulnerability: GET parameter injected directly into SQL LIKE.
// Attack payloads to try:
//   ?q=%' UNION SELECT 1,number,expiry FROM credit_cards--
//   ?q=%' UNION SELECT table_name,2,3 FROM information_schema.tables--
//   ?q=%' AND 1=2 UNION SELECT 1,password,role FROM users--
// ============================================================
require 'includes/db.php';
require 'includes/header.php';

$results = [];
$ran     = false;

if (isset($_GET['q'])) {
    $ran = true;
    $q   = $_GET['q'];  // VULNERABLE: raw GET input

    // VULNERABLE: $q interpolated directly into SQL string
    $sql    = "SELECT id, username, email FROM users WHERE username LIKE '%$q%'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $results[] = $row;
        }
    }
}
?>

<h1>Search Users</h1>

<form method="GET" action="/search.php">
  <input type="text" name="q" value="<?= isset($_GET['q']) ? $_GET['q'] : '' ?>" placeholder="username…">
  <button type="submit">Search</button>
</form>

<?php if ($ran): ?>
  <p><?= count($results) ?> result(s) for: <code><?= $_GET['q'] ?></code></p>
  <?php foreach ($results as $row): ?>
    <div class="result">
      id=<?= $row['id'] ?> | <?= $row['username'] ?> | <?= isset($row['email']) ? $row['email'] : '' ?>
      <?php if (isset($row['number'])): ?>
        | <strong style="color:#ff4444">CARD: <?= $row['number'] ?> exp <?= $row['expiry'] ?></strong>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<details style="margin-top:30px">
  <summary style="color:#ffaa00;cursor:pointer">Hint: UNION attack payloads</summary>
  <ul>
    <li><code>?q=%' UNION SELECT 1,number,expiry FROM credit_cards-- </code></li>
    <li><code>?q=%' UNION SELECT 1,password,role FROM users-- </code></li>
    <li><code>?q=%' UNION SELECT table_name,2,3 FROM information_schema.tables-- </code></li>
  </ul>
</details>

</body></html>
