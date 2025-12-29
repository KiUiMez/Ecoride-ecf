<?php
require './bootstrap.php';

// Vérifier admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ./connexion.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);
$cov = null;

// Récup covoiturage
if ($pdo && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM covoiturages WHERE id = ?");
    $stmt->execute([$id]);
    $cov = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$cov) {
    $_SESSION['error'] = "Covoiturage introuvable";
    header('Location: ./admin_covoiturages.php');
    exit;
}

// Traitement formulaire
if ($_POST && $pdo) {
    $places_dispo = intval($_POST['places_dispo'] ?? 0);
    $places_total = intval($_POST['places_total'] ?? 0);
    $prix = floatval($_POST['prix'] ?? 0);
    
    if ($places_dispo >= 0 && $places_total > $places_dispo && $prix >= 0) {
        $stmt = $pdo->prepare("UPDATE covoiturages SET places_dispo = ?, places_total = ?, prix = ? WHERE id = ?");
        $stmt->execute([$places_dispo, $places_total, $prix, $id]);
        $_SESSION['success'] = "Covoiturage modifié !";
        header('Location: ./admin_covoiturages.php');
        exit;
    } else {
        $_SESSION['error'] = "Places invalides (dispo ≤ total)";
    }
}
?>

<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-pencil"></i> Modifier #<?= $cov['id'] ?></h2>
        <a href="./admin_covoiturages.php" class="btn btn-secondary">← Liste</a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h5><?= htmlspecialchars($cov['depart'] ?? '') ?> → <?= htmlspecialchars($cov['arrivee'] ?? '') ?></h5>
        </div>
        <form method="POST" class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Places disponibles</label>
                        <input type="number" name="places_dispo" class="form-control" 
                               value="<?= $cov['places_dispo'] ?? 0 ?>" min="0" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Places totales</label>
                        <input type="number" name="places_total" class="form-control" 
                               value="<?= $cov['places_total'] ?? 0 ?>" min="1" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Prix (€)</label>
                <input type="number" name="prix" class="form-control" step="0.01"
                       value="<?= $cov['prix'] ?? 0 ?>" min="0" required>
            </div>
            <button type="submit" class="btn btn-warning">💾 Modifier</button>
            <a href="admin_covoiturages.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
