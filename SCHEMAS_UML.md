# 📐 Schémas UML & Architecture - Portfolio Interactif

---

## 1. Diagramme de Classes

### 1.1 Structure Globale

```
┌─────────────────────────────────────────────────────────────────┐
│                    PORTFOLIO SYSTEM                             │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────┐      ┌──────────────────┐      ┌────────────┐
│      Admin          │      │      Track       │      │  Message   │
├─────────────────────┤      ├──────────────────┤      ├────────────┤
│ - id: int (PK)      │      │ - id: int (PK)   │      │ - id: int  │
│ - username: string  │      │ - title: string  │      │ - name     │
│ - password: string  │      │ - artist: string │      │ - email    │
│ - created_at        │      │ - description    │      │ - subject  │
│                     │      │ - file: string   │      │ - message  │
│ + login()           │      │ - image_url      │      │ - file_url │
│ + logout()          │      │ - year: int      │      │ - status   │
│ + changePassword()  │      │ - genre: string  │      │ - created  │
│ + verifyPassword()  │      │ - soundcloud     │      │ - updated  │
└─────────────────────┘      │ - created_at     │      ├────────────┤
                             │ - updated_at     │      │ + create() │
                             ├──────────────────┤      │ + read()   │
                             │ + create()       │      │ + update() │
                             │ + read()         │      │ + delete() │
                             │ + update()       │      └────────────┘
                             │ + delete()       │
                             │ + search()       │
                             │ + filter()       │
                             └──────────────────┘
```

### 1.2 Hiérarchie des Rôles

```
┌──────────────┐
│    User      │ (Visiteur public)
└──────────────┘
       △
       │ extends
       │
┌──────────────┐
│  Visitor     │ (Peut voir le site)
└──────────────┘
       △
       │ extends
       │
┌──────────────┐
│   Admin      │ (Peut gérer contenu)
├──────────────┤
│ - username   │
│ - password   │
│ - active     │
├──────────────┤
│ + manageTrack()
│ + viewStats()
│ + replyMessages()
└──────────────┘
```

---

## 2. Diagramme de Cas d'Utilisation

### 2.1 Vue Publique

```
                          ┌─────────────────┐
                          │   Visiteur      │
                          └─────────────────┘
                                  │
                 ┌────────────────┼────────────────┐
                 │                │                │
            ┌────▼────┐      ┌────▼────┐     ┌────▼────┐
            │Voir Home│      │Voir Shop │    │Voir About│
            └─────────┘      └─────────┘     └─────────┘
                 │                │                │
            ┌────▼────┐      ┌────▼────┐     ┌────▼────┐
            │Voir Hero │     │Filtrer  │    │Lire Bio │
            │Voir Galerie   │Produits │    │Contacter│
            └─────────┘      └─────────┘     └─────────┘
                                   │
                              ┌────▼──────────┐
                              │Remplir Formulaire│
                              ├──────────────┤
                              │- Nom          │
                              │- Email        │
                              │- Message      │
                              │- Upload file  │
                              └───────────────┘
                                   │
                              ┌────▼──────────┐
                              │ Soumettre     │
                              │ (CSRF protégé)
                              └───────────────┘
```

### 2.2 Vue Admin

```
                          ┌─────────────────┐
                          │   Admin         │
                          └─────────────────┘
                                  │
                 ┌────────────────┼────────────────┐
                 │                │                │
            ┌────▼────┐      ┌────▼────────┐  ┌────▼────┐
            │Login    │      │Dashboard    │  │Messages │
            └─────────┘      └─────────────┘  └─────────┘
                 │                │                │
        (Auth sécurisée)     ┌────┴─────┐     ┌────┴────┐
                             │           │     │         │
                        ┌────▼────┐ ┌───▼──┐ ┌─▼─┐  ┌──▼─┐
                        │Add Track│ │Edit │ │Del│  │Voir│
                        │        │ │Track│ │   │  │    │
                        └────────┘ └────┘ └───┘  └────┘
                             │       │     │       │
                        (Validé)  (Edit)(Audit)  (Download)
```

---

## 3. Diagramme de Flux de Données

### 3.1 Flux Authentification

