<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/bootstrap.php';

requireLogin();
include './templates/partials/header.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    echo '<div class="container py-5"><div class="alert alert-danger">Utilisateur non trouvé.</div></div>';
    exit;
}

$ridesHistory = [
    [
        'depart' => 'Paris',
        'arrivee' => 'Lyon',
        'date' => '2025-12-15',
        'statut' => 'Confirmé'
    ],
    [
        'depart' => 'Marseille',
        'arrivee' => 'Nice',
        'date' => '2025-11-20',
        'statut' => 'Annulé'
    ],
];
?>

<main class="container py-5 my-5">
  <h1 class="text-success mb-4">Mon compte</h1>

  <div class="mb-4">
    <h3>Bienvenue, <?= htmlspecialchars($_SESSION['user_pseudo'] ?? 'Utilisateur') ?> !</h3>
    <p>Voici votre historique de trajets réservés :</p>
  </div>

  <?php if (empty($ridesHistory)): ?>
    <p>Vous n'avez aucun trajet réservé pour le moment.</p>
  <?php else: ?>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Départ</th>
          <th>Arrivée</th>
          <th>Date</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ridesHistory as $ride): ?>
          <tr>
            <td><?= htmlspecialchars($ride['depart']) ?></td>
            <td><?= htmlspecialchars($ride['arrivee']) ?></td>
            <td><?= htmlspecialchars($ride['date']) ?></td>
            <td><?= htmlspecialchars($ride['statut']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>

<?php include './templates/partials/footer.php';; ?>
