<?php
// ============================================================
// SECURE CODE
// Fix 1: Credentials loaded from environment variables only
// Fix 2: PDO with ATTR_EMULATE_PREPARES = false
//         → parameterization happens at MySQL wire-protocol level,
//           NOT in PHP string interpolation. This is the critical detail.
// Fix 3: ERRMODE_EXCEPTION with error_log() — never expose DB errors
// ============================================================
$dsn = sprintf(
    "mysql:host=%s;dbname=%s;charset=utf8mb4",
    getenv('DB_HOST'),
    getenv('DB_NAME')
);

try {
    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,  // <-- forces real prepared statements
    ]);
} catch (PDOException $e) {
    error_log('DB connection error: ' . $e->getMessage());
    die("A database error occurred. Please try again later.");
}
