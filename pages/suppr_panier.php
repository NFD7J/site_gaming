<?php
$key = array_search($_GET["id"],$_SESSION["panier"]);
unset($_SESSION["panier"][$key]);
$_SESSION["panier"] = array_values($_SESSION["panier"]);
header("location:index.php?page=panier");
?>