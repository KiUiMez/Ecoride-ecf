<?php
require './bootstrap.php';
include './templates/partials/header.php';

// Admin fixe (pseudo: admin / mdp: admin2025)
define('ADMIN_MDP', 'admin2025');

$admin_logged = false;
$admin_errors = [];
$admin_success = '';

if (!isset($_SESSION['admin_logged'])) {
    if ($_POST && $_POST['admin_mdp'] === ADMIN_MDP) {
        $_SESSION['admin_logged'] = true;
        $admin_logged = true;
    }
} else {
    $admin_logged = true;
}

// Actions admin US13
if ($admin_logged && $_POST) {
    if (isset($_POST['logout_admin'])) {
        unset($_SESSION['admin_logged']);
        header('Location: ./');
        exit;
    }
    
    // US13 : Créer employé
    if (isset($_POST['creer_employe'])) {
        $pseudo = trim($_POST['pseudo_employe']);
        $email = trim($_POST['email_employe']);
        $hashed = password_hash('employe2025', PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (pseudo, email, mot_de_passe, role, credits, created_at) VALUES (?, ?, ?, 'employe', 50, NOW())");
        if ($stmt->execute([$pseudo, $email, $hashed])) {
            $admin_success = "✅ Employé '$pseudo' créé (MDP: employe2025)";
        } else {
            $admin_errors[] = "❌ Erreur création employé";
        }
    }
    
    // US13 : Suspendre utilisateur
    if (isset($_POST['suspendre_user'])) {
        $userId = (int)$_POST['user_id'];
        $stmt = $pdo->prepare("UPDATE utilisateurs SET role = CONCAT(role, '_suspended') WHERE id = ? AND role NOT LIKE '%_suspended'");
        if ($stmt->execute([$userId])) {
            $admin_success = "✅ Utilisateur suspendu !";
        }
    }
    
    // Ajout covoiturage (code existant)
    if (isset($_POST['add_ride'])) {
        $stmt = $pdo->prepare("INSERT INTO covoiturages (titre, depart, arrivee, date_depart, places_dispo, prix, description, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        if ($stmt->execute([$_POST['titre'], $_POST['depart'], $_POST['arrivee'], $_POST['date_depart'], $_POST['places_dispo'], $_POST['prix'], $_POST['description']])) {
            $admin_success = "✅ Covoiturage ajouté !";
        }
    }
}

// Stats US13 + données
$users_count = $pdo ? $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn() : 0;
$rides_count = $pdo ? $pdo->query("SELECT COUNT(*) FROM covoiturages")->fetchColumn() : 0;
$reservations_count = $pdo ? $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn() : 0;
$total_credits_plateforme = $pdo ? $pdo->query("SELECT COALESCE(SUM(prix * 2), 0) FROM covoiturages")->fetchColumn() : 0;

$users = $pdo ? $pdo->query("SELECT id, pseudo, email, credits, role, created_at FROM utilisateurs ORDER BY created_at DESC LIMIT 10")->fetchAll() : [];
$rides = $pdo ? $pdo->query("SELECT id, titre, depart, arrivee, places_dispo, prix FROM covoiturages ORDER BY created_at DESC LIMIT 10")->fetchAll() : [];
?>

<main class="container py-5 my-5">
    <?php if (!$admin_logged): ?>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body text-center p-5">
                        <h3 class="text-success mb-4"><i class="bi bi-shield-lock"></i> Admin EcoRide</h3>
                        <?php if ($admin_errors): ?>
                            <div class="alert alert-danger"><?php foreach($admin_errors as $error): echo $error . '<br>'; endforeach; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Mot de passe admin</label>
                                <div class="input-group">
                                    <input type="password" name="admin_mdp" id="adminPassword" class="form-control" placeholder="admin2025" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleAdminPassword">
                                        <i class="bi bi-eye" id="adminPasswordIcon"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success w-100">🔑 Accéder Admin</button>
                        </form>
                        <div class="mt-3">
                            <small class="text-muted">Mot de passe : <strong>admin2025</strong></small>
                        </div>
                        
                        <script>
                        document.getElementById('toggleAdminPassword').addEventListener('click', function() {
                            const pwd = document.getElementById('adminPassword');
                            const icon = document.getElementById('adminPasswordIcon');
                            pwd.type = pwd.type === 'password' ? 'text' : 'password';
                            icon.classList.toggle('bi-eye');
                            icon.classList.toggle('bi-eye-slash');
                        });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- DASHBOARD ADMIN US13 -->
        <?php if ($admin_success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?= $admin_success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 text-success">
                <i class="bi bi-gear-fill"></i> Panel Admin
            </h1>
            <div>
                <a href="admin_covoiturages.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-car-front"></i> Covoiturages
                </a>
                <form method="POST" class="d-inline">
                    <button type="submit" name="logout_admin" class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Quitter
                    </button>
                </form>
            </div>
        </div>

        <!-- STATS US13 -->
        <div class="row mb-5 g-4">
            <div class="col-xl-3 col-md-6">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <i class="bi bi-people fs-1"></i>
                        <h3 class="my-2"><?= $users_count ?></h3>
                        <p class="mb-0">Utilisateurs</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <i class="bi bi-car-front fs-1"></i>
                        <h3 class="my-2"><?= $rides_count ?></h3>
                        <p class="mb-0">Trajets</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card text-center bg-info text-white">
                    <div class="card-body">
                        <i class="bi bi-calendar-check fs-1"></i>
                        <h3 class="my-2"><?= $reservations_count ?></h3>
                        <p class="mb-0">Réservations</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card text-center bg-warning text-dark">
                    <div class="card-body">
                        <i class="bi bi-credit-card fs-1"></i>
                        <h3 class="my-2"><?= number_format($total_credits_plateforme, 2) ?>€</h3>
                        <p class="mb-0">Crédits plateforme</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- US13 : CRÉER EMPLOYE -->
        <div class="card shadow-sm mb-5">
            <div class="card-header bg-success text-white">
                <h5><i class="bi bi-person-plus"></i> Créer employé</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="pseudo_employe" class="form-control" placeholder="Pseudo employé" required>
                        </div>
                        <div class="col-md-4">
                            <input type="email" name="email_employe" class="form-control" placeholder="email@exemple.com" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button name="creer_employe" class="btn btn-success w-100">
                                Créer employé <small>(MDP: employe2025)</small>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- US13 : LISTE UTILISATEURS + SUSPENDRE -->
        <div class="card shadow-sm mb-5">
            <div class="card-header bg-info text-white">
                <h5><i class="bi bi-people"></i> Utilisateurs (10 récents)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Pseudo</th>
                                <th>Email</th>
                                <th>Crédits</th>
                                <th>Rôle</th>
                                <th>Inscrit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= $user['id'] ?></td>
                                    <td><strong><?= htmlspecialchars($user['pseudo']) ?></strong></td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td><span class="badge bg-success"><?= $user['credits'] ?></span></td>
                                    <td>
                                        <span class="badge <?= strpos($user['role'], 'suspended') !== false ? 'bg-danger' : ($user['role']=='admin' ? 'bg-dark' : 'bg-primary') ?>">
                                            <?= htmlspecialchars($user['role']) ?>
                                        </span>
                                    </td>
                                    <td><small><?= date('d/m/Y', strtotime($user['created_at'])) ?></small></td>
                                    <td>
                                        <?php if (strpos($user['role'], 'suspended') === false): ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <button name="suspendre_user" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Suspendre <?= htmlspecialchars($user['pseudo']) ?> ?');">
                                                    🚫 Suspendre
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Suspendu</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- FORMULAIRE COVOITURAGE (code existant amélioré) -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5><i class="bi bi-plus-circle"></i> Ajouter covoiturage test</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <input type="text" name="titre" class="form-control" placeholder="Paris→Lyon" required>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="depart" class="form-control" placeholder="Paris" required>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="arrivee" class="form-control" placeholder="Lyon" required>
                        </div>
                        <div class="col-md-2">
                            <input type="datetime-local" name="date_depart" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <input type="number" name="places_dispo" class="form-control" value="4" min="1" required>
                        </div>
                        <div class="col-md-1">
                            <input type="number" step="0.01" name="prix" class="form-control" value="15" min="0" required>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" name="add_ride" class="btn btn-primary w-100">Ajouter</button>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <textarea name="description" class="form-control" rows="2" placeholder="Description optionnelle"></textarea>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include './templates/partials/footer.php'; ?>
