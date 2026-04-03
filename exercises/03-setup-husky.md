# Exercise 03 — Configure Husky Pre-Commit Security Hooks

**Goal:** Wire automated security scanning into git so every developer's commit is checked.

---

## Step 1 — Initialize the git repo

```bash
cd ~/Desktop/devops
git init
git checkout -b develop     # Husky hook blocks direct commits to main/master
```

---

## Step 2 — Install Husky and lint-staged

```bash
npm install
```

This installs `husky` and `lint-staged` (see `package.json`).
The `"prepare": "husky"` script runs automatically and creates `.husky/_/husky.sh`.

Verify:
```bash
ls .husky/
# Should show: _/  pre-commit
cat .husky/pre-commit
```

---

## Step 3 — Make scripts executable

```bash
chmod +x scripts/check-sqli.sh scripts/check-secrets.sh
```

---

## Step 4 — Test the scripts manually

```bash
# Should exit 1 and print warnings
bash scripts/check-sqli.sh lab-vulnerable/login.php

# Should exit 1 for hardcoded credentials
bash scripts/check-secrets.sh lab-vulnerable/includes/db.php

# Should exit 0 (clean)
bash scripts/check-sqli.sh lab-secure/login.php
bash scripts/check-secrets.sh lab-secure/includes/db.php
```

---

## Step 5 — Inspect the hook logic

Open `.husky/pre-commit` and map each block:

| Block | What it does | Why it matters |
|-------|-------------|----------------|
| Branch check | Exits 1 on `main`/`master` | Forces code review via PRs |
| `.env` check | Exits 1 if `.env` is staged | Prevents secret leakage |
| `npx lint-staged` | Runs scripts on staged PHP files only | Fast — only checks what changed |

---

## Step 6 — First clean commit

```bash
# Stage only the secure app and tooling (not the vulnerable app for now)
git add lab-secure/ scripts/ .husky/ package.json .gitignore docker-compose.yml docker/

git commit -m "feat: add secure PHP app and Husky security hooks"
```

**Expected:** All checks pass, commit succeeds.

---

## Step 7 — Understand lint-staged

In `package.json`:
```json
"lint-staged": {
  "**/*.php": [
    "bash scripts/check-sqli.sh",
    "bash scripts/check-secrets.sh"
  ]
}
```

This means: for each staged `.php` file, run both scripts with the file path as `$1`.
Only staged files are checked — not the entire repo on every commit.

**Question:** Why is checking only staged files an advantage in a large team?
