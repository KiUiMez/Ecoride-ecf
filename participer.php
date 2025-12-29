<?php
require './bootstrap.php';
include './templates/partials/header.php';

$ride_id = (int)($_GET['id'] ?? 0);
$ride = null;
$success = '';
$error = '';

if (!isset($_SESSION['user_id'])) {
    $error = "Connectez-vous pour réserver !";
} elseif ($pdo && $ride_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM covoiturages WHERE id = ? AND places_dispo > 0");
    $stmt->execute([$ride_id]);
    $ride = $stmt->fetch();
    
    if (!$ride) {
        $error = "Aucune place disponible !";
    }
}

if ($_POST && isset($_SESSION['user_id']) && $ride) {
    if ($_POST['confirm'] === 'oui') {
        // INSERT réservation + UPDATE places
       $stmt = $pdo->prepare("INSERT INTO reservations (user_id, covoiturage_id) VALUES (?, ?)");
if ($stmt->execute([$_SESSION['user_id'], $ride_id])) {
    $_SESSION['last_res_id'] = $pdo->lastInsertId(); // AJOUTER CETTE LIGNE
    $success = "Réservation confirmée ! ID: " . $pdo->lastInsertId();
}

    $ride = null; // Reset après action
}
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
                <a href="./covoiturages.php" class="btn btn-success w-100">Rechercher covoiturages</a>
            <?php elseif ($success): ?>
                <div class="alert alert-success text-center">
                    <i class="bi bi-check-circle fs-1 mb-3 d-block"></i>
                    <?= $success ?>
                </div>
                <div class="d-grid gap-2">
                    <a href="./profil.php" class="btn btn-success">Mes réservations</a>
                    <a href="./covoiturages.php" class="btn btn-outline-success">Nouveau covoiturage</a>
                </div>
            <?php else: ?>
                <!-- DOUBLE CONFIRMATION US 6 -->
                <div class="card shadow">
                    <div class="card-body p-5 text-center">
                        <i class="bi bi-person-check fs-1 text-success mb-4 d-block"></i>
                        <h2>Confirmer réservation</h2>
                        
                        <div class="alert alert-info mb-4">
                            <strong><?= htmlspecialchars($ride['titre']) ?></strong><br>
                            <?= htmlspecialchars($ride['depart']) ?> → <?= htmlspecialchars($ride['arrivee']) ?><br>
                            💰 <?= $ride['prix'] ?>€
                        </div>
                        
                        <form method="POST">
                            <div class="d-grid gap-3">
                                <button type="submit" name="confirm" value="oui" class="btn btn-success btn-lg" 
                                        onclick="return confirm('Confirmer ?')">
                                    <i class="bi bi-check-lg"></i> Réserver (<?= $ride['prix'] ?>€)
                                </button>
                                <a href="./covoiturage_detail.php?id=<?= $ride_id ?>" class="btn btn-outline-secondary btn-lg">
                                    <i class="bi bi-arrow-left"></i> Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
