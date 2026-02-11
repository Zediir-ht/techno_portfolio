# 🔒 SECURITY DOCUMENTATION - Techno Portfolio

## Overview
Ce document détaille toutes les mesures de sécurité implémentées dans le projet.

---

## 1. AUTHENTICATION & SESSION MANAGEMENT

### Session Security
- **HTTPOnly Cookies**: Les cookies de session ne sont pas accessibles via JavaScript
- **Secure Flag**: Les cookies ne sont transmis que sur HTTPS (si activé)
- **SameSite=Strict**: Protection CSRF - les cookies ne sont envoyés que sur le même domaine
- **Session Timeout**: 30 minutes d'inactivité
- **IP Verification**: Vérification que l'IP n'a pas changé pendant la session
- **Session Regeneration**: L'ID de session est régénéré après la connexion

### Password Security
- **Bcrypt Hashing**: Algorithme PASSWORD_BCRYPT avec cost=12
- **Timing Attack Prevention**: Même les mots de passe incorrects sont hashés
- **Password Rehashing**: Les vieilles structures de hash sont automatiquement rehashées

### Rate Limiting
- **Login Attempts**: Maximum 5 tentatives par 15 minutes
- **IP-Based**: Rate limiting appliqué par IP
- **Session-Based**: Stockage en session pour le suivi

---

## 2. CSRF PROTECTION

### Token Management
- **Token Generation**: Tokens de 64 caractères (32 bytes aléatoires)
- **Token Storage**: Stockés en session
- **Token Expiration**: 1 heure
- **Token Verification**: Hash_equals() pour éviter les timing attacks
- **Token Refresh**: Automatiquement rafraîchi après les actions

### Implementation
```php
// Dans les formulaires:
<input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

// Vérification:
if (!verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token validation failed');
}
```

---

## 3. INPUT VALIDATION & SANITIZATION

### XSS Prevention
- **HTML Escaping**: htmlspecialchars() avec ENT_QUOTES et UTF-8
- **Output Encoding**: Tous les outputs utilisateur sont échappés
- **Content Security Policy**: Headers CSP appliqués

### SQL Injection Prevention
- **Prepared Statements**: Toutes les requêtes utilisent parameterized queries
- **Parameterized Binding**: Séparation code/données

```php
// ✅ CORRECT
$query = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $email);

// ❌ INCORRECT
$query = "SELECT * FROM users WHERE email = '$email'";
```

### Input Validation
- **Email Validation**: `filter_var($email, FILTER_VALIDATE_EMAIL)`
- **URL Validation**: `filter_var($url, FILTER_VALIDATE_URL)`
- **File Extension Validation**: Whitelist des extensions autorisées
- **MIME Type Validation**: Vérification avec finfo_file()

---

## 4. FILE UPLOAD SECURITY

### Upload Restrictions
- **Max Size**: 50MB par défaut
- **Allowed Extensions**: mp3, wav (audio), jpg, jpeg, png, gif, webp (images)
- **MIME Type Checking**: Validation du type réel du fichier
- **Null Bytes**: Suppression des caractères null

### Safe Filename Generation
```php
function generateSafeFilename($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $name = pathinfo($filename, PATHINFO_FILENAME);
    $name = preg_replace('/[^a-zA-Z0-9_-]/', '', $name);
    $name = substr($name, 0, 30);
    return $name . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
}
```

### Upload Directory Protection
- Fichiers PHP désactivés dans `/assets/uploads/`
- Répertoires non listables
- `.htaccess` protège les uploads

---

## 5. SECURITY HEADERS

### HTTP Security Headers
```
X-Content-Type-Options: nosniff
X-XSS-Protection: 1; mode=block
X-Frame-Options: SAMEORIGIN
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: geolocation=(), microphone=(), camera=()
Content-Security-Policy: [detailed policy]
Strict-Transport-Security: max-age=31536000 (HTTPS only)
```

### Content Security Policy (CSP)
- Permet seulement les ressources du même domaine
- Whitelist pour fonts (Google Fonts)
- Iframe pour SoundCloud embedding

---

## 6. ERROR HANDLING & LOGGING

### Error Handling
- **No Information Leakage**: Les erreurs ne sont pas affichées aux utilisateurs
- **Custom Error Handler**: Logs des erreurs de manière sécurisée
- **Production Mode**: `DEBUG_MODE = false` désactive l'affichage d'erreurs

