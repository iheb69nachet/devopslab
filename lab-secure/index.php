<?php require 'includes/header.php'; ?>
<h1>Secure App</h1>
<p>This application uses <strong>PDO prepared statements</strong> to prevent SQL injection.</p>
<ul>
  <li><a href="/login.php">Login</a> — try the same attack payloads: they fail</li>
  <li><a href="/search.php">Search</a> — UNION injection returns 0 results</li>
  <li><a href="/profile.php">Profile</a> — UPDATE injection is rejected by validation</li>
</ul>
</body></html>
