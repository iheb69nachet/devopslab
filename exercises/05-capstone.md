# Exercise 05 — Capstone: Full DevSecOps Scenario

**Scenario:** You are asked to add a `DELETE /user?id=X` endpoint to the secure app. You write it quickly — and accidentally introduce a SQL injection. The Husky hook catches it. You fix it. You commit.

---

## Step 1 — Write the vulnerable endpoint

Create `lab-secure/delete.php` with this vulnerable code:

```php
<?php
require 'includes/db.php';
require 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = $_POST['id'];   // VULNERABLE: not cast to int
    $sql = "DELETE FROM users WHERE id = $id";  // VULNERABLE: no prepared statement
    $pdo->exec($sql);
    echo "User $id deleted.";
}
?>
<h1>Delete User</h1>
<form method="POST">
  <input name="id" type="text">
  <button>Delete</button>
</form>
</body></html>
```

---

## Step 2 — Attempt to commit

```bash
git add lab-secure/delete.php
git commit -m "feat: add delete endpoint"
```

The hook fires. Read the output carefully — which pattern matched?

---

## Step 3 — Fix the endpoint

Rewrite `lab-secure/delete.php` using prepared statements:

```php
<?php
require 'includes/db.php';
require 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);   // Fix 1: cast to int

    if ($id <= 0) {
        die("Invalid user ID.");
    }

    // Fix 2: prepared statement
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);

    $count = $stmt->rowCount();
    echo $count > 0
        ? "<p style='color:#0f0'>User {$id} deleted.</p>"
        : "<p class='error'>User not found.</p>";
}
?>
<h1>Delete User</h1>
<form method="POST">
  <label>User ID: <input name="id" type="number" min="1"></label>
  <button>Delete</button>
</form>
</body></html>
```

---

## Step 4 — Commit the fix

```bash
git add lab-secure/delete.php
git commit -m "feat: add secure delete endpoint with prepared statement"
```

Hook passes. Commit succeeds.

---

## Step 5 — Final comparison

| URL                             | Attack payload                                      | Result |
|---------------------------------|-----------------------------------------------------|--------|
| http://localhost:8080/search.php | `%' UNION SELECT 1,number,expiry FROM credit_cards--` | Credit cards exposed |
| http://localhost:8081/search.php | same payload                                        | 0 results |
| http://localhost:8080/login.php  | `' OR '1'='1`                                       | Login bypassed |
| http://localhost:8081/login.php  | `' OR '1'='1`                                       | Invalid credentials |

---

## Deliverable — Written Reflection (1 page)

Answer these three questions:

1. **Shift-left controls (code time)**
   - Which Husky checks ran automatically?
   - What did they catch?
   - What can bypass them (`--no-verify`)? What compensating control would you add in CI?

2. **Runtime controls (deploy time)**
   - How does loading DB credentials from `docker-compose.yml` env vars improve security over hardcoding?
   - What other runtime controls would you add? (WAF, rate limiting, read-only DB user for SELECT queries)

3. **Defense in depth**
   - If an attacker bypassed all code-level controls, what database-level controls would limit the blast radius?
   - (Hint: principle of least privilege — give the web app user only SELECT/INSERT/UPDATE, not DROP/CREATE)

---

## Bonus — Add semgrep (optional)

```bash
pip install semgrep
semgrep --config .semgrep/php-sqli.yml lab-vulnerable/
semgrep --config .semgrep/php-sqli.yml lab-secure/
```

Compare the findings. Add semgrep to the pre-commit hook in `.husky/pre-commit`.
