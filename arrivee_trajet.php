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

// Récupérer trajet + vérifier chauffeur + en_cours
$stmt = $pdo->prepare("
    SELECT c.*, u.role 
    FROM covoiturages c 
    JOIN utilisateurs u ON c.user_id = u.id 
    WHERE c.id = ? AND c.status = 'en_cours'
");
$stmt->execute([$trajetId]);
$trajet = $stmt->fetch();

if (!$trajet || $trajet['user_id'] != $userId) {
    header('Location: ./mes_trajets.php');
    exit;
}

// Action ARRIVÉE
if ($_POST && isset($_POST['arrivee'])) {
    $pdo->beginTransaction();
    try {
        // 1. Terminer trajet
        $stmt = $pdo->prepare("UPDATE covoiturages SET status = 'termine' WHERE id = ?");
        $stmt->execute([$trajetId]);
        
        // 2. TODO: Notifier passagers (US11)
        // 3. TODO: Créditer chauffeur (US11)
        
        $pdo->commit();
        $_SESSION['success'] = "Trajet terminé ! Passagers peuvent valider.";
        header('Location: ./mes_trajets.php');
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Erreur. Réessayez.";
        header('Location: ./mes_trajets.php');
        exit;
    }
}
?>

<main class="container py-5">
    <a href="./mes_trajets.php" class="btn btn-outline-secondary mb-4">← Retour trajets</a>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-success">
                <div class="card-body text-center py-5">
                    <i class="bi bi-flag-fill display-1 text-warning mb-4"></i>
                    <h2 class="mb-4 text-warning"><?= htmlspecialchars($trajet['titre']) ?></h2>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><strong>Départ :</strong></h6>
                            <p class="fs-5"><?= htmlspecialchars($trajet['depart']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6><strong><i class="bi bi-geo-alt-fill"></i> Arrivée :</strong></h6>
                            <p class="fs-5 text-success fw-bold"><?= htmlspecialchars($trajet['arrivee']) ?></p>
                        </div>
                    </div>
                    <p class="lead mb-4">
                        <i class="bi bi-check-circle"></i> 
                        Trajet en cours → Destination atteinte
                    </p>
                    
                    <form method="POST">
                        <button name="arrivee" class="btn btn-warning btn-lg px-5 py-3" 
                                onclick="return confirm('Confirmer arrivée ? Passagers notifiés.');">
                            <i class="bi bi-flag me-2"></i>
                            DESTINATION ATTEINTE
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
