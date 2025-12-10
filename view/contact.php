<div class="container mt-5">
    <h2 class="mb-4">Formulaire de contact</h2>
    <?php if(isset($_GET["mail"])):?>
        <?php if($_GET["mail"] == "success" ): ?>
            <div class="alert alert-success" role="alert">
                Votre message a été envoyé avec succès !
            </div>
        <?php elseif($_GET["mail"] == "error" ): ?>
            <div class="alert alert-danger" role="alert">
                Une erreur est survenue lors de l'envoi de votre message. Veuillez réessayer.
            </div>
        <?php endif; ?>
    <?php endif; ?>
    <form method="post" action="index.php?traitement=contact_traitement">
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" name="nom" placeholder="Votre nom">
            </div>

            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" name="prenom" placeholder="Votre prénom">
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input type="email" class="form-control" name="email" placeholder="votre.email@example.com">
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" name="message" rows="5" placeholder="Votre message"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>