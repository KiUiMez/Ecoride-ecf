<?php
session_start();

// Constantes chemins InfinityFree (htdocs = racine)
define('DIR', __DIR__);
define('ROOT', __DIR__);
define('SRC', __DIR__ . '/src');
define('TEMPLATES', __DIR__ . '/templates');

// Activer erreurs (temporaire)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Charger config BDD
require SRC . '/config/config.php';

// Charger models + helpers
require SRC . '/models/UserModel.php';
require SRC . '/helpers/auth.php';

// Instance UserModel (dispo partout)
$userModel = new UserModel($pdo);
?>
