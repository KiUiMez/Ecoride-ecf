<?php
require './bootstrap.php';
include './templates/partials/header.php';

// Récupération des filtres en GET
$filters = [
    'depart'      => trim($_GET['depart'] ?? ''),
    'arrivee'     => trim($_GET['arrivee'] ?? ''),
    'date_min'    => trim($_GET['date_min'] ?? ''),
    'prix_max'    => trim($_GET['prix_max'] ?? ''),
    'places_min'  => trim($_GET['places_min'] ?? ''),
];

// Date min par défaut = aujourd'hui si rien n'est envoyé
if ($filters['date_min'] === '') {
    $filters['date_min'] = date('Y-m-d');
}

$params = [];
$where  = ["c.date_depart >= ?", "c.places_dispo > 0"];
$params[] = $filters['date_min'] . ' 00:00:00';

// Filtre départ
if ($filters['depart'] !== '') {
    $where[] = "c.depart LIKE ?";
    $params[] = '%' . $filters['depart'] . '%';
}

// Filtre arrivée
if ($filters['arrivee'] !== '') {
    $where[] = "c.arrivee LIKE ?";
    $params[] = '%' . $filters['arrivee'] . '%';
}

// Filtre prix max
if ($filters['prix_max'] !== '' && is_numeric($filters['prix_max'])) {
    $where[] = "c.prix <= ?";
    $params[] = (float)$filters['prix_max'];
}

// Filtre places min
if ($filters['places_min'] !== '' && ctype_digit($filters['places_min'])) {
    $where[] = "c.places_dispo >= ?";
    $params[] = (int)$filters['places_min'];
}

// Construction de la requête
$sql = "
    SELECT c.*, u.pseudo
    FROM covoiturages c
    LEFT JOIN utilisateurs u ON c.user_id = u.id
";

if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}

$sql .= " ORDER BY c.date_depart ASC";

$rides = [];
if ($pdo) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rides = $stmt->fetchAll();
}
?>

<main class="container py-5">
    <h1 class="h3 mb-4">Rechercher un covoiturage</h1>

    <form method="GET" class="card mb-4 shadow-sm">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Départ</label>
                    <input type="text" name="depart" class="form-control"
                           placeholder="Ville de départ"
                           value="<?= htmlspecialchars($filters['depart']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Arrivée</label>
                    <input type="text" name="arrivee" class="form-control"
                           placeholder="Ville d'arrivée"
                           value="<?= htmlspecialchars($filters['arrivee']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">À partir du</label>
                    <input type="date" name="date_min" class="form-control"
                           value="<?= htmlspecialchars($filters['date_min']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prix max (€)</label>
                    <input type="number" name="prix_max" min="0" step="0.01"
                           class="form-control"
                           value="<?= htmlspecialchars($filters['prix_max']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Places min</label>
                    <input type="number" name="places_min" min="1"
                           class="form-control"
                           value="<?= htmlspecialchars($filters['places_min']) ?>">
                </div>
            </div>

            <small class="text-muted d-block mt-2">
                Laissez un champ vide si vous n’avez pas de préférence sur ce critère.
            </small>

            <div class="mt-3 d-flex justify-content-end gap-2">
                <a href="./covoiturages.php" class="btn btn-outline-secondary">
                    Réinitialiser
                </a>
                <button type="submit" class="btn btn-primary">
                    Filtrer
                </button>
            </div>
        </div>
    </form>

    <div class="mb-2 text-muted">
        <?= count($rides) ?> trajet(s) trouvé(s)
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?php if (empty($rides)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-search fs-1 text-muted mb-3"></i>
                    <h6 class="text-muted">Aucun trajet ne correspond à vos critères.</h6>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Titre</th>
                                <th>Départ</th>
                                <th>Arrivée</th>
                                <th>Date / heure</th>
                                <th>Conducteur</th>
                                <th>Places dispo</th>
                                <th>Prix</th>
                                <th>Véhicule</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rides as $ride): ?>
                                <tr>
                                    <td><?= htmlspecialchars($ride['titre']) ?></td>
                                    <td><?= htmlspecialchars($ride['depart']) ?></td>
                                    <td><?= htmlspecialchars($ride['arrivee']) ?></td>
                                    <td>
                                        <?php if (!empty($ride['date_depart'])): ?>
                                            <?= date('d/m/Y H:i', strtotime($ride['date_depart'])) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($ride['pseudo'] ?? '') ?></td>
                                    <td>
                                        <span class="badge bg-success">
                                            <?= htmlspecialchars($ride['places_dispo']) ?> place(s)
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?= htmlspecialchars($ride['prix']) ?> €
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $vehicule = trim(($ride['marque_voiture'] ?? '') . ' ' . ($ride['modele_voiture'] ?? ''));
                                        $energie  = $ride['energie_voiture'] ?? '';
                                        if ($vehicule === '' && $energie === '') {
                                            echo '<span class="text-muted">Non renseigné</span>';
                                        } else {
                                            echo htmlspecialchars(trim($vehicule)) .
                                                 ($energie ? ' (' . htmlspecialchars($energie) . ')' : '');
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="./details_trajet.php?id=<?= intval($ride['id']) ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            Voir / Réserver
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
