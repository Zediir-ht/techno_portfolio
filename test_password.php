<?php
/**
 * test_password.php
 * Test du hash de mot de passe
 */

require_once 'config.php';
require_once 'db.php';
require_once 'includes/security.php';

echo "<h1>🔐 TEST MOT DE PASSE</h1>";

// Récupère l'admin en base
echo "<h2>1️⃣ Admin en Base</h2>";
$result = $conn->query("SELECT id, username, password FROM users WHERE username = 'admin' LIMIT 1");

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "✅ Admin trouvé<br>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Username: " . $user['username'] . "<br>";
    echo "Hash en base: " . $user['password'] . "<br>";
} else {
    echo "❌ Admin non trouvé";
    exit;
}

// Test password_verify
echo "<h2>2️⃣ Vérification password_verify()</h2>";

$passwords_to_test = [
    'admin123',
    'admin',
    'password',
    'test123'
];

foreach ($passwords_to_test as $pwd) {
    $result = password_verify($pwd, $user['password']);
    echo ($result ? "✅" : "❌") . " Password '$pwd' : " . ($result ? "VALIDE" : "INVALIDE") . "<br>";
}

// Crée un nouveau hash pour 'admin123'
echo "<h2>3️⃣ Générer un nouveau hash</h2>";
$new_hash = password_hash('admin123', PASSWORD_BCRYPT);
echo "Nouveau hash pour 'admin123' :<br>";
echo "<code>" . $new_hash . "</code><br><br>";

// Teste avec ce nouveau hash
echo "Vérification du nouveau hash :<br>";
$verify = password_verify('admin123', $new_hash);
echo ($verify ? "✅" : "❌") . " VALIDE<br><br>";

// Copie le hash
echo "<h2>4️⃣ À EXÉCUTER DANS phpMyAdmin</h2>";
echo "<code>";
echo "UPDATE users SET password = '" . $new_hash . "' WHERE username = 'admin';";
echo "</code>";

?>