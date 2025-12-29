<?php
require './bootstrap.php';
include './templates/partials/header.php';

// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: ./connexion.php');
    exit;
}

// Récupérer l'utilisateur connecté
$user = null;
if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
}

if (!$user) {
    header('Location: ./connexion.php');
    exit;
}

// GESTION FORMULAIRES
$message = '';
if ($_POST) {
    if (isset($_POST['update_role'])) {
        $role = $_POST['role'];
        $stmt = $pdo->prepare("UPDATE utilisateurs SET role = ? WHERE id = ?");
        if ($stmt->execute([$role, $_SESSION['user_id']])) {
            $_SESSION['success'] = "Rôle mis à jour !";
            header('Location: ./profil.php');
            exit;
        }
    }
    
    if (isset($_POST['add_vehicule'])) {
        $marque = trim($_POST['marque']);
        $modele = trim($_POST['modele']);
        $energie = $_POST['energie'];
        $places_max = intval($_POST['places_max']);
        
        if ($marque && $modele && $energie) {
            $stmt = $pdo->prepare("INSERT INTO vehicules (user_id, marque, modele, energie, places_max) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $marque, $modele, $energie, $places_max])) {
                $_SESSION['success'] = "Véhicule ajouté !";
                header('Location: ./profil.php');
                exit;
            }
        }
    }
}

// Récupérer véhicules utilisateur
$vehicules = [];
if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM vehicules WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $vehicules = $stmt->fetchAll();
}

