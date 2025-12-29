<?php require './bootstrap.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Test BDD</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-5">
<div class="container">
    <h1>🔍 Test Connexion BDD EcoRide</h1>
    
    <?php if ($pdo): ?>
        <div class="alert alert-success">
            ✅ <strong>CONNEXION BDD PARFAITE !</strong><br>
            Base: if0_40542842_ecoride
        </div>
        
        <?php
        // Test tables
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM utilisateurs");
        $users = $stmt->fetch()['count'];
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM covoiturages");
        $rides = $stmt->fetch()['count'];
        ?>
        <div class="row">
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>👥 Utilisateurs</h5>
                        <h3><?= $users ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h5>🚗 Covoiturages</h5>
                        <h3><?= $rides ?></h3>
                    </div>
                </div>
            </div>
        </div>
        
    <?php else: ?>
        <div class="alert alert-danger">
            ❌ <strong>ERREUR CONNEXION</strong><br>
            Vérifier config.php (mot de passe)
        </div>
    <?php endif; ?>
    
    <hr>
    <a href="./inscription.php" class="btn btn-success">→ Tester Inscription</a>
    <a href="./" class="btn btn-primary">← Accueil</a>
</div>
</body>
</html>
