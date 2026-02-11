# 🧪 Guide de Test Complet - Portfolio Interactif

---

## 📋 Table des Matières
1. [Tests Manuels](#tests-manuels)
2. [Tests de Sécurité](#tests-de-sécurité)
3. [Tests d'Accessibilité](#tests-daccessibilité)
4. [Tests de Performance](#tests-de-performance)
5. [Tests de Compatibilité](#tests-de-compatibilité)
6. [Checklist Finale](#checklist-finale)

---

## Tests Manuels

### 1.1 Navigation Public

**Environnement:** http://localhost/techno-portfolio/

**Cas de test:**

| # | Étape | Résultat Attendu | ✅/❌ |
|---|---|---|---|
| 1 | Accéder à l'accueil | Page charge correctement | |
| 2 | Voir hero section | Animation pulse sur le logo | |
| 3 | Voir tracks dans galerie | 6+ tracks affichées | |
| 4 | Cliquer track | Détails affichés | |
| 5 | Cliquer "À propos" | Navigation fonctionne | |
| 6 | Cliquer "Boutique" | 6 produits visibles | |
| 7 | Voir filtres | Boutons catégories présents | |
| 8 | Cliquer "Contact" | Formulaire affichée | |
| 9 | Menu mobile | Hamburger menu responsive | |
| 10 | Footer | Lien "Retour accueil" fonctionne | |

**Notes:**
```
Les images doivent charger rapidement
Les animations doivent être fluides (pas de lag)
Pas d'erreurs console (F12 → Console)
```

### 1.2 Formulaire Contact

**Cas de test:**

```html
Cas 1: Soumission valide
- Remplir tous les champs
- Upload MP3/WAV valide (<50MB)
- Soumettre
- ✅ Message "Merci, votre message a été reçu"
- ✅ Message en BD pour admin

Cas 2: Email invalide
- Entrer "test" (sans @)
- Soumettre
- ✅ Message d'erreur affiche
- ✅ Formulaire non soumis

Cas 3: Fichier non autorisé
- Upload PDF ou EXE
- ✅ Rejeté avec message d'erreur
- ✅ Formulaire conservé

Cas 4: Fichier trop gros
- Upload fichier >50MB
- ✅ Rejeté avec message d'erreur

Cas 5: Champ manquant
- Omettre le sujet
- Soumettre
- ✅ Erreur: "Tous les champs obligatoires"
```

### 1.3 Admin - Authentification

**Cas de test:**

```
Cas 1: Connexion valide
- Aller /admin/login.php
- Username: admin
- Password: (correct)
- ✅ Redirection /admin/dashboard.php

Cas 2: Password invalide
- Username: admin
- Password: wrong
- ✅ Message "Identifiants incorrects"
- ✅ Reste sur login.php

Cas 3: Username invalide
- Username: fakuser
- Password: anything
- ✅ Message "Identifiants incorrects" (délai similaire)

Cas 4: Brute force
- >5 tentatives rapides
- ✅ Message "Trop de tentatives"
- ✅ IP temporairement bloquée (15 min)

Cas 5: Session expiration
- Login valide
- Attendre 30+ minutes inactif
- Faire une action
- ✅ Redirigé vers login

Cas 6: CSRF protection
- Copier formulaire login vers autre site
- Soumettre
- ✅ Rejeté avec erreur CSRF
```

### 1.4 Admin - Gestion Tracks

**Cas: Ajouter une track**

```
1. Login valide
2. Aller /admin/add_track.php
3. Remplir:
   - Title: "New Track"
   - Artist: "ZediiR"
   - Description: "Description test"
   - File: upload MP3
   - Image: upload JPG
   - Year: 2024
   - Genre: Techno
4. Soumettre

✅ Message "Track créée"
✅ Track visible sur /public/shop.php
✅ Tous les champs affichés correctement
```

**Cas: Modifier une track**

```
1. Aller /admin/edit_track.php?id=1
2. Voir les champs pré-remplis
3. Changer title "Modified"
4. Soumettre

✅ Message "Track mise à jour"
✅ Changements visibles publiquement
```

**Cas: Supprimer une track**

```
1. Aller /admin/delete_track.php?id=1
2. Confirmer suppression
3. Soumettre

✅ Message "Track supprimée"
✅ Plus visible sur shop.php
✅ Log d'audit enregistré
```

### 1.5 Admin - Gestion Messages

**Cas: Voir messages reçus**

```
1. Aller /admin/contact_requests.php
2. Voir tous les messages en cards
3. Chaque card montre: nom, email, date, message
4. Boutons: download, delete

✅ Tous les messages affichés
✅ Stats bar avec nombre total
```

**Cas: Télécharger fichier**

```
1. Cliquer "Download" sur un message
2. Fichier téléchargé au navigateur

✅ Fichier correct (MP3/WAV)
✅ Nom préservé
```

**Cas: Supprimer message**

```
1. Cliquer "Delete" sur message
2. Confirmer

✅ Message disparu de la liste
✅ Fichier supprimé du serveur
✅ Log enregistré
```

### 1.6 Déconnexion

**Cas:**

```
1. Login valide
2. Cliquer "Déconnexion"

✅ Session détruite
✅ Redirigé vers homepage
✅ Pas d'accès /admin/dashboard sans login
```

---

## Tests de Sécurité

### 2.1 SQL Injection

**Test 1: Formulaire Contact Email**

```
Payload: test' OR '1'='1
Result: ✅ Échappé - pas de SQL injection

Payload: test"; DROP TABLE users; --
Result: ✅ Rejeté - payload invalidé
```

**Test 2: Login Form**

```
Payload: admin' OR '1'='1' --
Result: ✅ Prepared statement - pas vulnérable

Vérification: Regarder le code
- Voir query préparée avec ?
- Voir bind_param()
- Aucun concat de variables
```

**Test 3: URL Parameters**

```
Payload: /admin/edit_track.php?id=1 OR 1=1
Result: ✅ ID validé comme entier
```

### 2.2 Cross-Site Scripting (XSS)

**Test 1: Formulaire Contact Nom**

```
Payload: <script>alert('XSS')</script>
Result: ✅ Affichés littéralement, pas exécutés
Vérification: safeOutput() utilisée

Payload: <img src=x onerror="alert('XSS')">
Result: ✅ Balise HTML échappée
```

**Test 2: Formulaire Admin**

```
Payload dans Title: <script>steal_session()</script>
Result: ✅ Stocké en BD
Vérification lors affichage: ✅ Échappé (safeOutput)
```

**Test 3: Reflected XSS**

```
Payload: /?search=<script>alert('XSS')</script>
Result: ✅ Pas de paramètre search (pas vulnérable)
```

**Test 4: Content Security Policy**

```
DevTools → Console
Essayer d'injecter: <script>alert('test')</script>
Result: ✅ Bloqué par CSP header
Message: "Refused to execute inline script"
```

### 2.3 CSRF (Cross-Site Request Forgery)

**Test 1: Form Token**

```
1. Ouvrir /admin/add_track.php
2. Voir la source HTML
3. Token CSRF présent: <input type="hidden" name="csrf_token">
✅ Token valide

4. Copier le token
5. Vérifier format: 64 caractères hexadécimaux
✅ Correct
```

**Test 2: Token Expiration**

```
1. Login et copier token
2. Attendre 1 heure + 1 minute
3. Utiliser le vieux token pour poster
Result: ✅ Rejeté "Token CSRF expiré"
```

**Test 3: CSRF Attack Simulation**

```
Sur autre site, créer formulaire:
<form action="http://localhost/techno-portfolio/admin/add_track.php" method="POST">
  <input name="title" value="Hacked Track">
  <input name="csrf_token" value="invalid">
  <input type="submit">
</form>

Soumettre depuis autre domaine:
Result: ✅ Rejeté - token CSRF invalide
```

### 2.4 Rate Limiting

**Test: Brute Force Login**

```
1. Aller /admin/login.php
2. Tenter login invalide 6 fois rapidement

Tentative 1-5: ✅ Messages "Identifiants incorrects"
Tentative 6: ✅ Message "Trop de tentatives. Réessayez plus tard."

Vérifier: $_SESSION['rate_limit']['username']
```

### 2.5 Password Security

**Test: Hachage Bcrypt**

```
Dans MySQL, regarder table admins:
password field: $2y$12$....   (bcrypt hash)

Vérifier:
1. Hash ≠ password en clair ✅
2. Longueur ~60 caractères ✅
3. Commence par $2y$ ✅

Test verifyPassword():
- Bon password → true ✅
- Mauvais password → false ✅
- Aucune variation timing ✅ (hash_equals)
```

### 2.6 File Upload Security

**Test 1: Extension Validation**

```
Upload EXE: ✅ Rejeté "Fichier non autorisé"
Upload TXT: ✅ Rejeté "Fichier non autorisé"
Upload MP3: ✅ Accepté
Upload WAV: ✅ Accepté
```

**Test 2: MIME Type Validation**

```
Technique: Renommer EXE en MP3
- Nom: malware.exe → malware.mp3
- Uploader

Result: ✅ Rejeté
Vérification: finfo_file() check MIME réel
Message: "Type de fichier non autorisé"
```

**Test 3: File Size**

```
Upload MP3 >50MB: ✅ Rejeté "Fichier trop volumineux"
Upload MP3 <50MB: ✅ Accepté
```

**Test 4: Path Traversal**

```
Renommer fichier: ../../../etc/passwd
Upload

Result: ✅ Rejeté (pas de / autorisés)
Fichier stocké: /uploads/audio/safe_name_xxxxx.mp3
```

### 2.7 Session Hijacking Protection

**Test 1: IP Verification**

```
Vérifier dans security.php:
getClientIp() → $_SESSION['session_ip']

Si IP change:
→ Session invalidée
→ Message "IP mismatch" en log
✅ Protection actif
```

**Test 2: Session Timeout**

```
Login valide
Attendre 31 minutes sans action
Aller /admin/dashboard.php

Result: ✅ Redirigé login (session expirée)
Vérifier: (time() - last_activity) > 1800 check
```

### 2.8 Error Handling

**Test: Erreur SQL**

```
Forcer erreur en BD (disconnect MySQL)
Tenter action admin

Result: ✅ Pas de stack trace visible
✅ Message "Erreur interne, contactez support"
✅ Erreur loggée dans logs/security.log
```

**Test: Erreur PHP**

```
Appeler fonction inexistante
Result: ✅ Error handler custom activé
✅ Erreur loggée, pas affichée utilisateur
```

---

## Tests d'Accessibilité

### 3.1 Navigation au Clavier

**Test:**

```
1. Ouvrir http://localhost/techno-portfolio/
2. Appuyer TAB répétitivement

✅ Focus visible sur chaque élément
✅ Ordre logique (haut → bas, gauche → droite)
✅ Pas d'éléments piégés (pas de focus circulaire)

Éléments testés:
- Links (href)
- Buttons (role ou tag <button>)
- Form inputs
- Menu mobile
```

**SHIFT + TAB:**
```
✅ Navigation inverse fonctionne
✅ Focus backward correct
```

**ENTER sur links/buttons:**
```
✅ Chaque lien/bouton actionnable
✅ Pas d'erreurs JS
```

### 3.2 Focus Visible

**Vérification CSS:**

```css
Tous les éléments doivent avoir:

:focus {
  outline: visible;
  box-shadow: 0 0 0 3px highlight;
}

ou

:focus-visible {
  /* styles focus */
}
```

**Test:**
```
TAB sur chaque élément → focus clairement visible ✅
Non ébloui mais évident ✅
```

### 3.3 Screen Reader (NVDA/JAWS)

**Installation NVDA (Windows):**

```bash
Télécharger: https://www.nvaccess.org/
Installer et démarrer
Naviguer le site avec flèches + contrôle
```

**Tests:**

| Élément | Annoncé | ✅/❌ |
|---|---|---|
| Headings | "Heading level 1: Titre" | |
| Images | Alt text lu | |
| Buttons | "Button: Label" | |
| Links | "Link: Anchor text" | |
| Form labels | "Label associated" | |
| Status messages | Annoncé immédiatement | |

**Vérification Code:**

```html
✅ Images: <img alt="descriptif">
✅ Buttons: <button>, <input type="button">
✅ Labels: <label for="input_id">
✅ Headings: <h1>, <h2>, structure hiérarchique
✅ Landmarks: <header>, <nav>, <main>, <footer>
✅ ARIA: aria-label, aria-hidden, role
```

### 3.4 Contraste des Couleurs

**Test 1: Lighthouse**

```
DevTools → Lighthouse → Accessibility
Checker rapport: "Color contrast"

Résultat souhaité: 0 issues
```

**Test 2: WebAIM Contrast Checker**

```
Site: https://webaim.org/resources/contrastchecker/

Tester:
- Texte blanc (#fff) sur jaune (#fbeb57)
  Ratio: 1.95:1 ❌ WCAG AA (besoin 4.5:1)
  
- Texte noir (#000) sur jaune (#fbeb57)
  Ratio: 19.56:1 ✅ WCAG AAA

Solution: Notre design utilise:
- Jaune sur fond noir → 4.5:1+ ✅
- Rose sur fond noir → 4.5:1+ ✅
```

### 3.5 Responsive Text

**Test:**

```
Zone de texte: 400px (bureau) → 100vw (mobile)
Zoom navigateur 200%: Pas d'horizontal scrolling
Font-size: Lisible sur tous appareils

✅ Zoom 200% OK
✅ Mobile responsive OK
✅ Pas de horizontal scroll OK
```

### 3.6 Formulaires Accessibles

**Test:**

```
Chaque <input> a:
✅ <label for="input_id">Texte</label>
✅ Description d'erreur liée (aria-describedby)
✅ Icônes obligatoires: aria-label

Exemple bon:
<label for="email">Email</label>
<input type="email" id="email" name="email" required>
<span id="email-error" hidden>Email invalide</span>

✅ Label connecté
✅ Error message accessible
```

### 3.7 Animations & Motion

**Test: Préférence réduire mouvement**

```
Vérifier code:
@media (prefers-reduced-motion: reduce) {
  * { animation: none !important; }
}

Si utilisateur a "Reduce motion" activé:
✅ Animations désactivées
✅ Site reste fonctionnel
```

### 3.8 WCAG 2.1 Checklist

| Critère | Status | Note |
|---|---|---|
| 1.1.1 Non-text content | AA | Alt texts |
| 1.3.1 Info & relationships | AA | Sémantique |
| 1.4.3 Contrast minimum | AA | 4.5:1 |
| 1.4.4 Resize text | AA | Zoom 200% OK |
| 2.1.1 Keyboard | A | TAB navigation |
| 2.1.2 No keyboard trap | A | Pas piégé |
| 2.4.3 Focus order | A | Logique |
| 2.4.7 Focus visible | AA | Visible |
| 3.1.1 Language of page | A | lang="fr" |
| 3.2.1 On focus | A | Pas surprises |
| 3.3.1 Error identification | A | Messages clairs |
| 3.3.2 Labels or instructions | A | Tous champs labelés |
| 4.1.2 Name, role, value | A | ARIA correct |

---

## Tests de Performance

### 4.1 Google Lighthouse

**Procédure:**

```
1. DevTools → Lighthouse
2. Select "Mobile" and "Desktop"
3. Click "Analyze page load"
4. Wait for results
5. Note scores
```

**Résultats Cibles:**

```
Performance:        ≥90
Accessibility:      ≥95
Best Practices:     ≥90
SEO:               ≥100
```

**Rapport à sauvegarder:**

```bash
# Exporter rapport HTML
Lighthouse → Options → Save as HTML
Garder: lighthouse-report-YYYY-MM-DD.html
```

### 4.2 PageSpeed Insights

**Test Online:**

```
Site: https://pagespeed.web.dev/
URL: http://localhost/techno-portfolio/
```

**Critères:**

```
- First Contentful Paint (FCP): <1.8s
- Largest Contentful Paint (LCP): <2.5s
- Cumulative Layout Shift (CLS): <0.1
- Time to Interactive (TTI): <3.8s
```

### 4.3 Load Time

**Test 1: Browser DevTools**

```
1. DevTools → Network tab
2. Refresh page
3. Vérifier en bas:
   - Total size
   - Total load time

Résultats cibles:
- Total size: <3MB (avec images)
- Load time: <2 secondes (réseau normal)
```

**Test 2: Images Optimization**

```
Vérifier format:
- JPG pour photos complexes
- PNG pour images nettes
- WebP pour support modern
- Lazy loading="lazy" activé

Tailles:
- Hero image: <200KB
- Product images: <100KB chacune
```

**Test 3: CSS/JS**

```
Vérifier minification:
❌ Mauvais: main.css (50KB)
✅ Bon: main.min.css (15KB)

Vérifier bundling:
✅ Tous les CSS en <3 fichiers
✅ Tous les JS en <2 fichiers
```

### 4.4 Caching

**Headers à vérifier:**

```
DevTools → Network → select ressource → Headers

Voir "Cache-Control":

Images/CSS/JS statique:
✅ max-age=31536000 (1 an)

HTML dynamique:
✅ max-age=3600 (1 heure)
```

### 4.5 Compression

**Test Gzip:**

```
DevTools → Network tab
Voir "Response headers"

Chercher: Content-Encoding: gzip
✅ Présent

Fichiers HTML/CSS/JS:
- Compressé ~70% plus petit
- Vitesse transfert accélérée
```

---

## Tests de Compatibilité

### 5.1 Navigateurs Desktop

**Chrome 120+**

```
1. Ouvrir http://localhost/techno-portfolio/
2. Tester pages:
   - Accueil: ✅
   - About: ✅
   - Shop: ✅
   - Contact: ✅
   - Admin login: ✅
   - Admin dashboard: ✅

3. Vérifier features:
   - Animations: ✅ fluides
   - Forms: ✅ validation
   - Responsive: ✅ tous breakpoints
```

**Firefox 121+**

```
Tester identique à Chrome
✅ Compatible total
```

**Safari 17+**

```
Points spécifiques:
- Webkit prefixes CSS ✅
- -webkit-background-clip ✅
- -webkit-appearance: none ✅
- Flexbox ✅
- Grid ✅
```

**Edge 120+**

```
Identique à Chrome (même engine Chromium)
✅ Travaille correctement
```

### 5.2 Mobile & Tablette

**iPhone 15 / Safari iOS**

```
Appareils à tester:
- iPhone 13/14/15
- iOS 16/17

Points critiques:
✅ Menu hamburger fonctionne
✅ Formulaires accessibles
✅ Pas d'horizontal scroll
✅ Touch/tap zones >44x44px
✅ Tap feedback immédiat
```

**Android / Chrome Mobile**

```
Appareils à tester:
- Pixel 6/7/8
- Samsung Galaxy S23/24
- Android 12/13/14

Points critiques:
✅ Même comme iOS
✅ Back button navigational
✅ Bottom sheet modales OK
```

### 5.3 DevTools Mobile Emulation

**Procédure:**

```
1. DevTools → Toggle device toolbar (Ctrl+Shift+M)
2. Sélectionner device:
   - iPhone SE
   - iPhone 12/13/14/15
   - iPad
   - Pixel 5/6
   - Galaxy S21/S22

3. Test chaque taille:
   - 320px (small phone)
   - 375px (normal phone)
   - 768px (tablet)
   - 1024px+ (desktop)
```

### 5.4 Print Stylesheet

**Test:**

```
1. Aller page
2. Ctrl+P (ou Cmd+P Mac)
3. Voir aperçu impression

Vérifier:
✅ Texte lisible (noir sur blanc)
✅ Images affichées (ou cachées si pertinent)
✅ Liens cliquables (ou URL affichées)
✅ Pas d'éléments "hidden" affichés
✅ Pas de logo énorme gaspillant l'espace
```

---

## Checklist Finale

### Pre-Launch

- [ ] Tous tests manuels passés
- [ ] Aucun erreur console (DevTools)
- [ ] Lighthouse 90+ sur desktop
- [ ] Lighthouse 85+ sur mobile
- [ ] WCAG AA validé
- [ ] Security tests passés (OWASP)
- [ ] Compatibilité navigateurs OK
- [ ] Performance acceptable
- [ ] Images optimisées
- [ ] Links externes testés
- [ ] 404 page configurée
- [ ] SSL/HTTPS prêt
- [ ] Backups en place

### Déploiement

- [ ] Database credentials sécurisés
- [ ] DEBUG_MODE = false
- [ ] Error logging activé
- [ ] Security.log writable
- [ ] .htaccess en place
- [ ] Uploads directory sécurisé (755)
- [ ] Files directory permissions OK
- [ ] Backups automatiques configurés
- [ ] Monitoring/alertes en place
- [ ] Documentation déploiement complète

### Post-Launch

- [ ] Vérifier tous les endpoints
- [ ] Tester flows utilisateur critiques
- [ ] Vérifier logs de sécurité
- [ ] Confirmer emails reçus
- [ ] Monitorer Lighthouse scores
- [ ] Vérifier uptime
- [ ] Test de charge si applicable

---

**Fin du guide de test.**
**Tous les tests réussis? ✅ Prêt pour production!**
