<?php
require './bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Vérifier id dans l'URL
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: ./mes_trajets.php');
    exit;
}
$trajetId = (int) $_GET['id'];

// Supprimer uniquement si le trajet appartient à ce chauffeur
if ($pdo) {
    $stmt = $pdo->prepare("DELETE FROM covoiturages WHERE id = ? AND user_id = ?");
    $stmt->execute([$trajetId, $userId]);
}

$_SESSION['success'] = "Trajet supprimé (s'il vous appartenait).";
header('Location: ./mes_trajets.php');
exit;
