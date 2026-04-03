<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lab App — VULNERABLE</title>
  <style>
    body { font-family: monospace; max-width: 700px; margin: 40px auto; background: #1a1a1a; color: #eee; }
    h1   { color: #ff4444; }
    h2   { color: #ffaa00; }
    a    { color: #66aaff; }
    nav  { margin-bottom: 20px; }
    nav a { margin-right: 15px; }
    input, button { padding: 6px 10px; margin: 4px 0; }
    .banner { background: #ff4444; color: #fff; padding: 8px 14px; border-radius: 4px; margin-bottom: 20px; }
    .result { background: #2a2a2a; padding: 10px; border-left: 3px solid #ff4444; margin: 6px 0; }
    .error  { color: #ff4444; }
  </style>
</head>
<body>
  <div class="banner">⚠ VULNERABLE APP — localhost:8080 — FOR LAB USE ONLY</div>
  <nav>
    <a href="/login.php">Login</a>
    <a href="/search.php">Search Users</a>
    <a href="/profile.php">Update Profile</a>
  </nav>
