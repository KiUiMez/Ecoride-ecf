<?php
require './bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$pdo) {
    header('Location: ./profil.php');
    exit;
}

$covoiturageId = $_POST['covoiturage_id'] ?? '';
$note          = $_POST['note'] ?? '';

if (!ctype_digit($covoiturageId) || !ctype_digit($note)) {
    $_SESSION['error'] = "Données invalides.";
    header('Location: ./profil.php');
    exit;
}

$note = (int)$note;
if ($note < 1 || $note > 5) {
    $_SESSION['error'] = "La note doit être entre 1 et 5.";
    header('Location: ./profil.php');
    exit;
}

// Vérifier que l'utilisateur a une réservation sur ce trajet
$stmt = $pdo->prepare("
    SELECT c.user_id AS conducteur_id
    FROM reservations r
    JOIN covoiturages c ON c.id = r.covoiturage_id
    WHERE r.user_id = ? AND r.covoiturage_id = ?
");
$stmt->execute([$userId, $covoiturageId]);
$row = $stmt->fetch();

if (!$row) {
    $_SESSION['error'] = "Vous ne pouvez noter que les trajets que vous avez réservés.";
    header('Location: ./profil.php');
    exit;
}

$conducteurId = $row['conducteur_id'];

// Version simple : on écrase la note. (Évolution possible: moyenne)
$update = $pdo->prepare("UPDATE utilisateurs SET note_chauffeur = ? WHERE id = ?");
$update->execute([$note, $conducteurId]);

$_SESSION['success'] = "Note enregistrée. Merci pour votre retour.";
header('Location: ./profil.php');
exit;
