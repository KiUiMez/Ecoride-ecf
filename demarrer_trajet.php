<?php
require './bootstrap.php';
include './templates/partials/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

$userId = $_SESSION['user_id'];
$trajetId = (int)($_GET['id'] ?? 0);

if (!$trajetId) {
    header('Location: ./mes_trajets.php');
    exit;
}

// Récupérer trajet + vérifier chauffeur
$stmt = $pdo->prepare("
    SELECT c.*, u.role 
    FROM covoiturages c 
    JOIN utilisateurs u ON c.user_id = u.id 
    WHERE c.id = ?
");
$stmt->execute([$trajetId]);
$trajet = $stmt->fetch();

if (!$trajet || $trajet['user_id'] != $userId) {
    header('Location: ./mes_trajets.php');
    exit;
}

// Action DÉMARRER
if ($_POST && isset($_POST['demarrer'])) {
    $stmt = $pdo->prepare("UPDATE covoiturages SET status = 'en_cours' WHERE id = ?");
    $stmt->execute([$trajetId]);
    $_SESSION['success'] = "Trajet démarré ! Les passagers ont été notifiés.";
    header('Location: ./mes_trajets.php');
    exit;
}
?>

<main class="container py-5">
    <a href="./mes_trajets.php" class="btn btn-outline-secondary mb-4">← Retour trajets</a>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <i class="bi bi-car-front-fill display-1 text-success mb-4"></i>
                    <h2 class="mb-4"><?= htmlspecialchars($trajet['titre']) ?></h2>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><strong>Départ :</strong></h6>
                            <p class="fs-5"><?= htmlspecialchars($trajet['depart']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6><strong>Arrivée :</strong></h6>
                            <p class="fs-5"><?= htmlspecialchars($trajet['arrivee']) ?></p>
                        </div>
                    </div>
                    <p class="lead mb-4">
                        <i class="bi bi-clock"></i> 
                        <?= date('d/m/Y à H:i', strtotime($trajet['date_depart'])) ?>
                    </p>
                    
                    <form method="POST">
                        <button name="demarrer" class="btn btn-success btn-lg px-5 py-3" 
                                onclick="return confirm('Démarrer ce trajet ? Les passagers seront notifiés.');">
                            <i class="bi bi-play-circle me-2"></i>
                            DÉMARRER LE TRAJET
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
