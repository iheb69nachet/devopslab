<?php require 'includes/header.php'; ?>
<h1>Vulnerable App</h1>
<p>This application contains <strong>intentional SQL injection vulnerabilities</strong>.</p>
<ul>
  <li><a href="/login.php">Login</a> — auth bypass via injection</li>
  <li><a href="/search.php">Search</a> — UNION-based data exfiltration</li>
  <li><a href="/profile.php">Profile</a> — UPDATE injection / privilege escalation</li>
</ul>
</body></html>
