<?php
// ============================================================
// VULNERABLE CODE — FOR EDUCATIONAL PURPOSES ONLY
// Issue 1: Credentials are hardcoded (not loaded from env)
// Issue 2: Plain mysqli — no PDO, no prepared statements
// ============================================================
$conn = mysqli_connect("mysql", "labuser", "labpass", "labdb");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