```
Visiteur            Login.php          Security.php           BD
    │                  │                   │                   │
    ├─ Formulaire ────>│                   │                   │
    │  (username/pw)   │                   │                   │
    │                  ├─ verifyCSRF() ──>│                   │
    │                  │<─ token OK ──────┤                   │
    │                  │                   │                   │
    │                  ├─ checkRateLimit()->│                  │
    │                  │<─ OK/Blocked ────┤                   │
    │                  │                   │                   │
    │                  ├─ Prepared query ────────────────────>│
    │                  │<─ User record ──────────────────────┤
    │                  │                   │                   │
    │                  ├─ verifyPassword()─>│                   │
    │                  │<─ true/false ─────┤                   │
    │                  │                   │                   │
    │                  ├─ Session setup ──>│                   │
    │                  │  (regenerate ID)  │                   │
    │                  │                   │                   │
    │<─ Redirect ──────┤                   │                   │
    │  /dashboard      │                   │                   │
```

### 3.2 Flux Création de Track

```
Admin               Add_Track.php          Security.php           BD
  │                    │                       │                   │
  ├─ Form Submit ──>   │                       │                   │
  │  (title, file,     │                       │                   │
  │   image, etc)      │                       │                   │
  │                    ├─ requireLogin() ─────>│                   │
  │                    │<─ isLoggedIn() ──────┤                   │
  │                    │                       │                   │
  │                    ├─ verifyCSRF() ──────>│                   │
  │                    │<─ token OK ──────────┤                   │
  │                    │                       │                   │
  │                    ├─ validateFileUpload()→│                   │
  │                    │<─ ext + MIME OK ─────┤                   │
  │                    │                       │                   │
  │                    ├─ generateSafeFilename()→│                 │
  │                    │<─ safe_name_xxxx.mp3──┤                 │
  │                    │                       │                   │
  │                    ├─ move_uploaded_file()─>│                 │
  │                    │<─ success ────────────┤                 │
  │                    │                       │                   │
  │                    ├─ Prepared INSERT ───────────────────>│
  │                    │<─ success ───────────────────────────┤
  │                    │                       │                   │
  │                    ├─ logSecurityEvent() ──────────────>  │
  │                    │  ("TRACK_CREATED")    │               │
  │                    │                       │                   │
  │<─ Redirect ────────┤                       │                   │
  │  /shop            │                       │                   │
```

### 3.3 Flux Contact Message

```
Visiteur            Contact.php         Security.php           BD
   │                   │                   │                   │
   ├─ Form Submit ───>│                   │                   │
   │ (nom, email,     │                   │                   │
   │  msg, file)      │                   │                   │
   │                  ├─ verifyCSRF() ───>│                   │
   │                  │<─ OK ─────────────┤                   │
   │                  │                   │                   │
   │                  ├─ validateEmail() ─>│                   │
   │                  │<─ valid ──────────┤                   │
   │                  │                   │                   │
   │                  ├─ validateFileUpload()│                 │
   │                  │<─ ext + MIME OK ──┤                   │
   │                  │                   │                   │
   │                  ├─ generateSafeFilename()               │
   │                  │<─ safe_name ──────┤                   │
   │                  │                   │                   │
   │                  ├─ Prepared INSERT ────────────────>│
   │                  │<─ success ────────────────────────┤
   │                  │                   │                   │
   │<─ Merci message ─┤                   │                   │
   │                  │                   │                   │
   │                  │ (ADMIN reçoit email)
```

---

## 4. Diagramme de Séquence - Login Admin

```
Actor               Browser           App              DB
  │                   │                │                │
  ├─ Saisir creds ──>│                 │                │
  │                  ├─ POST form ───>│                │
  │                  │                 ├─ CSRF check ──┐│
  │                  │                 │<─ valid ──────┐│
  │                  │                 ├─ Rate limit ──┐│
  │                  │                 │<─ OK ─────────┐│
  │                  │                 ├─ Prepared query┐
  │                  │                 │                ├─>│
  │                  │                 │<─ user record  │<┤
  │                  │                 ├─ verify pwd ──┐│
  │                  │                 │<─ match ──────┐│
  │                  │                 ├─ Session ─────┐│
  │                  │                 │  - id regen   │
  │                  │                 │  - IP store   │
  │                  │                 │  - timeout set│
  │                  │<─ 303 redirect ─┤                │
  │                  │  /dashboard    │                │
  │<─ Dashboard ────┤                 │                │
```

---

