<?php
require './bootstrap.php';
include './templates/partials/header.php';

// Vérifier admin via le même système que admin.php
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ./admin.php');
    exit;
}

$covoiturages = [];
if ($pdo) {
    $stmt = $pdo->prepare("
        SELECT * FROM covoiturages 
        ORDER BY id DESC
    ");
    $stmt->execute();
    $covoiturages = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>


<main class="container py-5 my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-car-front"></i> Admin - Covoiturages</h2>
        <a href="./admin.php" class="btn btn-secondary">← Retour Admin</a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h5><i class="bi bi-list-ul"></i> Gestion covoiturages (<?= count($covoiturages) ?>)</h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($covoiturages)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-car-front fs-1 text-muted mb-3"></i>
                    <h6>Aucun covoiturage</h6>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Trajet</th>
                                <th>Date</th>
                                <th>Places</th>
                                <th>Prix</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($covoiturages as $cov): ?>
                            <tr>
                                <td><strong>#<?= $cov['id'] ?></strong></td>
                                <td><?= htmlspecialchars($cov['depart'] ?? 'N/A') ?> → <?= htmlspecialchars($cov['arrivee'] ?? 'N/A') ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($cov['date_depart'])) ?></td>
								<td>
    								<span class="badge bg-success">
        								<?= $cov['places_dispo'] ?? 0 ?> places
    								</span>
								</td>
                                <td><?= ($cov['prix'] ?? 0) ?>€</td>
                                <td>
                                    <a href="admin_modifier_cov.php?id=<?= $cov['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                                    <a href="admin_supprimer_cov.php?id=<?= $cov['id'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Supprimer ce covoiturage ?')">
                                        Supprimer
                                    </a>
                                </td>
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
