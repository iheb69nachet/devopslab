<?php
// ============================================================
// VULNERABLE CODE — FOR EDUCATIONAL PURPOSES ONLY
// Vulnerability: POST params injected into UPDATE query.
// Attack payloads to try:
//   email: x', role='admin' WHERE id=2--
//   email: x', password='hacked' WHERE id=1--
// ============================================================
require 'includes/db.php';
require 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = $_POST['id'];     // VULNERABLE: not cast to int
    $email = $_POST['email'];  // VULNERABLE: raw input

    // VULNERABLE: both variables directly concatenated into UPDATE
    $sql = "UPDATE users SET email = '$email' WHERE id = $id";
    mysqli_query($conn, $sql);
    $message = "<p style='color:#0f0'>Updated (maybe more than you intended…)</p>";
}

// Show current users for reference
$users = [];
$res   = mysqli_query($conn, "SELECT id, username, email, role FROM users");
while ($row = mysqli_fetch_assoc($res)) {
    $users[] = $row;
}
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
  <div class="result">id=<?= $u['id'] ?> | <?= $u['username'] ?> | <?= $u['email'] ?> | role=<?= $u['role'] ?></div>
<?php endforeach; ?>

<details style="margin-top:30px">
  <summary style="color:#ffaa00;cursor:pointer">Hint: UPDATE injection payloads</summary>
  <ul>
    <li>ID: <code>2</code> — Email: <code>x', role='admin' WHERE id=2-- </code></li>
    <li>ID: <code>2</code> — Email: <code>x', password='hacked' WHERE id=1-- </code></li>
  </ul>
</details>

</body></html>
