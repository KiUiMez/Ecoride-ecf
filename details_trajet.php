<?php
require './bootstrap.php';
include './templates/partials/header.php';

// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Vérifier id trajet dans l'URL
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: ./covoiturages.php');
    exit;
}
$trajetId = (int) $_GET['id'];

// Récupérer le trajet + conducteur + utilisateur connecté
$stmt = $pdo->prepare("
    SELECT c.*, u.pseudo as conducteur_pseudo, u.note_chauffeur,
           uu.credits
    FROM covoiturages c
    LEFT JOIN utilisateurs u ON c.user_id = u.id
    LEFT JOIN utilisateurs uu ON uu.id = ?
    WHERE c.id = ?
");
$stmt->execute([$userId, $trajetId]);
$trajet = $stmt->fetch();

if (!$trajet) {
    header('Location: ./covoiturages.php');
    exit;
}

$estConducteur = ($trajet['user_id'] == $userId);
$prix = (int)($trajet['prix'] ?? 0);
$creditsUser = (int)($trajet['credits'] ?? 0);
$placesDispo = (int)($trajet['places_dispo'] ?? 0);

$errors = [];

// US6 : DOUBLE CONFIRMATION + CRÉDITS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (isset($_POST['confirmer_reservation'])) {
        // Vérifications FINALES
        if ($estConducteur) {
            $errors[] = "Vous ne pouvez pas réserver votre propre trajet.";
        } elseif ($placesDispo <= 0) {
            $errors[] = "Plus de places disponibles.";
        } elseif ($creditsUser < $prix) {
            $errors[] = "Crédits insuffisants. Il vous faut {$prix} crédits.";
        } else {
            // 1. Vérifier double réservation
            $check = $pdo->prepare("SELECT id FROM reservations WHERE user_id = ? AND covoiturage_id = ?");
            $check->execute([$userId, $trajetId]);
            if ($check->fetch()) {
                $errors[] = "Vous avez déjà réservé ce trajet.";
            } else {
                // 2. TRANSACTION : Réservation + Déduire crédits + Décrémenter places
                $pdo->beginTransaction();
                try {
                    // Réservation
                    $insert = $pdo->prepare("
                        INSERT INTO reservations (user_id, covoiturage_id, date_reservation)
                        VALUES (?, ?, NOW())
                    ");
                    $insert->execute([$userId, $trajetId]);

                    // Déduire crédits utilisateur
                    $updateCredits = $pdo->prepare("UPDATE utilisateurs SET credits = credits - ? WHERE id = ?");
                    $updateCredits->execute([$prix, $userId]);

                    // Décrémenter places
                    $updatePlaces = $pdo->prepare("
                        UPDATE covoiturages SET places_dispo = places_dispo - 1 WHERE id = ?
                    ");
                    $updatePlaces->execute([$trajetId]);

                    $pdo->commit();
                    $_SESSION['success'] = "Réservation confirmée ! {$prix} crédits débités.";
                    header('Location: ./profil.php');
                    exit;
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $errors[] = "Erreur lors de la réservation. Réessayez.";
                }
            }
        }
    }
}
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="./covoiturages.php" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Retour covoiturages
            </a>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h2 class="h5 mb-0"><?= htmlspecialchars($trajet['titre']) ?></h2>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Départ :</strong> <?= htmlspecialchars($trajet['depart']) ?></p>
                            <p><strong>Arrivée :</strong> <?= htmlspecialchars($trajet['arrivee']) ?></p>
                            <p><strong>Date :</strong> <?= date('d/m/Y H:i', strtotime($trajet['date_depart'])) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Conducteur :</strong> <?= htmlspecialchars($trajet['conducteur_pseudo']) ?></p>
                            <p><strong>Note :</strong> <?= $trajet['note_chauffeur'] ?? 'N/A' ?>/5</p>
                            <p><strong>Vos crédits :</strong> <span class="badge bg-warning"><?= $creditsUser ?> crédits</span></p>
                            <p><strong>Prix trajet :</strong> <span class="badge bg-danger"><?= $prix ?> crédits</span></p>
                            <p><strong>Places :</strong> <span class="badge bg-success"><?= $placesDispo ?> dispo</span></p>
                        </div>
                    </div>
                    
                    <p><strong>Véhicule :</strong> 
                        <?= trim(($trajet['marque_voiture'] ?? '') . ' ' . ($trajet['modele_voiture'] ?? '')) 
                            ? htmlspecialchars(($trajet['marque_voiture'] ?? '') . ' ' . ($trajet['modele_voiture'] ?? '')) . ' (' . htmlspecialchars($trajet['energie_voiture'] ?? '') . ')'
                            : 'Non renseigné' ?>
                    </p>
                </div>
            </div>

            <!-- US6 : LOGIQUE BOUTONS AVANCÉE -->
            <div class="card shadow-sm">
                <div class="card-body text-center py-4">
                    <?php if ($estConducteur): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Vous êtes le conducteur.
                        </div>
                    <?php elseif ($placesDispo <= 0): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> Plus de places disponibles.
                        </div>
                    <?php elseif ($creditsUser < $prix): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle"></i> Crédits insuffisants (<?= $prix ?> requis).
                        </div>
                        <a href="./profil.php" class="btn btn-outline-primary">Gérer mes crédits</a>
                    <?php else: ?>
                        <?php if (isset($_POST['reserver'])): ?>
                            <!-- ÉTAPE 2 : CONFIRMATION FINALE US6 -->
                            <div class="alert alert-warning">
                                <h6>⚠️ Confirmation finale</h6>
                                <p><strong>Trajet :</strong> <?= htmlspecialchars($trajet['titre']) ?></p>
                                <p><strong>Prix :</strong> <strong><?= $prix ?> crédits</strong> (débités de votre solde)</p>
                                <p><strong>Places restantes après :</strong> <?= $placesDispo - 1 ?></p>
                            </div>
                            <form method="POST" class="d-inline">
                                <button name="confirmer_reservation" class="btn btn-danger w-100 mb-2" 
                                        onclick="return confirm('Confirmez-vous ? ' + <?= $prix ?> + ' crédits seront débités.')">
                                    <i class="bi bi-check-lg"></i> CONFIRMER (<?= $prix ?> crédits)
                                </button>
                            </form>
                            <a href="./details_trajet.php?id=<?= $trajetId ?>" class="btn btn-outline-secondary w-100">Annuler</a>
                        <?php else: ?>
                            <!-- ÉTAPE 1 : BOUTON RÉSERVER -->
                            <form method="POST">
                                <button name="reserver" class="btn btn-success w-100 fs-5 py-3">
                                    <i class="bi bi-person-plus"></i> Réserver (<?= $prix ?> crédits)
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
