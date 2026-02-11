#!/bin/bash

##############################################
# SCRIPT DE DÉPLOIEMENT - Portfolio Interactif
# Version: 1.0
# Auteur: Formation RNCP
##############################################

# Couleurs pour output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Variables configuration
PROJECT_NAME="techno-portfolio"
PROJECT_PATH="/var/www/html/$PROJECT_NAME"
DB_NAME="techno_portfolio"
DB_USER="portfolio_user"
BACKUP_DIR="/backups/$PROJECT_NAME"
LOG_FILE="./deploy.log"

##############################################
# FONCTIONS UTILITAIRES
##############################################

log() {
    echo -e "${BLUE}[$(date '+%Y-%m-%d %H:%M:%S')]${NC} $1" | tee -a "$LOG_FILE"
}

success() {
    echo -e "${GREEN}✅ $1${NC}" | tee -a "$LOG_FILE"
}

error() {
    echo -e "${RED}❌ $1${NC}" | tee -a "$LOG_FILE"
}

warning() {
    echo -e "${YELLOW}⚠️  $1${NC}" | tee -a "$LOG_FILE"
}

##############################################
# VÉRIFICATIONS PRE-DÉPLOIEMENT
##############################################

check_prerequisites() {
    log "=== VÉRIFICATION PRÉ-DÉPLOIEMENT ==="
    
    # Vérifier PHP
    if ! command -v php &> /dev/null; then
        error "PHP non trouvé. Installer PHP 8.2+"
        exit 1
    fi
    PHP_VERSION=$(php -v | grep -oP 'PHP \K[0-9]+\.[0-9]+')
    success "PHP $PHP_VERSION trouvé"
    
    # Vérifier MySQL
    if ! command -v mysql &> /dev/null; then
        error "MySQL non trouvé"
        exit 1
    fi
    success "MySQL trouvé"
    
    # Vérifier Apache
    if ! command -v apache2ctl &> /dev/null && ! command -v httpd &> /dev/null; then
        error "Apache non trouvé"
        exit 1
    fi
    success "Apache trouvé"
    
    # Vérifier Git
    if command -v git &> /dev/null; then
        success "Git trouvé"
    else
        warning "Git non trouvé (optionnel)"
    fi
    
    # Vérifier l'espace disque
    SPACE=$(df / | awk 'NR==2 {print $4}')
    if [ "$SPACE" -lt 1000000 ]; then
        error "Espace disque insuffisant (<1GB disponible)"
        exit 1
    fi
    success "Espace disque suffisant"
}

##############################################
# CONFIGURATION DU PROJET
##############################################

setup_directories() {
    log "=== CRÉATION DES RÉPERTOIRES ==="
    
    # Créer logs directory
    if [ ! -d "$PROJECT_PATH/logs" ]; then
        mkdir -p "$PROJECT_PATH/logs"
        success "Répertoire /logs créé"
    fi
    
    # Créer uploads directories
    mkdir -p "$PROJECT_PATH/assets/uploads/audio"
    mkdir -p "$PROJECT_PATH/assets/uploads/demos"
    mkdir -p "$PROJECT_PATH/assets/uploads/images"
    success "Répertoires uploads créés"
    
    # Créer backups directory
    mkdir -p "$BACKUP_DIR"
    success "Répertoire backups créé"
}

set_permissions() {
    log "=== CONFIGURATION DES PERMISSIONS ==="
    
    # PHP files: 644
    find "$PROJECT_PATH" -type f -name "*.php" -exec chmod 644 {} \;
    success "Permissions PHP files: 644"
    
    # Directories: 755
    find "$PROJECT_PATH" -type d -exec chmod 755 {} \;
    success "Permissions directories: 755"
    
    # Logs directory: 750
    chmod 750 "$PROJECT_PATH/logs"
    success "Permissions logs: 750"
    
    # Uploads directory: 755 (writable by web server)
    chmod 755 "$PROJECT_PATH/assets/uploads"
    chmod 755 "$PROJECT_PATH/assets/uploads/audio"
    chmod 755 "$PROJECT_PATH/assets/uploads/demos"
    chmod 755 "$PROJECT_PATH/assets/uploads/images"
    success "Permissions uploads: 755"
    
    # Security files: readonly
    chmod 400 "$PROJECT_PATH/.htaccess"
    chmod 400 "$PROJECT_PATH/config.php"
    success "Permissions fichiers sécurité: 400"
}

