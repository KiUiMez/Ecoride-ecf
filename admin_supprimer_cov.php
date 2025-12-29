<?php
require './bootstrap.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ./connexion.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);
if ($id > 0 && $pdo) {
    // Supprimer réservations liées D'ABORD
    $pdo->prepare("DELETE FROM reservations WHERE covoiturage_id = ?")->execute([$id]);
    // Puis covoiturage
    $pdo->prepare("DELETE FROM covoiturages WHERE id = ?")->execute([$id]);
    $_SESSION['success'] = "Covoiturage supprimé";
}

header('Location: ./admin_covoiturages.php');
exit;
?>
