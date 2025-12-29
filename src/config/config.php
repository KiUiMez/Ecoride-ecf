<?php
$DB_HOST = 'sql204.infinityfree.com';
$DB_NAME = 'if0_40542842_ecoride';
$DB_USER = 'if0_40542842';
$DB_PASS = 'BPbWLeWBQY28n';  // ← REMPLACE !

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

$pdo = null;
try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    error_log("BDD Error: " . $e->getMessage());  // Log seulement
    $pdo = null;
}
?>
