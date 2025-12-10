<?php if(!isset($_SESSION["isconnected"]) || $_SESSION["isconnected"]==false):?>

    <form action="index.php?traitement=traitement_inscription" method="POST" style="max-width:400px;margin:20px auto; height:75vh;" class="d-flex justify-content-center flex-column">
        <h2>Inscription</h2>

        <!-- message d'erreur si besoin -->
        <?php if(isset($_SESSION["inscription_error"]) && $_SESSION["inscription_error"]==true):?>

            <div class="alert alert-danger" role="alert">
                veuillez renseigner des identifiants valid
            </div>
            
        <?php endif; ?>

        <div class="form-group" style="margin-bottom:15px;">
            <label for="pseudo">Pseudo</label>
            <input type="text" name="pseudo" class="form-control" required>
        </div>

        <div class="form-group" style="margin-bottom:15px;">
            <label for="email">Email :</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group" style="margin-bottom:15px;">
            <label for="password">Mot de passe :</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">S'inscrire</button>
    </form>

<?php else: ?>

<div class="container vh-100 vw-100 text-center d-flex align-items-center justify-content-center">
    <h1>Bienvenue à vous <?php echo $_SESSION["pseudo"] ?></h1>
</div>

<?php endif;?>