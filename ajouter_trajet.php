<?php
require './bootstrap.php';
include './templates/partials/header.php';

// Vérifier connexion + rôle CHAUFFEUR (US8)
if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Vérifier rôle chauffeur
$stmt = $pdo->prepare("SELECT role FROM utilisateurs WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();
if ($user['role'] !== 'chauffeur') {
    $_SESSION['error'] = "Seuls les chauffeurs peuvent publier des trajets.";
    header('Location: ./profil.php');
    exit;
}

// Récupérer véhicules utilisateur
$vehicules = [];
$stmt = $pdo->prepare("SELECT * FROM vehicules WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$vehicules = $stmt->fetchAll();

$errors = [];

// US9 : TRAITEMENT FORMULAIRE +2 CRÉDITS PLATEFORME
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $titre = trim($_POST['titre'] ?? '');
    $depart = trim($_POST['depart'] ?? '');
    $arrivee = trim($_POST['arrivee'] ?? '');
    $date_depart = trim($_POST['date_depart'] ?? '');
    $places_dispo = trim($_POST['places_dispo'] ?? '');
    $prix_passager = trim($_POST['prix_passager'] ?? ''); // Prix payé par passager
    $vehicule_id = (int)($_POST['vehicule_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    // Validations
    if (empty($titre)) $errors[] = "Titre obligatoire";
    if (empty($depart)) $errors[] = "Départ obligatoire";
    if (empty($arrivee)) $errors[] = "Arrivée obligatoire";
    if (empty($date_depart)) $errors[] = "Date/heure obligatoire";
    if (!ctype_digit($places_dispo) || (int)$places_dispo <= 0) $errors[] = "Places invalides";
    if (!is_numeric($prix_passager) || (float)$prix_passager <= 0) $errors[] = "Prix passager invalide";
    if ($vehicule_id <= 0 || !in_array($vehicule_id, array_column($vehicules, 'id'))) {
        $errors[] = "Véhicule invalide";
    }

    if (empty($errors)) {
        $date_sql = str_replace('T', ' ', $date_depart);
        $prix_net_chauffeur = (float)$prix_passager - 2; // US9 : -2 crédits plateforme
        $places = (int)$places_dispo;

        $stmt = $pdo->prepare("
            INSERT INTO covoiturages 
            (titre, depart, arrivee, date_depart, places_dispo, prix, description, user_id, vehicule_id, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $ok = $stmt->execute([
            $titre, $depart, $arrivee, $date_sql, $places, $prix_net_chauffeur, 
            $description, $userId, $vehicule_id
        ]);

        if ($ok) {
            $_SESSION['success'] = "Trajet publié ! Prix net chauffeur : {$prix_net_chauffeur}€ (dont 2€ plateforme)";
            header('Location: ./mes_trajets.php');
            exit;
        } else {
            $errors[] = "Erreur création trajet";
        }
    }
}
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Publier un trajet</h1>
                <a href="./mes_trajets.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Mes trajets
                </a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Titre trajet</label>
                            <input type="text" name="titre" class="form-control" required value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Départ</label>
                                <input type="text" name="depart" class="form-control" required value="<?= htmlspecialchars($_POST['depart'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Arrivée</label>
                                <input type="text" name="arrivee" class="form-control" required value="<?= htmlspecialchars($_POST['arrivee'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Date/heure départ</label>
                                <input type="datetime-local" name="date_depart" class="form-control" required value="<?= htmlspecialchars($_POST['date_depart'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Places dispo</label>
                                <input type="number" name="places_dispo" class="form-control" min="1" required value="<?= htmlspecialchars($_POST['places_dispo'] ?? '1') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Prix passager (€)</label>
                                <input type="number" step="0.01" name="prix_passager" class="form-control" min="2" required 
                                       value="<?= htmlspecialchars($_POST['prix_passager'] ?? '5') ?>"
                                       title="Min 2€ (dont 2€ plateforme)">
                            </div>
                        </div>

                        <!-- US9 : SÉLECTEUR VÉHICULES -->
                        <div class="mb-3">
                            <label class="form-label">Véhicule <small class="text-muted">(obligatoire)</small></label>
                            <select name="vehicule_id" class="form-select" required>
                                <option value="">Choisir un véhicule</option>
                                <?php foreach ($vehicules as $v): ?>
                                    <option value="<?= $v['id'] ?>">
                                        <?= htmlspecialchars($v['marque'].' '.$v['modele']) ?> 
                                        (<?= $v['places_max'] ?> places, <?= strtoupper($v['energie']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($vehicules)): ?>
                                <div class="alert alert-warning mt-2">
                                    <a href="./profil.php">Ajouter un véhicule</a> dans votre profil d'abord !
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>

                        <div class="alert alert-info">
                            <strong>💡 Info :</strong> La plateforme prélève <strong>2€ par passager</strong>. 
                            Votre prix net = Prix passager - 2€.
                        </div>

                        <button type="submit" class="btn btn-success w-100 fs-5 py-3">
                            <i class="bi bi-geo-alt"></i> Publier trajet
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
