<?php 
if(!isset($_SESSION["panier"])){
    $_SESSION["panier"]=[];
}
array_push($_SESSION["panier"],$_GET["id"]);
header("location:index.php");
?>