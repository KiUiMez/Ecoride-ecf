<?php
require './bootstrap.php';
include './templates/partials/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

$userId = $_SESSION['user_id'];
$errors = [];

// Vérifier id dans l'URL
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: ./mes_trajets.php');
    exit;
}
$trajetId = (int) $_GET['id'];

// Charger le trajet appartenant au chauffeur
$stmt = $pdo->prepare("SELECT * FROM covoiturages WHERE id = ? AND user_id = ?");
$stmt->execute([$trajetId, $userId]);
$trajet = $stmt->fetch();

if (!$trajet) {
    // Trajet inexistant ou n'appartient pas à ce user
    header('Location: ./mes_trajets.php');
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = trim($_POST['titre'] ?? '');
    $depart       = trim($_POST['depart'] ?? '');
    $arrivee      = trim($_POST['arrivee'] ?? '');
    $date_depart  = trim($_POST['date_depart'] ?? '');
    $places_dispo = trim($_POST['places_dispo'] ?? '');
    $prix         = trim($_POST['prix'] ?? '');

    if ($titre === '')        $errors[] = "Le titre est obligatoire.";
    if ($depart === '')       $errors[] = "Le lieu de départ est obligatoire.";
    if ($arrivee === '')      $errors[] = "Le lieu d'arrivée est obligatoire.";
    if ($date_depart === '')  $errors[] = "La date et l'heure de départ sont obligatoires.";
    if ($places_dispo === '' || !ctype_digit($places_dispo) || (int)$places_dispo <= 0) {
        $errors[] = "Le nombre de places doit être un entier positif.";
    }
    if ($prix === '' || !is_numeric($prix) || (float)$prix < 0) {
        $errors[] = "Le prix doit être un nombre positif ou nul.";
    }

    if (empty($errors)) {
        $date_sql = str_replace('T', ' ', $date_depart) . ':00';

        $stmtUpdate = $pdo->prepare("
            UPDATE covoiturages
            SET titre = ?, depart = ?, arrivee = ?, date_depart = ?, places_dispo = ?, prix = ?
            WHERE id = ? AND user_id = ?
        ");
        $stmtUpdate->execute([
            $titre,
            $depart,
            $arrivee,
            $date_sql,
            (int)$places_dispo,
            (float)$prix,
            $trajetId,
            $userId,
        ]);

        $_SESSION['success'] = "Trajet mis à jour.";
        header('Location: ./mes_trajets.php');
        exit;
    }
}

// Pré-remplir le formulaire avec les valeurs actuelles
$valTitre        = htmlspecialchars($_POST['titre'] ?? $trajet['titre']);
$valDepart       = htmlspecialchars($_POST['depart'] ?? $trajet['depart']);
$valArrivee      = htmlspecialchars($_POST['arrivee'] ?? $trajet['arrivee']);
$valPlaces       = htmlspecialchars($_POST['places_dispo'] ?? $trajet['places_dispo']);
$valPrix         = htmlspecialchars($_POST['prix'] ?? $trajet['prix']);
$valDateDepart   = $_POST['date_depart'] ?? date('Y-m-d\TH:i', strtotime($trajet['date_depart']));
?>

<main class="container py-5">
    <h1 class="mb-4">Modifier mon trajet</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input class="form-control" name="titre" value="<?= $valTitre ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Départ</label>
            <input class="form-control" name="depart" value="<?= $valDepart ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Arrivée</label>
            <input class="form-control" name="arrivee" value="<?= $valArrivee ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Date et heure</label>
            <input type="datetime-local" class="form-control" name="date_depart" value="<?= htmlspecialchars($valDateDepart) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Places</label>
            <input type="number" class="form-control" name="places_dispo" min="1" value="<?= $valPlaces ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Prix (€)</label>
            <input type="number" step="0.01" min="0" class="form-control" name="prix" value="<?= $valPrix ?>">
        </div>

        <button class="btn btn-primary">Enregistrer</button>
        <a href="./mes_trajets.php" class="btn btn-secondary ms-2">Annuler</a>
    </form>
</main>

<?php include './templates/partials/footer.php'; ?>
