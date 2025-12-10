<form action="index.php?traitement=add_traitement" method="post" class="container mt-4 p-4 border rounded bg-light">
  <h2 class="mb-4">Ajouter un jeu</h2>

  <!-- Nom du jeu -->
  <div class="mb-3">
    <label for="nom" class="form-label">Nom du jeu</label>
    <input type="text" class="form-control" name="nom" placeholder="Ex : assassins creed" required>
  </div>

  <!-- Description -->
  <div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control" name="description" rows="3" placeholder="Décris brièvement le jeu" required></textarea>
  </div>

  <!-- prix -->
  <div class="mb-3">
    <label for="prix" class="form-label">Prix</label>
    <input type="text" class="form-control" name="prix" placeholder="Ex : 20€" required>
  </div>

  <!-- Date de sortie -->
  <div class="mb-3">
    <label for="date_sortie" class="form-label">Date de sortie</label>
    <input type="date" class="form-control" name="sortie" required>
  </div>

  <!-- Image (URL) -->
  <div class="mb-3">
    <label for="image" class="form-label">Image (URL)</label>
    <input type="url" class="form-control" name="jaquette" placeholder="https://exemple.com/image.jpg">
  </div>

  <!-- Bouton -->
   <div class="d-flex justify-content-between">
      <button type="submit" class="btn btn-primary">Ajouter le jeu</button>
      <a href="index.php?page=accueil" class="btn btn-secondary">retour</a>
   </div>
</form>