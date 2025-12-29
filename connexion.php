<?php
require './bootstrap.php';
include './templates/partials/header.php';

$errors = [];
$success = '';

if ($_POST) {
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    
    if ($pdo && $userModel) {
        $user = $userModel->getUserByEmail($email);
        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['pseudo'] = $user['pseudo'];
            header('Location: ./covoiturages.php');
            exit;
        } else {
            $errors[] = "Email ou mot de passe incorrect";
        }
    }
}
?>

<main class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 text-success">Connexion EcoRide</h2>
                    
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <?= htmlspecialchars($error) ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
    					<div class="mb-3">
        					<label class="form-label">Email</label>
        					<input type="email" name="email" class="form-control" required>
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
    					<button type="submit" class="btn btn-success w-100">Se connecter</button>
    
    					<script>
    					document.getElementById('togglePassword').addEventListener('click', function() {
        				const passwordField = document.getElementById('password');
       					const icon = document.getElementById('passwordIcon');
        
        				if (passwordField.type === 'password') {
            				passwordField.type = 'text';
            				icon.classList.remove('bi-eye');
            				icon.classList.add('bi-eye-slash');
        				} else {
            				passwordField.type = 'password';
            				icon.classList.remove('bi-eye-slash');
            				icon.classList.add('bi-eye');
        				}
    				});
    				</script>
				</form>

                    <div class="text-center mt-3">
                        <a href="./inscription.php">Pas de compte ? S'inscrire</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './templates/partials/footer.php'; ?>
