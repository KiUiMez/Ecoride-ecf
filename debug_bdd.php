<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$DB_HOST = 'sql204.infinityfree.com';
$DB_NAME = 'if0_40542842_ecoride';
$DB_USER = 'if0_40542842';

echo "<h2>🔍 DEBUG Connexion BDD</h2>";
echo "<strong>Host:</strong> $DB_HOST<br>";
echo "<strong>DB:</strong> $DB_NAME<br>";
echo "<strong>User:</strong> $DB_USER<br>";
echo "<strong>MDP:</strong> [TEST SANS + AVEC]<br><hr>";

// Test 1 : SANS mot de passe
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME", $DB_USER, '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "✅ SANS MOT DE PASSE → OK !";
} catch (Exception $e) {
    echo "<div style='color:red'>❌ SANS MDP : " . $e->getMessage() . "</div>";
}

// Test 2 : AVEC mot de passe vide différent
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME", $DB_USER, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "<div style='color:green'>✅ NULL MDP → OK !</div>";
} catch (Exception $e) {
    echo "<div style='color:red'>❌ NULL MDP : " . $e->getMessage() . "</div>";
}
?>