// Réservations à venir et passées (CODE ACTUEL CONSERVÉ)
$resaAvenir = [];
$resaPassees = [];
if ($pdo) {
    // À venir
    $stmt = $pdo->prepare("
        SELECT r.*, c.titre, c.depart, c.arrivee, c.date_depart
        FROM reservations r JOIN covoiturages c ON c.id = r.covoiturage_id
        WHERE r.user_id = ? AND c.date_depart >= NOW()
        ORDER BY c.date_depart ASC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $resaAvenir = $stmt->fetchAll();

    // Passées
    $stmt = $pdo->prepare("
        SELECT r.*, c.titre, c.depart, c.arrivee, c.date_depart
        FROM reservations r JOIN covoiturages c ON c.id = r.covoiturage_id
        WHERE r.user_id = ? AND c.date_depart < NOW()
        ORDER BY c.date_depart DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $resaPassees = $stmt->fetchAll();
}
?>

<main class="container py-5">
    <!-- MESSAGES FLASH (CODE ACTUEL CONSERVÉ) -->
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_SESSION['success']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?= htmlspecialchars($_SESSION['error']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="row">
        <!-- COLONNE PROFIL AMÉLIORÉE US8 -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h1 class="h5 mb-0">Mon profil</h1>
                </div>
                <div class="card-body">
                    <p><strong>Pseudo :</strong> <?= htmlspecialchars($user['pseudo']) ?></p>
                    <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
                    <p><strong>Crédits :</strong> <span class="badge bg-success fs-6"><?= $user['credits'] ?> crédits</span></p>
                    <p><strong>Rôle :</strong> 
                        <span class="badge <?= $user['role']=='chauffeur' ? 'bg-warning' : 'bg-primary' ?>">
                            <?= htmlspecialchars($user['role']) ?>
                        </span>
                    </p>
                    <p><strong>Date inscription :</strong> <?= date('d/m/Y', strtotime($user['created_at'])) ?></p>
                    <p><strong>Note chauffeur :</strong> <?= $user['note_chauffeur'] ?? 'Non noté' ?>/5</p>
                    
                    <!-- FORMULAIRE RÔLE US8 -->
                    <form method="POST" class="mt-3">
                        <label class="form-label">Changer rôle :</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="utilisateur" <?= $user['role']=='utilisateur' ? 'selected' : '' ?>>Utilisateur</option>
                            <option value="chauffeur" <?= $user['role']=='chauffeur' ? 'selected' : '' ?>>Chauffeur</option>
                        </select>
                        <button name="update_role" class="btn btn-outline-success btn-sm w-100 mt-2">Mettre à jour</button>
                    </form>
                </div>
            </div>

            <!-- FORMULAIRE AJOUT VÉHICULE US8 -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">Ajouter véhicule</h6>
                </div>
                <div class="card-body p-3">
                    <form method="POST">
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="text" name="marque" class="form-control form-control-sm" placeholder="Marque" required>
                            </div>
                            <div class="col-6">
                                <input type="text" name="modele" class="form-control form-control-sm" placeholder="Modèle" required>
                            </div>
                            <div class="col-6">
                                <select name="energie" class="form-select form-select-sm" required>
                                    <option value="">Énergie</option>
                                    <option value="essence">Essence</option>
                                    <option value="diesel">Diesel</option>
                                    <option value="electrique">Électrique</option>
                                    <option value="hybride">Hybride</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <input type="number" name="places_max" class="form-control form-control-sm" value="5" min="1" max="9">
                            </div>
                        </div>
                        <button name="add_vehicule" class="btn btn-success btn-sm w-100 mt-2">Ajouter véhicule</button>
                    </form>
                </div>
            </div>

            <!-- LISTE VÉHICULES US8 -->
            <?php if ($vehicules): ?>
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">Mes véhicules (<?= count($vehicules) ?>)</h6>
                </div>
                <div class="card-body p-2">
                    <?php foreach ($vehicules as $v): ?>
                        <div class="d-flex justify-content-between align-items-center p-2 border-bottom small">
                            <span><?= htmlspecialchars($v['marque'].' '.$v['modele']) ?> 
                                <span class="badge <?= $v['energie']=='electrique' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= strtoupper($v['energie']) ?>
                                </span>
                            </span>
                            <span><?= $v['places_max'] ?> places</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- COLONNE RÉSERVATIONS (CODE ACTUEL CONSERVÉ) -->
        <div class="col-lg-8">
            <!-- Tes tableaux trajets à venir / passés restent IDENTIQUES -->
            <div class="card shadow-sm mb-4">
                <div class="card-header"><h2 class="h5 mb-0">Trajets à venir</h2></div>
                <div class="card-body p-0">
                    <?php if (empty($resaAvenir)): ?>
                        <div class="text-center py-4 text-muted">Aucun trajet à venir.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light"><tr><th>Titre</th><th>Départ</th><th>Arrivée</th><th>Date</th><th>Actions</th></tr></thead>
                                <tbody>
                                    <?php foreach ($resaAvenir as $r): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($r['titre']) ?></td>
                                            <td><?= htmlspecialchars($r['depart']) ?></td>
                                            <td><?= htmlspecialchars($r['arrivee']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                                            <td>
                                                <a href="./details_trajet.php?id=<?= $r['covoiturage_id'] ?>" class="btn btn-sm btn-outline-primary">Voir</a>
                                                <a href="./annuler_reservation.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Annuler ?')">Annuler</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header"><h2 class="h5 mb-0">Trajets passés</h2></div>
                <div class="card-body p-0">
                    <?php if (empty($resaPassees)): ?>
                        <div class="text-center py-4 text-muted">Aucun trajet passé.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light"><tr><th>Titre</th><th>Départ</th><th>Arrivée</th><th>Date</th><th>Noter</th></tr></thead>
                                <tbody>
                                    <?php foreach ($resaPassees as $r): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($r['titre']) ?></td>
                                            <td><?= htmlspecialchars($r['depart']) ?></td>
                                            <td><?= htmlspecialchars($r['arrivee']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                                            <td>
                                                <form method="POST" action="./noter_chauffeur.php" class="d-inline">
                                                    <input type="hidden" name="covoiturage_id" value="<?= $r['covoiturage_id'] ?>">
                                                    <select name="note" class="form-select form-select-sm d-inline w-auto">
                                                        <option value="">Note</option><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option>
                                                    </select>
                                                    <button class="btn btn-sm btn-outline-primary">Envoyer</button>
                                                </form>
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
