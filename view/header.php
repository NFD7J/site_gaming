<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <title>site gaming</title>
    </head>
    <body>
        
        <!-------------- menu de navigation -------------->
        <nav class="navbar navbar-expand-md navbar-dark bg-dark">
            <div class="container-fluid">

                <a class="navbar-brand" href="index.php">MonSite</a>

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav flex-row mx-auto">
                        <li class="nav-item mx-3">
                            <a class="nav-link active" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item mx-3">
                            <a class="nav-link" href="#">À propos</a>
                        </li>
                        <li class="nav-item mx-3">
                            <a class="nav-link" href="#">Services</a>
                        </li>
                        <li class="nav-item mx-3">
                            <a class="nav-link" href="index.php?page=contact">Contact</a>
                        </li>

                        <!-- si l'utilisateur est pas connecté affiche login sinon affiche profil, logout et panier -->
                        <?php if(!isset($_SESSION["isconnected"]) ||  $_SESSION["isconnected"]==false): ?>

                            <li class="nav-item mx-3">
                                <a class="nav-link" href="index.php?page=login">Login</a>
                            </li>

                            <li class="nav-item mx-3">
                                <a class="nav-link" href="index.php?page=inscription">inscription</a>
                            </li>

                        <?php else: ?>

                            <li class="nav-item mx-3">
                                <a class="nav-link" href="index.php?page=login">Profil</a>
                            </li>

                            <li class="nav-item mx-3 d-flex flex-row align-items-center">
                                <i class="fa-solid fa-basket-shopping" style="color: gray;"></i>
                                <a class="nav-link" href="index.php?page=panier">panier</a>
                            </li>

                            <li class="nav-item mx-3">
                                <a class="nav-link" href="#" id="logout">Logout</a>
                            </li>

                        <?php endif; ?>

                    </ul>
                </div>
            </div>
        </nav>