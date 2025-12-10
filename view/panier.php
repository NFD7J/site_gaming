<?php if(isset($_SESSION["panier"]) && !empty($_SESSION["panier"])):?>
    <?php
    $panier_jeux = implode(',', array_fill(0, count($_SESSION["panier"]), '?'));
    $sql = "SELECT * FROM jeux WHERE id_jeux IN ($panier_jeux)";
    $prepare = $pdo->prepare($sql);
    $prepare->execute($_SESSION["panier"]);
    $paniers = $prepare->fetchAll(PDO::FETCH_ASSOC);
    $somme = 0
    ?>
<div class="container py-4">

    <h1 class="mb-4">Votre panier</h1>

    <div class="row">

        <!------------------- Produits ------------------->
        <div class="col-lg-8">

            <?php foreach($paniers as $panier): ?>

            <!-- calcul la somme des prix -->
            <?php $somme += $panier["prix"]; ?>

            <div class="card mb-3">
                <div class="row g-0 align-items-center">

                    <div class="col-md-3">
                        <img src="<?php echo $panier["jaquette"] ?>" class="img-fluid rounded-start">
                    </div>

                    <div class="col-md-9">
                        <div class="card-body">

                            <h5 class="card-title"><?php echo $panier["nom"] ?></h5>
                            <p class="card-text text-muted mb-1"><?php echo $panier["description"] ?></p>
                            <p class="card-text fw-bold mb-2"><?php echo $panier["prix"] ?></p>

                            <form method="POST" action="index.php?page=panier&traitement=suppr_panier&id=<?php echo $panier["id_jeux"] ?>" class="d-flex align-items-center">
                                <button class="btn btn-outline-danger btn-sm">Supprimer</button>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
            <?php endforeach;?>
        </div>

            <!---------------------- Résumé ------------------>
            <div class="col-lg-4">
                <div class="card p-3 sticky-top">
                    <h4 class="mb-3">Résumé</h4>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total :</span>
                        <strong><?php echo $somme ?></strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Livraison :</span>
                        <strong>5,00 €</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">Total :</span>
                        <strong class="fw-bold"><?php echo $somme+5 ?></strong>
                    </div>

                    <button class="btn btn-primary w-100 mb-2">Passer la commande</button>
                    <a href="index.php?page=panier&traitement=vider_panier" class="btn btn-outline-danger w-100">Vider le panier</a>
                </div>
            </div>
    </div>

</div>

<!----------- si le panier est vide ------------->
<?php else:?>
    <div class="container vh-100 vw-100 text-center d-flex align-items-center justify-content-center"><h1>Panier vide</h1></div>
<?php endif;?>