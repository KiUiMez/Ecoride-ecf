<?php
require './bootstrap.php';

// Vérifications sécurité
if (!isset($_SESSION['user_id']) || !isset($_GET['id']) || !is_numeric($_GET['id']) || $_GET['id'] <= 0) {
    $_SESSION['error'] = "Accès invalide";
    header('Location: ./profil.php');
    exit;
}

$res_id = intval($_GET['id']);

// Vérifier réservation active + récupérer covoiturage_id
$stmt = $pdo->prepare("SELECT covoiturage_id FROM reservations WHERE id = ? AND user_id = ? AND statut = 'active'");
$stmt->execute([$res_id, $_SESSION['user_id']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row && $pdo) {
    try {
        $pdo->beginTransaction();
        
        // Libérer place
        $stmt = $pdo->prepare("UPDATE covoiturages SET places_dispo = places_dispo + 1 WHERE id = ?");
        $stmt->execute([$row['covoiturage_id']]);
        
        // Supprimer réservation
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ? AND user_id = ?");
        $stmt->execute([$res_id, $_SESSION['user_id']]);
        
        $pdo->commit();
        $_SESSION['success'] = "Réservation annulée !";
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Erreur : " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "Réservation introuvable ou déjà annulée";
}

header('Location: ./profil.php');
exit;
?>