## 5. Diagramme de Flux de Sécurité

```
Requête Entrante
      │
      ▼
┌─────────────────────┐
│ CSRF Token Check    │
│ (validate token)    │
└─────────────────────┘
      │ ✅ OK
      ▼
┌─────────────────────┐
│ Rate Limiting       │
│ (IP-based counter)  │
└─────────────────────┘
      │ ✅ OK
      ▼
┌─────────────────────┐
│ Session Integrity   │
│ (IP + timeout)      │
└─────────────────────┘
      │ ✅ OK
      ▼
┌─────────────────────┐
│ Input Validation    │
│ (type + length)     │
└─────────────────────┘
      │ ✅ OK
      ▼
┌─────────────────────┐
│ Prepared Statement  │
│ (SQL injection stop)│
└─────────────────────┘
      │ ✅ OK
      ▼
┌─────────────────────┐
│ File Upload Check   │
│ (ext + MIME type)   │
└─────────────────────┘
      │ ✅ OK
      ▼
┌─────────────────────┐
│ Output Encoding     │
│ (htmlspecialchars)  │
└─────────────────────┘
      │ ✅ OK
      ▼
┌─────────────────────┐
│ Log Event           │
│ (audit trail)       │
└─────────────────────┘
      │
      ▼
   Traité
```

---

## 6. Diagramme Entité-Relation (MCD)

```
┌─────────────┐
│   ADMINS    │
├─────────────┤
│ id (PK)     │
│ username    │
│ password    │
│ created_at  │
└─────────────┘
       │
       │ (1:N)
       │ gère
       │
       ▼
┌─────────────────────┐
│     TRACKS          │
├─────────────────────┤
│ id (PK)             │
│ title               │
│ artist              │
│ description         │
│ file (WAV/MP3)      │
│ image_url           │
│ year                │
│ genre               │
│ soundcloud_url      │
│ created_at          │
│ updated_at          │
└─────────────────────┘

┌─────────────────┐
│   MESSAGES      │
├─────────────────┤
│ id (PK)         │
│ name            │
│ email           │
│ subject         │
│ message         │
│ file_url        │
│ status          │
│ created_at      │
│ updated_at      │
└─────────────────┘
```

### Cardinalités:
- **ADMINS 1:N TRACKS** - Un admin peut gérer plusieurs tracks
- **MESSAGES 1:1** - Pas de relation directe (messages publics)

---

## 7. Diagramme Architecture - 3 Tiers

```
┌─────────────────────────────────────────────────────────┐
│                  PRESENTATION TIER                      │
│  (Front-End - Navigateur Client)                        │
│                                                         │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐ │
│  │   Public     │  │   Admin      │  │   Mobile    │ │
│  │   Pages      │  │  Dashboard   │  │   Responsive│ │
│  └──────────────┘  └──────────────┘  └──────────────┘ │
│                                                         │
│  ┌───────────────────────────────────────────────────┐ │
│  │ HTML5 | CSS3 | JavaScript (Vanilla)              │ │
│  └───────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘
                          △
                          │ HTTP/HTTPS
                          ▼
┌─────────────────────────────────────────────────────────┐
│                  BUSINESS TIER                          │
│  (Back-End - PHP Logic)                                 │
│                                                         │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐ │
│  │  Routing     │  │  Controllers │  │   Security  │ │
│  │  (index.php) │  │  (admin/*)   │  │   (auth)    │ │
│  └──────────────┘  └──────────────┘  └──────────────┘ │
│                                                         │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐ │
│  │  Models      │  │   Functions  │  │  Validation │ │
│  │(functions.php)  │ (db.php)     │  │ (security)  │ │
│  └──────────────┘  └──────────────┘  └──────────────┘ │
│                                                         │
│  ┌───────────────────────────────────────────────────┐ │
│  │ PHP 8.2 | 265+ lignes sécurité | 365+ utilitaires│ │
│  └───────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘
                          △
                          │ Query/Result
                          ▼
┌─────────────────────────────────────────────────────────┐
│                  DATA TIER                              │
│  (Base de Données)                                      │
│                                                         │
│  ┌────────────────────────────────────────────────────┐│
│  │               MySQL 8.0+                            ││
│  ├────────────────────────────────────────────────────┤│
│  │ ┌──────────┐  ┌────────┐  ┌──────────┐             ││
│  │ │ ADMINS   │  │ TRACKS │  │ MESSAGES │             ││
│  │ │ (users)  │  │(content)  │(contact) │             ││
│  │ └──────────┘  └────────┘  └──────────┘             ││
│  │                                                     ││
│  │ Optimisé: Index, Prepared Statements, Transactions ││
│  └────────────────────────────────────────────────────┘│
└─────────────────────────────────────────────────────────┘
```

