<?php
/**
 * test_auth.php
 * Test de l'authentification
 */

require_once 'config.php';
require_once 'db.php';
require_once 'includes/security.php';
require_once 'includes/auth.php';

echo "<h1>🧪 TEST AUTHENTIFICATION</h1>";

// Teste la connexion DB
echo "<h2>1️⃣ Connexion DB</h2>";
if ($conn->connect_error) {
    echo "❌ Erreur DB: " . $conn->connect_error;
} else {
    echo "✅ Connecté à : " . DB_NAME;
}

// Teste si la table users existe
echo "<h2>2️⃣ Table Users</h2>";
$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $row = $result->fetch_assoc();
    echo "✅ Nombre d'users : " . $row['count'];
} else {
    echo "❌ Table users inexistante ou erreur : " . $conn->error;
}

// Affiche les users
echo "<h2>3️⃣ Users en Base</h2>";
$result = $conn->query("SELECT id, username FROM users");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "- ID: " . $row['id'] . " | Username: " . $row['username'] . "<br>";
    }
} else {
    echo "❌ Erreur : " . $conn->error;
}

// Teste la fonction authenticateUser
echo "<h2>4️⃣ Test authenticateUser()</h2>";
if (function_exists('authenticateUser')) {
    echo "✅ Fonction authenticateUser existe<br>";
    
    // Essaie de se connecter
    $test = authenticateUser($conn, 'admin', 'admin123');
    if ($test) {
        echo "✅ Connexion réussie !<br>";
        echo "Session ID: " . $_SESSION['admin_id'] . "<br>";
        echo "Session Username: " . $_SESSION['admin_username'] . "<br>";
    } else {
        echo "❌ Connexion échouée<br>";
    }
} else {
    echo "❌ Fonction authenticateUser N'EXISTE PAS";
}

// Teste sanitize
echo "<h2>5️⃣ Fonctions utilitaires</h2>";
if (function_exists('sanitize')) {
    echo "✅ sanitize() existe<br>";
} else {
    echo "❌ sanitize() N'EXISTE PAS";
}

if (function_exists('generateCSRFToken')) {
    echo "✅ generateCSRFToken() existe<br>";
} else {
    echo "❌ generateCSRFToken() N'EXISTE PAS";
}

?>