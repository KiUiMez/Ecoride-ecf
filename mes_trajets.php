<?php
require './bootstrap.php';
include './templates/partials/header.php';

// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Check rôle CHAUFFEUR
$stmt_role = $pdo->prepare("SELECT role FROM utilisateurs WHERE id = ?");
$stmt_role->execute([$userId]);
if ($stmt_role->fetchColumn() !== 'chauffeur') {
    $_SESSION['error'] = "Seuls les chauffeurs voient leurs trajets.";
    header('Location: ./profil.php');
    exit;
}

$rides = [];
if ($pdo) {
    $stmt = $pdo->prepare("
        SELECT c.*, v.marque, v.modele, v.energie, v.places_max,
               COUNT(r.id) AS nb_reservations
        FROM covoiturages c
        LEFT JOIN vehicules v ON c.vehicule_id = v.id
        LEFT JOIN reservations r ON r.covoiturage_id = c.id
        WHERE c.user_id = ?
        GROUP BY c.id
        ORDER BY c.date_depart DESC
    ");
    $stmt->execute([$userId]);
    $rides = $stmt->fetchAll();
}
?>

<main class="container py-5">
    <div class="row">
        <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Mes trajets (<?= count($rides) ?>)</h1>
            <a href="./ajouter_trajet.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Publier un trajet
            </a>
        </div>

        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Mes trajets publiés</span>
                </div>

                <div class="card-body p-0">
                    <?php if (empty($rides)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-car-front fs-1 text-muted mb-3"></i>
                            <h6 class="text-muted">Vous n'avez pas encore publié de trajet.</h6>
                            <a href="./ajouter_trajet.php" class="btn btn-outline-primary mt-3">
                                Publier mon premier trajet
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Titre</th>
                                        <th>Départ</th>
                                        <th>Arrivée</th>
                                        <th>Date / heure</th>
                                        <th>Places dispo</th>
                                        <th>Prix</th>
                                        <th>Véhicule</th>
                                        <th>Réservations</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rides as $ride): ?>
                                        <tr>
                                            <td>#<?= htmlspecialchars($ride['id']) ?></td>
                                            <td><?= htmlspecialchars($ride['titre']) ?></td>
                                            <td><?= htmlspecialchars($ride['depart']) ?></td>
                                            <td><?= htmlspecialchars($ride['arrivee']) ?></td>
                                            <td>
                                                <?php if (!empty($ride['date_depart'])): ?>
                                                    <?= date('d/m/Y H:i', strtotime($ride['date_depart'])) ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-success"><?= $ride['places_dispo'] ?></span></td>
                                            <td><?= number_format($ride['prix'], 2) ?> €</td>
                                            <td>
                                                <?php if ($ride['marque']): ?>
                                                    <?= htmlspecialchars($ride['marque'].' '.$ride['modele']) ?>
                                                    <span class="badge <?= $ride['energie']=='electrique' ? 'bg-success' : 'bg-secondary' ?>">
                                                        <?= strtoupper($ride['energie']) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">Non renseigné</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-info"><?= $ride['nb_reservations'] ?></span></td>
                                            <td>
                                                <?php 
                                                $status = $ride['status'] ?? 'planifie';
                                                $date_depart = strtotime($ride['date_depart']);
                                                $is_future = $date_depart > time();
                                                $places_max = $ride['places_max'] ?? 5;
                                                ?>
                                                <?php if ($status == 'termine'): ?>
                                                    <span class="badge bg-secondary">Terminé</span>
                                                <?php elseif ($status == 'en_cours'): ?>
                                                    <a href="./arrivee_trajet.php?id=<?= $ride['id'] ?>" class="btn btn-sm btn-warning">
                                                        <i class="bi bi-flag"></i> Arrivée
                                                    </a>
                                                <?php elseif (!$is_future): ?>
                                                    <span class="badge bg-secondary">Passé</span>
                                                <?php elseif ($ride['places_dispo'] >= $places_max): ?>
                                                    <span class="badge bg-warning">Vide</span>
                                                <?php else: ?>
                                                    <a href="./demarrer_trajet.php?id=<?= $ride['id'] ?>" class="btn btn-sm btn-success">
                                                        <i class="bi bi-play-circle"></i> Démarrer
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="./modifier_mon_trajet.php?id=<?= intval($ride['id']) ?>" 
                                                       class="btn btn-outline-secondary">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="./supprimer_mon_trajet.php?id=<?= intval($ride['id']) ?>" 
                                                       class="btn btn-outline-danger"
                                                       onclick="return confirm('Supprimer ce trajet ?');">
                                                        <i class="bi bi-x-circle"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