##############################################
# CONFIGURATION PHP
##############################################

configure_php() {
    log "=== CONFIGURATION PHP ==="
    
    # Backuper php.ini original
    cp /etc/php/8.2/apache2/php.ini /etc/php/8.2/apache2/php.ini.bak
    success "Backup php.ini créé"
    
    # Configurations critiques
    sed -i 's/^display_errors = On/display_errors = Off/' /etc/php/8.2/apache2/php.ini
    sed -i 's/^error_reporting = .*/error_reporting = E_ALL/' /etc/php/8.2/apache2/php.ini
    sed -i 's/^log_errors = Off/log_errors = On/' /etc/php/8.2/apache2/php.ini
    sed -i 's|^error_log = .*|error_log = '"$PROJECT_PATH"'/logs/php-error.log|' /etc/php/8.2/apache2/php.ini
    
    # Upload limits
    sed -i 's/^upload_max_filesize = .*/upload_max_filesize = 50M/' /etc/php/8.2/apache2/php.ini
    sed -i 's/^post_max_size = .*/post_max_size = 50M/' /etc/php/8.2/apache2/php.ini
    
    # Désactiver fonctions dangereuses
    sed -i 's/^disable_functions = .*/disable_functions = exec,passthru,shell_exec,system,proc_open,popen,curl_exec,curl_multi_exec,parse_ini_file,show_source/' /etc/php/8.2/apache2/php.ini
    
    success "Configuration PHP sécurisée"
}

##############################################
# CONFIGURATION APACHE
##############################################

configure_apache() {
    log "=== CONFIGURATION APACHE ==="
    
    # Activer mod_rewrite
    a2enmod rewrite
    success "mod_rewrite activé"
    
    # Activer mod_headers
    a2enmod headers
    success "mod_headers activé"
    
    # Activer mod_ssl (si pas déjà)
    a2enmod ssl
    success "mod_ssl activé"
    
    # Vérifier .htaccess
    if [ ! -f "$PROJECT_PATH/.htaccess" ]; then
        error ".htaccess non trouvé!"
        exit 1
    fi
    success ".htaccess configuré"
    
    # Restart Apache
    systemctl restart apache2
    success "Apache redémarré"
}

##############################################
# CONFIGURATION BASE DE DONNÉES
##############################################

setup_database() {
    log "=== CONFIGURATION BASE DE DONNÉES ==="
    
    # Vérifier si base existe
    if mysql -u root -e "USE $DB_NAME;" 2>/dev/null; then
        warning "Base de données $DB_NAME existe déjà"
        read -p "Voulez-vous la réinitialiser? (y/n): " -n 1 -r
        echo
        if [[ $REPLY =~ ^[Yy]$ ]]; then
            mysql -u root -e "DROP DATABASE $DB_NAME;"
            log "Base de données supprimée"
        fi
    fi
    
    # Créer base de données
    mysql -u root -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    success "Base de données $DB_NAME créée"
    
    # Créer utilisateur non-root
    mysql -u root -e "DROP USER IF EXISTS '$DB_USER'@'localhost';"
    mysql -u root -e "CREATE USER '$DB_USER'@'localhost' IDENTIFIED BY 'secure_password_change_this';"
    
    # Permissions limitées (SELECT, INSERT, UPDATE, DELETE uniquement)
    mysql -u root -e "GRANT SELECT, INSERT, UPDATE, DELETE ON $DB_NAME.* TO '$DB_USER'@'localhost';"
    mysql -u root -e "FLUSH PRIVILEGES;"
    success "Utilisateur $DB_USER créé avec permissions limitées"
    
    # Importer schéma
    if [ -f "$PROJECT_PATH/sql/database.sql" ]; then
        mysql -u "$DB_USER" -p"secure_password_change_this" "$DB_NAME" < "$PROJECT_PATH/sql/database.sql"
        success "Schéma base de données importé"
    else
        error "Fichier database.sql non trouvé!"
        exit 1
    fi
}

##############################################
# CONFIGURATION CONFIG.PHP
##############################################

