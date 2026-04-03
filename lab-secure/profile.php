<?php
// ============================================================
// SECURE CODE
// Fix 1: (int) cast on ID — eliminates injection without prepared stmt
// Fix 2: filter_var email validation before touching the DB
// Fix 3: PDO prepared statement for the UPDATE
// ============================================================
require 'includes/db.php';
require 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int) ($_POST['id'] ?? 0);    // SECURE: cast eliminates any SQL in the ID
    $email = trim($_POST['email'] ?? '');

    if ($id <= 0) {
        $message = "<p class='error'>Invalid user ID.</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<p class='error'>Invalid email address format.</p>";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
        $stmt->execute([$email, $id]);
        $message = "<p style='color:#0f0'>Email updated successfully.</p>";
    }
}

$users = $pdo->query("SELECT id, username, email, role FROM users")->fetchAll();
?>

<h1>Update Profile Email</h1>

<?= $message ?>

<form method="POST" action="/profile.php">
  <label>User ID:<br><input type="text" name="id" value="2"></label><br>
  <label>New Email:<br><input type="text" name="email" value=""></label><br>
  <button type="submit">Update</button>
</form>

<h2>Current Users (live from DB)</h2>
<?php foreach ($users as $u): ?>
  <div class="result">
    id=<?= (int)$u['id'] ?> |
    <?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?> |
    <?= htmlspecialchars($u['email'],    ENT_QUOTES, 'UTF-8') ?> |
    role=<?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endforeach; ?>

<details style="margin-top:30px">
  <summary style="color:#aaffaa;cursor:pointer">Try the UPDATE injection payload — it should fail</summary>
  <ul>
    <li>Email: <code>x', role='admin' WHERE id=2-- </code> → rejected by email validation</li>
  </ul>
</details>

</body></html>