### Security Logging
- **Login Attempts**: Succès et échecs loggés
- **Session Events**: Timeouts et anomalies
- **Attack Detection**: Tentatives SQL injection, XSS, etc.
- **Audit Trail**: Historique des actions admin

```
Format: [TIMESTAMP] [SEVERITY] [TYPE] IP: xxx.xxx.xxx.xxx | MESSAGE
Fichier: /logs/security.log
```

---

## 7. DATABASE SECURITY

### Connection Security
- **Prepared Statements**: Toutes les requêtes
- **Error Handling**: Les erreurs DB ne sont pas exposées
- **User Privileges**: Compte DB avec permissions minimales

### Database Hardening
```sql
-- Créer un utilisateur avec permissions limitées
CREATE USER 'portfolio_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON techno_portfolio.* TO 'portfolio_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## 8. HTACCESS & SERVER CONFIGURATION

### Directory Protection
- Accès refusé aux fichiers sensibles (config.php, db.php, .env)
- PHP désactivé dans `/assets/uploads/`
- Annuaire listing désactivé (`Options -Indexes`)

### Attack Prevention
- **SQL Injection**: RewriteRule bloque les patterns courants
- **XSS**: RewriteRule bloque les scripts inline
- **File Access**: Fichiers sensibles protégés (.sql, .ini, .log, etc.)

---

## 9. PRODUCTION CHECKLIST

### Before Deployment
- [ ] `DEBUG_MODE = false` dans config.php
- [ ] `BASE_URL` mis à jour vers HTTPS
- [ ] Vérifier `.htaccess` est activé
- [ ] HTTPS/SSL certificat configuré
- [ ] Base de données sur utilisateur dédié
- [ ] Permissions fichiers: 644 (files), 755 (dirs)
- [ ] `/logs/` répertoire créé avec permissions 750
- [ ] Session.save_path configuré
- [ ] Password admin changé
- [ ] Uncomment HSTS dans `.htaccess`

### Ongoing Security
- [ ] Mises à jour PHP/MySQL régulières
- [ ] Monitoring des logs de sécurité
- [ ] Backups réguliers de la base de données
- [ ] Scan de vulnérabilités périodiques
- [ ] Audit des permissions de fichiers

---

## 10. COMMON VULNERABILITIES MITIGATIONS

| Vulnerability | Mitigation |
|---|---|
| SQL Injection | Prepared Statements + Input Validation |
| XSS | HTML Escaping + CSP Headers |
| CSRF | CSRF Tokens + SameSite Cookies |
| Session Fixation | Session ID Regeneration |
| Brute Force | Rate Limiting |
| Weak Passwords | Bcrypt avec cost 12 |
| File Upload | Extension + MIME validation |
| Directory Traversal | Input sanitization |
| Information Disclosure | Error handling sécurisé |
| Clickjacking | X-Frame-Options header |

---

## 11. USEFUL FUNCTIONS

### Security Functions Location
- `includes/security.php` - Core security functions
- `includes/auth.php` - Authentication & session
- `includes/functions.php` - Utility functions

### Key Functions
```php
// Input sanitization
sanitize($input)
safeOutput($text)

// Validation
validateEmail($email)
validateUrl($url)
validateFileUpload($file, $allowed_ext, $max_size)

// CSRF
generateCSRFToken()
verifyCSRFToken($token)

// Authentication
authenticateUser($conn, $username, $password)
isLoggedIn()
requireLogin()

// Logging
logSecurityEvent($type, $message, $severity)
```

---

## 12. INCIDENT RESPONSE

If you suspect a security incident:

1. **Check Logs**
   ```bash
   tail -f logs/security.log
   tail -f logs/php_errors.log
   ```

2. **Session Review**
   - Check active sessions
   - Invalidate suspicious sessions

3. **Database Audit**
   - Review recent changes
   - Check user modifications
   - Verify file integrity

4. **Server State**
   - Check server resources
   - Review access logs
   - Monitor network traffic

---

## Contact & Support

Pour toute question de sécurité:
- Vérifier la documentation
- Consulter les commentaires dans le code
- Faire un audit de sécurité externe

---

**Last Updated**: 2026-02-03
**Security Level**: ADVANCED
**Status**: Production Ready ✅