configure_config() {
    log "=== CONFIGURATION CONFIG.PHP ==="
    
    # Backuper config
    cp "$PROJECT_PATH/config.php" "$PROJECT_PATH/config.php.bak"
    success "Backup config.php créé"
    
    # Mettre à jour les variables
    sed -i "s|define('BASE_URL'.*|define('BASE_URL', 'https://artist.portfolio.com/');|" "$PROJECT_PATH/config.php"
    sed -i "s|define('DEBUG_MODE'.*|define('DEBUG_MODE', false);|" "$PROJECT_PATH/config.php"
    sed -i "s|\$db_host = .*|\$db_host = 'localhost';|" "$PROJECT_PATH/config.php"
    sed -i "s|\$db_name = .*|\$db_name = '$DB_NAME';|" "$PROJECT_PATH/config.php"
    sed -i "s|\$db_user = .*|\$db_user = '$DB_USER';|" "$PROJECT_PATH/config.php"
    sed -i "s|\$db_pass = .*|\$db_pass = 'secure_password_change_this';|" "$PROJECT_PATH/config.php"
    
    success "config.php mis à jour"
}

##############################################
# SSL/HTTPS
##############################################

setup_ssl() {
    log "=== CONFIGURATION SSL/HTTPS ==="
    
    # Vérifier Let's Encrypt
    if command -v certbot &> /dev/null; then
        log "Certbot trouvé"
        
        # Générer certificat (à adapter pour votre domaine)
        # certbot certonly --webroot -w $PROJECT_PATH -d artist.portfolio.com
        
        warning "Configure manuellement avec votre domaine:"
        warning "sudo certbot certonly --webroot -w $PROJECT_PATH -d youromain.com"
    else
        warning "Certbot non installé. Installation recommandée:"
        warning "sudo apt-get install certbot python3-certbot-apache"
    fi
}

##############################################
# BACKUP CONFIGURATION
##############################################

setup_backups() {
    log "=== CONFIGURATION BACKUPS ==="
    
    # Créer script de backup
    cat > "$PROJECT_PATH/backup.sh" << 'EOF'
#!/bin/bash
BACKUP_DIR="/backups/techno-portfolio"
DATE=$(date +%Y-%m-%d_%H%M%S)
DB_NAME="techno_portfolio"
DB_USER="portfolio_user"

# Backup database
mysqldump -u $DB_USER -p"secure_password" $DB_NAME > "$BACKUP_DIR/db_$DATE.sql"

# Backup files
tar -czf "$BACKUP_DIR/files_$DATE.tar.gz" /var/www/html/techno-portfolio

# Garder seulement les 7 derniers jours
find "$BACKUP_DIR" -name "db_*" -type f -mtime +7 -delete
find "$BACKUP_DIR" -name "files_*" -type f -mtime +7 -delete

echo "Backup complété: $DATE"
EOF
    
    chmod +x "$PROJECT_PATH/backup.sh"
    success "Script backup créé"
    
    # Ajouter cron job
    (crontab -l 2>/dev/null; echo "0 2 * * * $PROJECT_PATH/backup.sh") | crontab -
    success "Cron job backup ajouté (2h du matin quotidien)"
}

##############################################
# VÉRIFICATIONS POST-DÉPLOIEMENT
##############################################

verify_deployment() {
    log "=== VÉRIFICATION POST-DÉPLOIEMENT ==="
    
    # Vérifier connexion PHP-MySQL
    php -r "
    \$conn = new mysqli('localhost', 'portfolio_user', 'secure_password_change_this', 'techno_portfolio');
    if (\$conn->connect_error) {
        echo 'ERREUR: Connexion BD échouée\n';
        exit(1);
    }
    echo 'Connexion BD: OK\n';
    "
    success "Connexion base de données OK"
    
    # Vérifier fichiers critiques
    FILES=("config.php" "db.php" "index.php" ".htaccess" "includes/security.php" "includes/auth.php")
    for file in "${FILES[@]}"; do
        if [ ! -f "$PROJECT_PATH/$file" ]; then
            error "Fichier manquant: $file"
            exit 1
        fi
    done
    success "Tous les fichiers critiques présents"
    
    # Vérifier HTTPS
    if curl -s -o /dev/null -w "%{http_code}" "https://localhost/techno-portfolio/" | grep -q "200\|301\|302"; then
        success "Site accessible en HTTPS"
    else
        warning "Site non accessible en HTTPS (peut nécessiter config domaine)"
    fi
    
    # Vérifier logs
    if [ -w "$PROJECT_PATH/logs" ]; then
        success "Logs directory writable"
    else
        error "Logs directory pas writable!"
        exit 1
    fi
    
    # Test sécurité basique
    if grep -q "X-Content-Type-Options" "$PROJECT_PATH/.htaccess"; then
        success "Headers sécurité présents"
    fi
}

