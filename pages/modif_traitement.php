<?php
if(!empty(verifierSaisieJeu($_POST))){
    $sql = "UPDATE jeux SET nom=:nom,description=:description,prix=:prix,sortie=:sortie,jaquette=:jaquette WHERE id_jeux=:id";
    $prepare = $pdo->prepare($sql);
    try{
        $prepare->execute([
        "nom" => $_POST["nom"],
        "description"=>$_POST["description"],
        "prix"=>$_POST["prix"],
        "sortie"=>$_POST["sortie"],
        "jaquette"=>$_POST["jaquette"],
        "id"=>$_POST["id"]
        ]);
        header("location:index.php?page=accueil");
    }catch(Exception $e){
        header("location:index.php?page=modifier_jeu&error=1&id=".$_POST["id"]);
    }
}else{

}
?>