<?php
require './bootstrap.php';
include './templates/partials/header.php';

$errors = [];
$success = '';
$pseudo = '';
$email = '';

if ($_POST) {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirm_mot_de_passe = $_POST['confirm_mot_de_passe'] ?? '';
    
    // Validation
    if (strlen($pseudo) < 3) $errors[] = "Pseudo trop court (min 3 caractères)";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
    if (strlen($mot_de_passe) < 6) $errors[] = "Mot de passe trop court (min 6 caractères)";
    if ($mot_de_passe !== $confirm_mot_de_passe) $errors[] = "Les mots de passe ne correspondent pas";
    
    // Vérif doublons BDD
    if (empty($errors) && $pdo && $userModel) {
        $userPseudo = $userModel->getUserByPseudo($pseudo);
        $userEmail = $userModel->getUserByEmail($email);
        if ($userPseudo) $errors[] = "Pseudo '$pseudo' déjà utilisé";
        if ($userEmail) $errors[] = "Email '$email' déjà utilisé";
        
        // Inscription si OK
        if (empty($errors)) {
            $result = $userModel->createUser($pseudo, $email, $mot_de_passe);
            if ($result) {
                $success = "Inscription réussie ! <a href='./connexion.php' class='btn btn-success'>Se connecter</a>";
            } else {
                $errors[] = "Erreur serveur lors de l'inscription";
            }
        }
    } elseif (empty($errors)) {
        $errors[] = "Base de données indisponible";
    }
}
?>

<main class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 text-success">Inscription EcoRide</h2>
                    
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div class="mb-1"><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success text-center"><?= $success ?></div>
                    <?php else: ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Pseudo</label>
                                <input type="text" name="pseudo" class="form-control" value="<?= htmlspecialchars($pseudo) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <input type="password" name="mot_de_passe" id="password" class="form-control" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye" id="passwordIcon"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirmer mot de passe</label>
                                <div class="input-group">
                                    <input type="password" name="confirm_mot_de_passe" id="confirmPassword" class="form-control" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirm">
                                        <i class="bi bi-eye" id="confirmIcon"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success w-100">S'inscrire</button>
                        </form>
                        <div class="text-center mt-3">
                            <p>Déjà un compte ? <a href="./connexion.php">Se connecter</a></p>
                        </div>
                        
                        <script>
                        // Toggle mot de passe
                        document.getElementById('togglePassword').addEventListener('click', function() {
                            const pwd = document.getElementById('password');
                            const icon = document.getElementById('passwordIcon');
                            pwd.type = pwd.type === 'password' ? 'text' : 'password';
                            icon.classList.toggle('bi-eye');
                            icon.classList.toggle('bi-eye-slash');
                        });
                        
                        // Toggle confirmation
                        document.getElementById('toggleConfirm').addEventListener('click', function() {
                            const pwd = document.getElementById('confirmPassword');
                            const icon = document.getElementById('confirmIcon');
                            pwd.type = pwd.type === 'password' ? 'text' : 'password';
                            icon.classList.toggle('bi-eye');
                            icon.classList.toggle('bi-eye-slash');
                        });
                        </script>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
