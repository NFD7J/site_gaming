<!-- test git -->
<!------------------ si l'utilisateur est connecter ------------------->
<?php if(isset($_SESSION["isconnected"]) && $_SESSION["isconnected"]==true): ?>
    <div class="mb-3 position-absolute end-0 m-4">
        <h5>Bonjour <?php echo $_SESSION["pseudo"] ?></h5>
    </div>
<?php endif; ?>

<!----------------- Filtres ----------------->
<div class="container mt-4">
    <h5 class="mb-3">Filtrer :</h5>

    <div class="d-flex flex-wrap gap-2">

        <!-- filtre par Prix -->
        <div class="btn-group" role="group" aria-label="Tri par prix">
            <a href="index.php?filtre=prix_asc"  class="btn btn-outline-primary">Prix croissant</a>
            <a href="index.php?filtre=prix_desc" class="btn btn-outline-primary">Prix décroissant</a>
        </div>

        <!-- filtre par Date de sortie -->
        <div class="btn-group" role="group" aria-label="Tri par date">
            <a href="index.php?filtre=date_asc" class="btn btn-outline-primary">Du plus vieux au plus récent</a>
            <a href="index.php?filtre=date_desc" class="btn btn-outline-primary">Du plus récent au plus vieux</a>
        </div>

    </div>

</div>
<!----------------------- affichage des jeux ---------------------->
<div class="container py-4">
    <div class="row g-4 mx-auto">
        <?php foreach($articles as $article):?>
            <div class="col-11 col-md-4" style="height: 70vh;">
                <div class="card h-100">
                    <img src="<?php echo $article["jaquette"]?>" class="card-img-top h-50" style="object-fit: contain;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $article["nom"] ?></h5>
                        <p class="card-subtitle"><?php echo $article["prix"] ?> €</p>
                        <p class="card-text"><?php echo $article["description"] ?></p>
                    </div>

                    <!-- si admin on ajoute les bouttons modifier et supprimer -->
                    <?php if(isset($_SESSION["admin"]) && $_SESSION["admin"]==true): ?>
                        <div class="d-flex justify-content-center">
                            <button value="<?php echo $article["id_jeux"] ?>" class="btn btn-danger m-2">supprimer</button>
                            <a href="index.php?page=modifier_jeu&id=<?php echo $article["id_jeux"]?>" id="suppr_jeux" class="btn btn-primary m-2">Modifier</a>
                        </div>
                        
                    <!-- si l'utilisateur est connecté on ajoute le boutton ajouter au panier -->
                    <?php elseif(isset($_SESSION["isconnected"]) && $_SESSION["isconnected"]==true): ?>
                        <div class="d-flex justify-content-center">
                            <a href="index.php?traitement=ajout_panier&id=<?php echo $article["id_jeux"]?>" class="btn btn-primary m-2">ajouter au panier</a>
                        </div>
                    <?php endif; ?>

                    <div class="card-footer p-0 ps-2">
                        <p class="text-muted m-0 p-1"><?php echo $article["sortie"] ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach;?>

        <!-- popup suppression -->
        <?php 
        include_once("js/popup_suppression_jeux.php");
        ?>
    </div>

    <!---- si admin on peut ajouter un jeu ----->
    <?php if(isset($_SESSION["admin"]) && $_SESSION["admin"]==true): ?>
    <div class="w-100 text-center mt-3">
        <a href="index.php?page=add" class="btn btn-primary w-25 text-center">Ajouter un jeu</a>
    </div>
    <?php endif; ?>
</div>