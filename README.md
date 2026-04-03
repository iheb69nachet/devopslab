# DevSecOps Lab — SQL Injection & Husky Pre-Commit Hooks

A hands-on lab for teaching how to identify, exploit, and prevent SQL injection in PHP, and how to enforce security checks automatically using Husky pre-commit hooks.

---

## Architecture

```
localhost:8080  ──▶  lab-vulnerable/   (intentionally broken PHP app)
localhost:8081  ──▶  lab-secure/       (fixed PHP app — PDO + prepared statements)
                         │
                    MySQL 8.0 (shared database, port 3306)
```

Both apps hit the same database. The only difference is the PHP code.

---

## Prerequisites

| Tool         | Version  | Install               |
|--------------|----------|-----------------------|
| Docker       | ≥ 24     | https://docker.com    |
| Node.js      | ≥ 18     | https://nodejs.org    |
| Git          | ≥ 2.40   | pre-installed on macOS |

---

## Quick Start

```bash
# 1. Start the Docker environment
docker compose up -d --build

# 2. Wait ~15s for MySQL to initialize, then open:
#    http://localhost:8080  ← Vulnerable app
#    http://localhost:8081  ← Secure app

# 3. Install Husky (for the pre-commit hook exercises)
npm install

# 4. Initialize a git repo and make scripts executable
git init
git checkout -b develop
chmod +x scripts/check-sqli.sh scripts/check-secrets.sh
```

---

## Lab Structure

```
devops/
├── docker-compose.yml          # Spins up PHP (×2) + MySQL
├── docker/
│   ├── php/Dockerfile          # php:8.2-apache + PDO + mysqli
│   └── mysql/init.sql          # Seed data: users, credit_cards tables
│
├── lab-vulnerable/             # PART 1 — Vulnerable PHP app (port 8080)
│   ├── login.php               #   Auth bypass via SQL injection
│   ├── search.php              #   UNION-based data exfiltration
│   ├── profile.php             #   UPDATE injection / privilege escalation
│   └── includes/
│       ├── db.php              #   Hardcoded credentials, plain mysqli
│       └── header.php
│
├── lab-secure/                 # PART 2 — Secure PHP app (port 8081)
│   ├── login.php               #   PDO prepared statement + password_verify()
│   ├── search.php              #   Named placeholder + htmlspecialchars()
│   ├── profile.php             #   (int) cast + filter_var + prepared stmt
│   └── includes/
│       ├── db.php              #   PDO + getenv() + EMULATE_PREPARES=false
│       └── header.php
│
├── package.json                # PART 3 — Husky v9 + lint-staged
├── .husky/
│   └── pre-commit              #   Blocks: main commits, .env, SQL injection, secrets
├── scripts/
│   ├── check-sqli.sh           #   Grep-based SQL injection detector
│   └── check-secrets.sh        #   Hardcoded credential detector
├── .semgrep/
│   └── php-sqli.yml            #   Optional: AST-level semgrep rules
│
└── exercises/
    ├── 01-explore-vulnerable.md   # Attack the vulnerable app
    ├── 02-fix-the-code.md         # Understand and verify the fix
    ├── 03-setup-husky.md          # Wire pre-commit security hooks
    ├── 04-trigger-the-hooks.md    # Make the hooks fire intentionally
    └── 05-capstone.md             # End-to-end scenario
```

---

## Exercises

| # | Title                       | Key skill                             |
|---|-----------------------------|---------------------------------------|
| 1 | Explore the Vulnerable App  | Auth bypass, UNION injection, UPDATE injection |
| 2 | Understand & Verify the Fix | PDO vs mysqli, EMULATE_PREPARES, bcrypt |
| 3 | Configure Husky             | npm install, git init, hook wiring    |
| 4 | Trigger the Hooks           | Intentional failures, .env, main branch |
| 5 | Capstone                    | Full dev → hook → fix → commit cycle  |

---

## Key Concepts

### Why prepared statements work

```
Vulnerable:  PHP → MySQL: "SELECT * FROM users WHERE username = '' OR '1'='1'"
                                                      ─────────────────────────
                                                       code and data mixed

Secure:      PHP → MySQL: COM_STMT_PREPARE "SELECT * FROM users WHERE username = ?"
             PHP → MySQL: COM_STMT_EXECUTE [value: "' OR '1'='1"]
                                                    ────────────
                                                    treated as data, never parsed as SQL
```

### Why `ATTR_EMULATE_PREPARES = false` matters

With emulation ON, PHP builds the final SQL string internally (still potentially vulnerable).
With emulation OFF, MySQL receives the query and parameters as **separate TCP packets** — the database itself performs binding.

### Husky hook flow

```
git commit
    │
    ▼
.husky/pre-commit
    ├── 1. Branch ≠ main?         → else exit 1
    ├── 2. .env not staged?       → else exit 1
    └── 3. npx lint-staged
              └── for each staged .php:
                    ├── check-sqli.sh   → grep for injection patterns
                    └── check-secrets.sh → grep for hardcoded secrets
                          │
                          ▼
                    exit 1 → commit blocked
                    exit 0 → commit proceeds
```

---

## Useful Commands

```bash
# Rebuild after code changes
docker compose up -d --build

# Reset the database to initial state
docker compose down -v && docker compose up -d

# Test a hook script manually
bash scripts/check-sqli.sh lab-vulnerable/login.php

# View MySQL logs
docker compose exec mysql tail -f /var/log/mysql/error.log

# Connect to MySQL directly
docker compose exec mysql mysql -ulabuser -plabpass labdb
```

---

## Test Credentials

| Username | Password    | Role  |
|----------|-------------|-------|
| admin    | password123 | admin |
| alice    | password123 | user  |
| bob      | password123 | user  |
