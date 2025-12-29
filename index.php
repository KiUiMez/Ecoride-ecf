<?php
require './bootstrap.php';  // ./ au lieu de DIR (InfinityFree-friendly)
include './templates/partials/header.php';
?>

<main class="container py-5 my-5">
  <section class="text-center mb-5">
    <h1 class="display-4 fw-bold text-success mb-4">EcoRide</h1>
    <p class="lead mb-4">Le covoiturage écoresponsable pour des trajets économiques et verts.</p>
    <a href="./covoiturages.php" class="btn btn-success btn-lg">Trouver un covoiturage</a>
  </section>
</main>

<?php include './templates/partials/footer.php'; ?>
