<?php
session_start();
include("lib/connect.php");
include("lib/fonctions.php");

//----------------------filtrer l'affichage des jeux------------------->
if(isset($_GET["filtre"])){
    $filtre = $_GET["filtre"];
}else{
    $filtre = null;
}
switch($filtre){
    case "date_asc":
        $sql = "SELECT * FROM jeux ORDER BY sortie ASC";
        break;
    case "date_desc":
        $sql = "SELECT * FROM jeux ORDER BY sortie DESC";
        break;
    case "prix_asc":
        $sql = "SELECT * FROM jeux ORDER BY prix ASC";
        break;
    case "prix_desc":
        $sql = "SELECT * FROM jeux ORDER BY prix DESC";
        break;
    default:
        $sql = "SELECT * FROM jeux";
        break;
}
$preparesql = $pdo->prepare($sql);
$preparesql->execute();
$articles = $preparesql->fetchAll(PDO::FETCH_ASSOC);

//-------------------pour les fichiers de traitement------------------------->
if(isset($_GET["traitement"])){
    include("pages/".$_GET["traitement"].".php");
}
?>

<!---------------------header--------------------------->
<?php require("view/header.php")?>

<!-----------------------page principale---------------------------->
<?php 
if(isset($_GET["page"])){
    require("view/".$_GET["page"].".php");
}else{
    require("view/accueil.php");
}

//-------------------------popup deconnexion----------------------->
include("js/popup_deconnexion.php");
?>

<!--------------------------footer------------------------->
<?php require("view/footer.php")?>