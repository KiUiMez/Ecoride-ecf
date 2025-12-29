<?php
$tests = [
    '',                    // Vide
    'ecoride123',          // Nouveau
    'infinityfree',        // Défault
    'if0_40542842',        // User
    'password',            // Commun
    '123456'               // Simple
];

echo "<h2>🔍 Test mot de passe automatique</h2>";
foreach ($tests as $pass) {
    try {
        $pdo = new PDO(
            'mysql:host=sql204.infinityfree.com;dbname=if0_40542842_ecoride;charset=utf8mb4', 
            'if0_40542842', 
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        echo "<div style='color:green;font-size:20px'>✅ TROUVÉ : '$pass'</div>";
        echo "<a href='./config.php?pass=".urlencode($pass)."' class='btn btn-success'>Utiliser ce mot de passe</a>";
        break;
    } catch (Exception $e) {
        echo "❌ $pass → KO<br>";
    }
}
?>
