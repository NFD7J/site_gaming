<?php
if(!empty(verifierSaisieJeu($_POST))){
    $sql = "INSERT INTO jeux (nom,description,prix,sortie,jaquette) VALUES (:nom,:description,:prix,:sortie,:jaquette)";
    $prepare = $pdo->prepare($sql);
    try{
        $prepare->execute([
        "nom" => $_POST["nom"],
        "description"=>$_POST["description"],
        "prix"=>$_POST["prix"],
        "sortie"=>$_POST["sortie"],
        "jaquette"=>$_POST["jaquette"]
        ]);
        header("location:index.php?page=accueil");
    }catch(Exception $e){
        echo "erreur lors de l'ajout d'un jeu : ".$e->getMessage();
    }
}else{

}
?>