#!/bin/bash
# =============================================================================
# check-sqli.sh — DevSecOps Lab
# Detects common SQL injection patterns in staged PHP files.
# Called by lint-staged for every staged .php file.
# Usage: bash scripts/check-sqli.sh <file.php>
# Compatible with macOS BSD grep (uses -E instead of -P).
# =============================================================================

FILE="$1"
FOUND=0

# ── Pattern 1: superglobal directly interpolated inside a SQL string ──────────
if grep -nE '(SELECT|INSERT|UPDATE|DELETE|WHERE|FROM|INTO)[[:space:]].*\$_(GET|POST|REQUEST|COOKIE|SERVER)\[' "$FILE"; then
  echo ""
  echo "  [SQLI] Raw superglobal used inside SQL string → $FILE"
  echo "  Fix  : use a PDO prepared statement with ? or :name placeholder"
  FOUND=1
fi

# ── Pattern 2: mysqli_query used without prepare/bind ────────────────────────
if grep -qE 'mysqli_query[[:space:]]*\(' "$FILE"; then
  if ! grep -qE -- '->prepare[[:space:]]*\(|mysqli_prepare[[:space:]]*\(' "$FILE"; then
    echo ""
    echo "  [SQLI] mysqli_query() used without prepare() → $FILE"
    echo "  Fix  : replace with \$pdo->prepare() / \$stmt->execute([\$param])"
    FOUND=1
  fi
fi

# ── Pattern 3: SQL string built by concatenation with a variable ──────────────
if grep -nE '"(SELECT|INSERT|UPDATE|DELETE)[^"]*"[[:space:]]*\.[[:space:]]*\$' "$FILE"; then
  echo ""
  echo "  [SQLI] SQL string built by concatenation → $FILE"
  echo "  Fix  : use a PDO prepared statement"
  FOUND=1
fi

# ── Pattern 4: superglobal interpolated inside double-quoted SQL string ────────
if grep -nE '"[^"]*\$_(POST|GET|REQUEST)\[[^"]*"' "$FILE"; then
  echo ""
  echo "  [SQLI] Superglobal interpolated inside double-quoted SQL string → $FILE"
  FOUND=1
fi

if [ $FOUND -eq 0 ]; then
  exit 0
else
  echo ""
  echo "  Commit blocked. Fix the SQL injection issues above before committing."
  exit 1
fi
