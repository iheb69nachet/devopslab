# Exercise 04 — Trigger the Hooks

**Goal:** Intentionally introduce vulnerabilities and watch the pre-commit hook block them.

---

## Part A — SQL Injection Caught by Hook

### Step 1 — Introduce a vulnerability in the secure app

Edit `lab-secure/login.php`. Find the prepare() call and **replace it** with:

```php
// INTENTIONAL VULNERABILITY — for hook testing
$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = $pdo->query($sql);
$user = $result->fetch();
```

### Step 2 — Stage and attempt to commit

```bash
git add lab-secure/login.php
git commit -m "test: introduce sqli"
```

**Expected output:**
```
[HOOK] Running security checks on staged PHP files…
  [SQLI] Raw superglobal used inside SQL string → lab-secure/login.php
  Fix  : use a PDO prepared statement with ? or :name placeholder

  Commit blocked. Fix the SQL injection issues above before committing.
[HOOK] Security checks failed. Fix issues above, then re-commit.
```

The commit is blocked. `git log` shows no new commit.

### Step 3 — Revert and verify

```bash
git restore lab-secure/login.php   # undo the change
git add lab-secure/login.php
git commit -m "fix: revert sqli test"
```

Hook passes, commit succeeds.

---

## Part B — Hardcoded Secret Caught by Hook

### Step 1 — Add a fake secret

Edit `lab-secure/includes/db.php`. Add this line (anywhere):

```php
$stripe_key = 'sk_live_abc123XYZfakekey00000000';
```

### Step 2 — Stage and attempt to commit

```bash
git add lab-secure/includes/db.php
git commit -m "test: add stripe key"
```

**Expected output:**
```
  [SECRET] Stripe live secret key detected → lab-secure/includes/db.php

  Commit blocked. Remove hardcoded secrets before committing.
```

### Step 3 — Remove the secret and commit cleanly

```bash
# Remove the line, then:
git add lab-secure/includes/db.php
git commit -m "fix: remove hardcoded stripe key"
```

---

## Part C — .env File Blocked

### Step 1 — Create a .env file with secrets

```bash
echo "DB_PASS=supersecret123" > .env
git add .env
git commit -m "test: commit env"
```

**Expected output:**
```
  [HOOK] .env file must not be committed — it may contain real secrets.
         Unstage it: git restore --staged .env
```

### Step 2 — Unstage and add .env to .gitignore

```bash
git restore --staged .env
# .env is already in .gitignore — verify:
grep '.env' .gitignore
```

---

## Part D — Direct Commit to Main Blocked

```bash
git checkout main 2>/dev/null || git checkout -b main
git add .
git commit -m "test: direct to main"
```

**Expected:**
```
  [HOOK] Direct commits to 'main' are not allowed.
         Create a feature branch: git checkout -b feature/my-fix
```

Switch back:
```bash
git checkout develop
```

---

## Reflection

1. At what point in the development lifecycle do these hooks intervene?
2. Can a developer bypass Husky? How? (Hint: `git commit --no-verify`)
3. Why is `--no-verify` a problem, and what additional controls would you add at the CI level?
