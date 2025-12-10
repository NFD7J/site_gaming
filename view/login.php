<?php if(!isset($_SESSION["isconnected"]) || $_SESSION["isconnected"]==false):?>

    <form action="index.php?traitement=traitement_login" method="POST" style="max-width:400px;margin:20px auto; height:75vh;" class="d-flex justify-content-center flex-column">
        <h2>Connexion</h2>

        <!-- message d'erreur si besoin -->
        <?php if(isset($_SESSION["isconnected"]) && $_SESSION["isconnected"]==false):?>

            <div class="alert alert-danger" role="alert">
                Email ou mot de passe incorrect
            </div>
            
        <?php endif; ?>

        <div class="form-group" style="margin-bottom:15px;">
            <label for="email">Email :</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group" style="margin-bottom:15px;">
            <label for="password">Mot de passe :</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

<?php else: ?>

<div class="container vh-100 vw-100 text-center d-flex flex-column align-items-center justify-content-center">
    <h1>Bienvenue à vous <?php echo $_SESSION["pseudo"] ?></h1>
    <button class="btn btn-danger" id="suppr_compte">supprimer compte</button>
</div>

<?php require("js/popup_suppression_compte.php")?>
<?php endif;?>