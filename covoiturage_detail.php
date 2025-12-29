<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/bootstrap.php';
include './templates/partials/header.php';

$rideId = (int)($_GET['id'] ?? 1);

$rides = [
    1 => [
        'id' => 1,
        'depart' => 'Paris',
        'arrivee' => 'Lyon',
        'date' => '2025-12-15',
        'heure_depart' => '08:00',
        'heure_arrivee' => '11:30',
        'prix' => 25,
        'places_dispo' => 3,
        'conducteur' => 'Jean Dupont',
        'telephone' => '06 12 34 56 78',
        'description' => 'Trajet Paris CDG → Lyon Part-Dieu. Arrêt possible A6 aux aires.',
        'vehicule' => 'Peugeot 308 hybride'
    ],
    2 => [
        'id' => 2,
        'depart' => 'Marseille',
        'arrivee' => 'Nice',
        'date' => '2025-12-18',
        'heure_depart' => '14:00',
        'heure_arrivee' => '16:30',
        'prix' => 18,
        'places_dispo' => 2,
        'conducteur' => 'Marie Leroy',
        'telephone' => '06 98 76 54 32',
        'description' => 'Trajet direct Marseille → Nice A8. Climatisation.',
        'vehicule' => 'Renault Clio électrique'
    ],
    3 => [
        'id' => 3,
        'depart' => 'Bordeaux',
        'arrivee' => 'Toulouse',
        'date' => '2025-12-20',
        'heure_depart' => '09:30',
        'heure_arrivee' => '11:00',
        'prix' => 15,
        'places_dispo' => 1,
        'conducteur' => 'Paul Martin',
        'telephone' => '06 45 67 89 01',
        'description' => 'Trajet rapide A62. Arrêt péage si besoin.',
        'vehicule' => 'Tesla Model 3'
    ]
];

$ride = $rides[$rideId] ?? null;
?>

<main class="container py-5 my-5">
  <?php if (!$ride): ?>
    <div class="alert alert-warning">
      <h4>Trajet non trouvé</h4>
      <a href="covoiturages.php" class="btn btn-success">Retour à la liste</a>
    </div>
  <?php else: ?>
    <div class="row">
      <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body p-4">
            <h1 class="h3 fw-bold mb-1"><?= htmlspecialchars($ride['depart']) ?> → <?= htmlspecialchars($ride['arrivee']) ?></h1>
            <p class="text-success fs-5 mb-0">
              <?= htmlspecialchars($ride['date']) ?> • <?= htmlspecialchars($ride['heure_depart']) ?>
            </p>
          </div>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-md-6">
            <div class="card h-100 border-success border-2">
              <div class="card-body">
                <h6 class="card-title text-success">Prix</h6>
                <h2 class="text-success mb-0"><?= $ride['prix'] ?>€</h2>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="card-title">Places</h6>
                <p class="fs-4 mb-0"><?= $ride['places_dispo'] ?> / 4 disponibles</p>
              </div>
            </div>
          </div>
        </div>

        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h5 class="mb-3">Détails du trajet</h5>
            <p><strong>Date :</strong> <?= htmlspecialchars($ride['date']) ?></p>
            <p><strong>Départ :</strong> <?= htmlspecialchars($ride['heure_depart']) ?></p>
            <p><strong>Arrivée :</strong> <?= htmlspecialchars($ride['heure_arrivee']) ?></p>
            <p><strong>Véhicule :</strong> <?= htmlspecialchars($ride['vehicule']) ?></p>
            <hr>
            <p><strong>Description :</strong><br><?= nl2br(htmlspecialchars($ride['description'])) ?></p>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
          <div class="card-body p-4 text-center">
            <h5 class="mb-3">Conducteur</h5>
            <h6 class="mb-4"><?= htmlspecialchars($ride['conducteur']) ?></h6>
            <a href="tel:<?= htmlspecialchars($ride['telephone']) ?>" class="btn btn-success w-100 mb-2">Appeler</a>
            <a href="participer.php?id=<?= $ride['id'] ?>" class="btn btn-outline-success w-100">Réserver une place</a>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php include './templates/partials/footer.php'; ?>
