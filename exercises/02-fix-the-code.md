# Exercise 02 — Understand & Verify the Fix

**Goal:** Understand why PDO prepared statements prevent SQL injection at the protocol level.

---

## Step 1 — Diff the two db.php files

```bash
diff lab-vulnerable/includes/db.php lab-secure/includes/db.php
```

Key differences to identify:
- `mysqli_connect()` → `new PDO()`
- Credentials hardcoded → `getenv()`
- `PDO::ATTR_EMULATE_PREPARES => false` ← **this is the critical line**

### Why does ATTR_EMULATE_PREPARES matter?

| Mode                        | What PHP does                                      |
|-----------------------------|----------------------------------------------------|
| `EMULATE_PREPARES = true`   | PHP builds the final SQL string (still vulnerable if done wrong) |
| `EMULATE_PREPARES = false`  | PHP sends `?` placeholder to MySQL via COM_STMT_PREPARE; MySQL handles binding |

With `false`, user input **never touches the SQL string**. MySQL receives the query and the parameters as separate packets.

---

## Step 2 — Diff the login.php files

```bash
diff lab-vulnerable/login.php lab-secure/login.php
```

Find these three changes and explain each one:

| Vulnerable                                        | Secure                                          | Why                          |
|--------------------------------------------------|------------------------------------------------|------------------------------|
| `$sql = "SELECT ... '$username' ... '$password'"` | `$stmt = $pdo->prepare("SELECT ... WHERE username = ?")` | Parameters separated from SQL |
| `if ($result && mysqli_num_rows($result) > 0)`   | `if ($user && password_verify($password, $user['password_hash']))` | bcrypt, not plaintext compare |
| `echo $user['username']`                          | `echo htmlspecialchars($user['username'], ...)`  | XSS prevention               |

---

## Step 3 — Verify the fix in the browser

Open **http://localhost:8081/login.php** and try:

| Payload                    | Expected result on :8081 |
|----------------------------|--------------------------|
| `' OR '1'='1`              | "Invalid credentials"    |
| `admin'--`                 | "Invalid credentials"    |

Open **http://localhost:8081/search.php** and try:

| Payload                                                      | Expected result |
|--------------------------------------------------------------|-----------------|
| `%' UNION SELECT 1,number,expiry FROM credit_cards--`        | 0 results       |

---

## Step 4 — Optional: watch the wire protocol

```bash
# Enable MySQL general query log
docker compose exec mysql mysql -uroot -prootpass \
  -e "SET GLOBAL general_log = 'ON'; SET GLOBAL general_log_file='/tmp/mysql-general.log';"

# Make a login attempt on :8081
# Then read the log — you will see COM_STMT_PREPARE and COM_STMT_EXECUTE
# as separate entries, proving parameterization happens inside MySQL
docker compose exec mysql cat /tmp/mysql-general.log
```

---

## Step 5 — Fix a file yourself

Open `lab-vulnerable/profile.php` and rewrite it using PDO.
Compare with `lab-secure/profile.php` when done.

**Checklist:**
- [ ] `new PDO()` with `ATTR_EMULATE_PREPARES => false`
- [ ] `(int)` cast on the ID parameter
- [ ] `filter_var($email, FILTER_VALIDATE_EMAIL)` before the query
- [ ] `$pdo->prepare("UPDATE ... WHERE id = ?")` with `execute([$email, $id])`
- [ ] `htmlspecialchars()` on all echoed user data
