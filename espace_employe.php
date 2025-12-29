<?php
require './bootstrap.php';
include './templates/partials/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Vérifier rôle employé
$stmt = $pdo->prepare("SELECT role FROM utilisateurs WHERE id = ?");
$stmt->execute([$userId]);
if ($stmt->fetchColumn() !== 'employe') {
    $_SESSION['error'] = "Accès réservé aux employés.";
    header('Location: ./profil.php');
    exit;
}

// Traitement actions
if ($_POST) {
    if (isset($_POST['valider_avis'])) {
        $avisId = (int)$_POST['avis_id'];
        $stmt = $pdo->prepare("UPDATE avis SET valide = 1 WHERE id = ?");
        $stmt->execute([$avisId]);
        $_SESSION['success'] = "Avis validé !";
        header('Location: ./espace_employe.php');
        exit;
    }
    
    if (isset($_POST['refuser_avis'])) {
        $avisId = (int)$_POST['avis_id'];
        $stmt = $pdo->prepare("DELETE FROM avis WHERE id = ?");
        $stmt->execute([$avisId]);
        $_SESSION['success'] = "Avis refusé/supprimé.";
        header('Location: ./espace_employe.php');
        exit;
    }
}

// Récupérer avis à valider
$avis_non_valides = [];
$stmt = $pdo->prepare("
    SELECT a.*, c.titre, c.date_depart, 
           u.pseudo as passager, ch.pseudo as chauffeur
    FROM avis a
    JOIN covoiturages c ON a.covoiturage_id = c.id
    JOIN utilisateurs u ON a.user_id = u.id
    JOIN utilisateurs ch ON a.chauffeur_id = ch.id
    WHERE a.valide = 0
    ORDER BY a.created_at DESC
");
$stmt->execute();
$avis_non_valides = $stmt->fetchAll();

// Trajets problématiques
$problemes = [];
$stmt = $pdo->prepare("
    SELECT tp.*, c.titre, 
           u.pseudo as passager, ch.pseudo as chauffeur
    FROM trajets_problematiques tp
    JOIN covoiturages c ON tp.covoiturage_id = c.id
    JOIN utilisateurs u ON tp.user_id = u.id
    JOIN utilisateurs ch ON tp.chauffeur_id = ch.id
    WHERE tp.status = 'ouvert'
    ORDER BY tp.created_at DESC
");
$stmt->execute();
$problemes = $stmt->fetchAll();
?>

<main class="container py-5">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <h1 class="h3 mb-4">👥 Espace Employé</h1>

    <!-- AVIS À VALIDER US12 -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Avis à valider <span class="badge bg-light text-dark"><?= count($avis_non_valides) ?></span></h5>
        </div>
        <div class="card-body">
            <?php if (empty($avis_non_valides)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-check-circle fs-1 mb-3"></i>
                    <p>Aucun avis en attente de validation</p>
                </div>
            <?php else: ?>
                <?php foreach ($avis_non_valides as $avis): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1"><?= htmlspecialchars($avis['passager']) ?> ⭐ <?= $avis['note'] ?>/5 → <?= htmlspecialchars($avis['chauffeur']) ?></h6>
                                    <small class="text-muted">Trajet : <?= htmlspecialchars($avis['titre']) ?> (<?= date('d/m/Y', strtotime($avis['date_depart'])) ?>)</small>
                                    <?php if ($avis['commentaire']): ?>
                                        <p class="mt-2 mb-0 small bg-light p-2 rounded"><?= htmlspecialchars($avis['commentaire']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="ms-3">
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="avis_id" value="<?= $avis['id'] ?>">
                                        <button name="valider_avis" class="btn btn-sm btn-success me-1">✅ Valider</button>
                                        <button name="refuser_avis" class="btn btn-sm btn-danger">❌ Refuser</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- TRAJETS PROBLÉMATIQUES US12 -->
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">🚨 Trajets problématiques <span class="badge bg-danger"><?= count($problemes) ?></span></h5>
        </div>
        <div class="card-body">
            <?php if (empty($problemes)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-shield-check fs-1 mb-3"></i>
                    <p>Aucun trajet problématique signalé</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-warning">
                            <tr>
                                <th>Trajet</th>
                                <th>Passager</th>
                                <th>Chauffeur</th>
                                <th>Problème</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($problemes as $prob): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($prob['titre']) ?></strong></td>
                                    <td><?= htmlspecialchars($prob['passager']) ?></td>
                                    <td><?= htmlspecialchars($prob['chauffeur']) ?></td>
                                    <td><?= htmlspecialchars(substr($prob['description'], 0, 50)) ?>...</td>
                                    <td><small><?= date('d/m H:i', strtotime($prob['created_at'])) ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
