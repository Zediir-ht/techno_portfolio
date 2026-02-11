#!/bin/bash
# ===========================================
# SECURITY CHECK SCRIPT
# ===========================================

echo "🔒 Techno Portfolio - Security Check"
echo "===================================="
echo ""

# Color codes
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

errors=0
warnings=0

# Function to check if file exists and has correct permissions
check_file_permissions() {
    local file=$1
    local expected_perms=$2
    
    if [ ! -f "$file" ]; then
        echo -e "${RED}✗ File not found: $file${NC}"
        ((errors++))
        return
    fi
    
    actual_perms=$(stat -c %a "$file" 2>/dev/null || stat -f %A "$file" 2>/dev/null)
    
    if [ "$actual_perms" = "$expected_perms" ]; then
        echo -e "${GREEN}✓ $file: $actual_perms${NC}"
    else
        echo -e "${YELLOW}⚠ $file: $actual_perms (expected $expected_perms)${NC}"
        ((warnings++))
    fi
}

# Function to check if directory exists
check_directory() {
    local dir=$1
    
    if [ -d "$dir" ]; then
        echo -e "${GREEN}✓ Directory exists: $dir${NC}"
    else
        echo -e "${RED}✗ Directory missing: $dir${NC}"
        ((errors++))
    fi
}

# Function to check if string exists in file
check_file_content() {
    local file=$1
    local search=$2
    local description=$3
    
    if grep -q "$search" "$file" 2>/dev/null; then
        echo -e "${GREEN}✓ $description${NC}"
    else
        echo -e "${RED}✗ $description${NC}"
        ((errors++))
    fi
}

echo "📁 Checking Directory Structure..."
check_directory "logs"
check_directory "assets/uploads/images"
check_directory "assets/uploads/audio"
check_directory "assets/uploads/demos"
echo ""

echo "🔐 Checking Critical Files..."
check_file_permissions "config.php" "644"
check_file_permissions "includes/auth.php" "644"
check_file_permissions "includes/security.php" "644"
check_file_permissions ".htaccess" "644"
echo ""

echo "🛡️  Checking Security Features..."
check_file_content "includes/security.php" "PASSWORD_BCRYPT" "Bcrypt password hashing"
check_file_content "includes/security.php" "hash_equals" "Timing attack prevention"
check_file_content "includes/security.php" "X-Content-Type-Options" "Security headers"
check_file_content "includes/auth.php" "verifySessionIntegrity" "Session integrity check"
check_file_content "config.php" "setSecurityHeaders" "Security headers enabled"
echo ""

echo "📋 Checking Database Connection..."
if [ -f "db.php" ]; then
    check_file_content "db.php" "mysqli" "Using MySQLi (prepared statements)"
    check_file_content "db.php" "prepare" "Prepared statements"
else
    echo -e "${RED}✗ db.php not found${NC}"
    ((errors++))
fi
echo ""

echo "🚀 Checking Configuration..."
check_file_content "config.php" "DEBUG_MODE" "Debug mode defined"
check_file_content "config.php" "MAX_UPLOAD_SIZE" "Upload size limit"
check_file_content "config.php" "SESSION_TIMEOUT" "Session timeout"
echo ""

echo "📊 SUMMARY"
echo "=========="
echo -e "${GREEN}Errors: $errors${NC}"
echo -e "${YELLOW}Warnings: $warnings${NC}"
echo ""

if [ $errors -eq 0 ]; then
    echo -e "${GREEN}✅ Security check passed!${NC}"
    exit 0
else
    echo -e "${RED}❌ Security check failed! Please fix the errors above.${NC}"
    exit 1
fi
