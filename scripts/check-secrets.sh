#!/bin/bash
# =============================================================================
# check-secrets.sh — DevSecOps Lab
# Detects hardcoded credentials and secrets in staged PHP files.
# Called by lint-staged for every staged .php file.
# Usage: bash scripts/check-secrets.sh <file.php>
# Compatible with macOS BSD grep (uses -E instead of -P).
# =============================================================================

FILE="$1"
FOUND=0

# ── Hardcoded credentials in mysqli_connect (not from env) ───────────────────
if grep -nE 'mysqli_connect[[:space:]]*\(' "$FILE" | grep -vE 'getenv|\$_ENV'; then
  echo ""
  echo "  [SECRET] Hardcoded credentials in mysqli_connect() → $FILE"
  echo "  Fix    : use getenv('DB_PASS') and set values in docker-compose env"
  FOUND=1
fi

# ── Generic hardcoded password assignment ─────────────────────────────────────
if grep -nE "(password|passwd|pwd)[[:space:]]*=[[:space:]]*'[^']{4,}'" "$FILE" \
   | grep -viE 'password_hash|password_verify|placeholder|example|\$_'; then
  echo ""
  echo "  [SECRET] Possible hardcoded password → $FILE"
  echo "  Fix    : load secrets from environment variables"
  FOUND=1
fi

# ── Stripe live secret key ─────────────────────────────────────────────────────
if grep -nE 'sk_live_[0-9a-zA-Z]{20,}' "$FILE"; then
  echo ""
  echo "  [SECRET] Stripe live secret key detected → $FILE"
  FOUND=1
fi

# ── Generic API key pattern ────────────────────────────────────────────────────
if grep -nE "(api_key|apikey|api_secret|secret_key)[[:space:]]*=[[:space:]]*['\"][a-zA-Z0-9_-]{16,}['\"]" "$FILE"; then
  echo ""
  echo "  [SECRET] Potential hardcoded API key → $FILE"
  FOUND=1
fi

if [ $FOUND -eq 0 ]; then
  exit 0
else
  echo ""
  echo "  Commit blocked. Remove hardcoded secrets before committing."
  exit 1
fi