---

## 8. Diagramme État - Session Admin

```
                    Non authentifié
                          │
                          │ Aller /admin/login.php
                          ▼
                    ┌──────────────┐
                    │  Login Page  │
                    │  (formulaire)│
                    └──────────────┘
                          │
                          │ Soumettre
                          ▼
                    ┌──────────────┐
                    │  Validation  │
                    │  (CSRF, pwd) │
                    └──────────────┘
                     /      │      \
           ❌ CSRF  / ❌ pwd │ ✅ OK  \
                  /          │         \
            Erreur       Erreur    ┌─────────────┐
              │            │       │  Authentifié│
              └────────────┴──────>│ (session)   │
                                   └─────────────┘
                                         │
                                         │ (IP, timeout)
                                         ▼
                                   ┌─────────────┐
                                   │   Actif     │
                                   │ (dashboard) │
                                   └─────────────┘
                                         │
                  ┌──────────┬───────────┴──────────┬──────────┐
                  │ Timeout  │ IP change    Logout  │ Erreur   │
                  │ 30min    │ détecté              │          │
                  ▼          ▼                      ▼          ▼
            ┌─────────────────────────────────────────────────┐
            │    Authentification Invalidée                    │
            │    Redirection /admin/login.php                  │
            └─────────────────────────────────────────────────┘
```

---

## 9. Diagramme Déploiement

```
┌───────────────────────────────────────────────────┐
│           ENVIRONNEMENT PRODUCTION                │
├───────────────────────────────────────────────────┤
│                                                   │
│  ┌─────────────────────────────────────────────┐ │
│  │   Apache 2.4 + PHP 8.2 + SSL/TLS           │ │
│  │  ┌──────────────────────────────────────┐  │ │
│  │  │ Domaine: artist.portfolio.com        │  │ │
│  │  │ Port: 443 (HTTPS)                    │  │ │
│  │  │ .htaccess: Sécurité + Headers        │  │ │
│  │  └──────────────────────────────────────┘  │ │
│  └─────────────────────────────────────────────┘ │
│                     │                             │
│                     │ MySQL Query                 │
│                     ▼                             │
│  ┌─────────────────────────────────────────────┐ │
│  │   MySQL 8.0 Database                       │ │
│  │  ┌──────────────────────────────────────┐  │ │
│  │  │ 3 tables: admins, tracks, messages   │  │ │
│  │  │ Non-root user: portfolio_user        │  │ │
│  │  │ Backups: daily, automated           │  │ │
│  │  └──────────────────────────────────────┘  │ │
│  └─────────────────────────────────────────────┘ │
│                                                   │
│  ┌─────────────────────────────────────────────┐ │
│  │   Stockage Fichiers                         │ │
│  │  ┌──────────────────────────────────────┐  │ │
│  │  │ /assets/uploads/                     │  │ │
│  │  │ - audio/ (MP3/WAV sécurisés)        │  │ │
│  │  │ - demos/ (fichiers contact)          │  │ │
│  │  │ - images/ (photos produits)         │  │ │
│  │  │ Permissions: 755 dir, 644 files    │  │ │
│  │  └──────────────────────────────────────┘  │ │
│  └─────────────────────────────────────────────┘ │
│                                                   │
│  ┌─────────────────────────────────────────────┐ │
│  │   Logs & Monitoring                         │ │
│  │  ┌──────────────────────────────────────┐  │ │
│  │  │ /logs/security.log (audit trail)    │  │ │
│  │  │ /logs/access.log (Apache)            │  │ │
│  │  │ /logs/error.log (PHP errors)        │  │ │
│  │  │ Monitored & rotated daily           │  │ │
│  │  └──────────────────────────────────────┘  │ │
│  └─────────────────────────────────────────────┘ │
│                                                   │
└───────────────────────────────────────────────────┘
```

---

**Fin des schémas UML & Architecture**