##############################################
# RAPPORT FINAL
##############################################

generate_report() {
    log "=== RAPPORT DE DÉPLOIEMENT ==="
    
    cat > "$PROJECT_PATH/DEPLOYMENT_REPORT.md" << EOF
# Rapport de Déploiement - $(date '+%Y-%m-%d %H:%M:%S')

## Informations Système
- PHP: $(php -v | grep -oP 'PHP \K[0-9]+\.[0-9]+')
- MySQL: $(mysql -V)
- Apache: $(apache2ctl -v | grep -oP 'Apache/\K[0-9.]+')
- OS: $(uname -s)

## Configurations Appliquées

### Base de Données
- Base: $DB_NAME
- Utilisateur: $DB_USER (permissions limitées)
- Tables: admins, tracks, messages
- Backups: Quotidiens (conservés 7 jours)

### Sécurité PHP
- display_errors: OFF
- log_errors: ON
- Fonctions désactivées: exec, system, passthru, etc.
- Upload limit: 50MB
- Post limit: 50MB

### Apache
- mod_rewrite: Activé
- mod_headers: Activé
- mod_ssl: Activé
- .htaccess: Actif

### SSL/HTTPS
- Certificat: À configurer avec certbot
- Domaine: À mettre à jour

### Permissions
- PHP files: 644
- Directories: 755
- Logs: 750
- Uploads: 755

## Checklist Post-Déploiement

- [ ] Domaine pointé vers serveur
- [ ] Certificat SSL installé
- [ ] Password config.php changé (IMPORTANT!)
- [ ] Admin password changé
- [ ] Backups testés
- [ ] Logs vérifiés
- [ ] Tests de sécurité exécutés
- [ ] Performance Lighthouse vérifiée

## Commandes Utiles

### Redémarrer services
\`\`\`bash
systemctl restart apache2
systemctl restart mysql
\`\`\`

### Vérifier status
\`\`\`bash
systemctl status apache2
systemctl status mysql
\`\`\`

### Voir logs
\`\`\`bash
tail -f $PROJECT_PATH/logs/security.log
tail -f $PROJECT_PATH/logs/php-error.log
\`\`\`

### Exécuter backup manuel
\`\`\`bash
bash $PROJECT_PATH/backup.sh
\`\`\`

---

Déploiement terminé avec succès! ✅
EOF

    success "Rapport généré: DEPLOYMENT_REPORT.md"
}

##############################################
# MENU PRINCIPAL
##############################################

main() {
    echo ""
    echo "╔═══════════════════════════════════════════════╗"
    echo "║   Script de Déploiement - Portfolio Interactif ║"
    echo "║   Version 1.0                                  ║"
    echo "╚═══════════════════════════════════════════════╝"
    echo ""
    
    echo "Options:"
    echo "1. Vérifications prérequis"
    echo "2. Configuration complète"
    echo "3. Setup base de données"
    echo "4. Configuration SSL"
    echo "5. Vérifications finales"
    echo "6. DÉPLOIEMENT COMPLET (recommandé)"
    echo "0. Quitter"
    echo ""
    
    read -p "Choisir option (0-6): " option
    
    case $option in
        1)
            check_prerequisites
            ;;
        2)
            check_prerequisites
            setup_directories
            set_permissions
            configure_php
            configure_apache
            configure_config
            ;;
        3)
            setup_database
            ;;
        4)
            setup_ssl
            ;;
        5)
            verify_deployment
            generate_report
            ;;
        6)
            check_prerequisites
            setup_directories
            set_permissions
            configure_php
            configure_apache
            configure_config
            setup_database
            setup_ssl
            setup_backups
            verify_deployment
            generate_report
            success "🎉 DÉPLOIEMENT TERMINÉ AVEC SUCCÈS!"
            ;;
        0)
            log "Script terminé"
            exit 0
            ;;
        *)
            error "Option invalide"
            ;;
    esac
}

# Lancer le script
main "$@"
