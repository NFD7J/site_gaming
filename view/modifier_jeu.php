<form action="index.php?traitement=modif_traitement" method="post" class="container mt-4 p-4 border rounded bg-light">
    <?php 
    if(isset($_GET["error"])): 
    ?>
        <p>erreur lors de la modification du jeu</p>
    <?php 
    endif;
    
    // Charger les données du jeu à modifier
    foreach($articles as $jeu){
        if($jeu["id_jeux"] == $_GET["id"]){
            $article = $jeu;
            break;
        }
    }
    ?>
  <h2 class="mb-4">Modifier le jeu</h2>

  <!-- Nom du jeu -->
  <div class="mb-3">
    <label for="nom" class="form-label">Nom du jeu</label>
    <input type="text" class="form-control" name="nom" placeholder="Ex : The Witcher 3" required value="<?php echo $article["nom"] ?>">
  </div>

  <!-- Description -->
  <div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control" name="description" rows="3" placeholder="Décris brièvement le jeu" required><?php echo $article["description"] ?></textarea>
  </div>

  <!-- prix -->
  <div class="mb-3">
    <label for="prix" class="form-label">Prix</label>
    <input type="text" class="form-control" name="prix" value="<?php echo $article["prix"] ?>" required>
  </div>

  <!-- Date de sortie -->
  <div class="mb-3">
    <label for="date_sortie" class="form-label">Date de sortie</label>
    <input type="date" class="form-control" name="sortie" required value="<?php echo $article["sortie"] ?>">
  </div>

  <!-- Image (URL) -->
  <div class="mb-3">
    <label for="image" class="form-label">Image (URL)</label>
    <input type="url" class="form-control" name="jaquette" placeholder="https://exemple.com/image.jpg" value="<?php echo $article["jaquette"] ?>">
  </div>
  
  <!-- ID caché -->
  <input class="d-none" type="text" name="id" value="<?php echo $_GET["id"]?>">
  
  <!-- Bouton -->
   <div class="d-flex justify-content-between">
      <button type="submit" class="btn btn-primary">modifier le jeu</button>
      <a href="index.php?page=accueil" class="btn btn-secondary">retour</a>
   </div>
</form>