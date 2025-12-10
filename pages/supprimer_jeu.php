<?php
if(!empty($_GET) && isset($_GET["id"]) && is_numeric($_GET["id"])){
    $sql = "DELETE FROM jeux WHERE id_jeux=:id";
    $prepare = $pdo->prepare($sql);
    $prepare->execute([
    "id" => $_GET["id"]
    ]);
}
header("location:index.php?page=accueil");
?>