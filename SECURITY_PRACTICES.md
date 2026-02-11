# 🎯 SECURITY BEST PRACTICES - Implementation Guide

## Quick Reference

### 1. When Handling User Input
```php
// ALWAYS do this:
$input = sanitize($_POST['field']);           // Escape HTML
if (!validateEmail($_POST['email'])) {        // Validate format
    die('Invalid email');
}
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");  // Prepared statement
$stmt->bind_param('s', $_POST['email']);      // Bind safely
$stmt->execute();
```

### 2. When Accepting File Uploads
```php
$validation = validateFileUpload($_FILES['file'], ['mp3', 'wav'], 52428800);
if (!$validation['valid']) {
    die($validation['error']);
}

$safe_name = generateSafeFilename($_FILES['file']['name']);
move_uploaded_file($_FILES['file']['tmp_name'], UPLOADS_DEMOS . $safe_name);
```

### 3. When Outputting User Data
```php
// ALWAYS escape output:
echo safeOutput($user_data);  // ✅ SAFE
echo $user_data;              // ❌ DANGEROUS (XSS)
echo htmlspecialchars($user_data, ENT_QUOTES, 'UTF-8');  // ✅ SAFE
```

### 4. When Creating Forms
```php
// ALWAYS include CSRF token:
?>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
    <!-- form fields -->
</form>

// ALWAYS verify on submission:
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }
    // Process form
}
?>
```

### 5. When Managing Sessions
```php
// Session automatically initialized with secure options
// Use these functions:
isLoggedIn()              // Check if user logged in
requireLogin()            // Redirect if not logged in
getLoggedInUserId()       // Get user ID safely
getLoggedInUsername()     // Get username safely
destroySession()          // Logout securely
```

### 6. When Logging Important Events
```php
logSecurityEvent('LOGIN', 'User logged in: ' . $username, 'INFO');
logSecurityEvent('ATTACK', 'SQL injection attempt detected', 'WARNING');
logSecurityEvent('FILE_UPLOAD', 'Invalid file uploaded', 'ERROR');
```

---

## Common Mistakes to Avoid ❌

### ❌ DON'T: Use unescaped output
```php
echo "User: " . $_POST['name'];  // DANGER: XSS vulnerability
```
✅ DO: Escape before output
```php
echo "User: " . safeOutput($_POST['name']);
```

---

### ❌ DON'T: Build SQL with concatenation
```php
$query = "SELECT * FROM users WHERE email = '" . $_POST['email'] . "'";
```
✅ DO: Use prepared statements
```php
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param('s', $_POST['email']);
$stmt->execute();
```

---

### ❌ DON'T: Trust file extension only
```php
if (pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION) === 'mp3') {
    move_uploaded_file($_FILES['file']['tmp_name'], $destination);  // DANGER
}
```
✅ DO: Validate extension AND MIME type
```php
$validation = validateFileUpload($_FILES['file'], ['mp3'], 50000000);
if ($validation['valid']) {
    move_uploaded_file($_FILES['file']['tmp_name'], $destination);
}
```

---

### ❌ DON'T: Store passwords in plain text
```php
$password = $_POST['password'];
$query = "INSERT INTO users (password) VALUES (?)";
```
✅ DO: Hash passwords
```php
$password = hashPassword($_POST['password']);
$query = "INSERT INTO users (password) VALUES (?)";
```

---

### ❌ DON'T: Skip CSRF protection
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form directly
}
```
✅ DO: Verify CSRF token
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Invalid request');
    }
    // Process form
}
```

---

### ❌ DON'T: Display detailed error messages to users
```php
try {
    // database operation
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();  // Reveals sensitive info
}
```
✅ DO: Log errors securely
```php
try {
    // database operation
} catch (Exception $e) {
    logSecurityEvent('ERROR', $e->getMessage(), 'ERROR');
    echo "An error occurred. Please try again later.";
}
```

---

### ❌ DON'T: Use weak password hashing
```php
$password = md5($_POST['password']);      // ❌ WEAK
$password = sha1($_POST['password']);     // ❌ WEAK
$password = hash('sha256', $_POST['password']);  // ❌ WEAK
```
✅ DO: Use bcrypt with good cost factor
```php
$password = password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => 12]);
if (password_verify($_POST['password'], $stored_hash)) {
    // Password correct
}
```

---

## Security Checklist for New Features

When adding new functionality, ensure:

- [ ] All user inputs are validated
- [ ] All user inputs are sanitized before storage
- [ ] All user data is escaped before output
- [ ] Database queries use prepared statements
- [ ] File uploads are validated (extension + MIME type)
- [ ] Safe filenames are generated for uploads
- [ ] CSRF tokens are included in forms
- [ ] CSRF tokens are verified on submission
- [ ] Authentication is required where needed
- [ ] Authorization is checked (not just authentication)
- [ ] Errors are logged, not displayed to users
- [ ] Sensitive operations are logged
- [ ] Rate limiting is applied to sensitive operations
- [ ] Security headers are set
- [ ] HTTPS is used (or set up .htaccess redirect)

---

## Testing for Vulnerabilities

### Test SQL Injection
```
Try in input: ' OR '1'='1
Try: admin' --
Expected: Error handling without leaking DB info
```

### Test XSS
```
Try in input: <script>alert('XSS')</script>
Expected: Script doesn't execute (output escaped)
```

### Test CSRF
```
1. Log in
2. Open form in DevTools Console
3. Submit form from different tab
Expected: Request fails (CSRF token mismatch)
```

### Test Session Security
```
1. Log in
2. Copy session cookie
3. Try to use in different browser
Expected: Session verification fails (IP mismatch)
```

### Test File Upload
```
Rename .php to .mp3 and upload
Expected: Upload fails (MIME validation)
```

---

## Regular Maintenance

### Weekly
- [ ] Check security logs for suspicious activity
- [ ] Monitor failed login attempts
- [ ] Review recent file uploads

### Monthly
- [ ] Review and rotate security tokens if needed
- [ ] Update PHP/MySQL versions
- [ ] Run security check script
- [ ] Backup database

### Quarterly
- [ ] Security audit
- [ ] Penetration testing
- [ ] Update dependencies
- [ ] Review access logs

### Annually
- [ ] Full security assessment
- [ ] Update security policies
- [ ] Employee training (if applicable)

---

## Emergency Procedures

### If XSS is discovered:
1. Identify affected code
2. Apply htmlspecialchars() to all outputs
3. Clear browser caches
4. Audit for similar issues

### If SQL Injection is suspected:
1. Review query logs
2. Ensure all queries use prepared statements
3. Check for data manipulation
4. Restore from backup if needed

### If unauthorized access is detected:
1. Immediately change admin password
2. Clear all active sessions
3. Review access logs to identify scope
4. Audit database for tampering
5. Restore from clean backup if necessary

---

## Resources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security Best Practices](https://www.php.net/manual/en/security.php)
- [CWE: Common Weakness Enumeration](https://cwe.mitre.org/)
- [SANS Top 25 Software Errors](https://www.sans.org/top25-software-errors/)

---

**Remember: Security is not a feature, it's a requirement! 🔒**
