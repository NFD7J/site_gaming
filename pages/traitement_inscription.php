<?php
if(!empty($_POST["email"]) && !empty($_POST["password"]) && !empty($_POST["pseudo"])){
    $sql = "INSERT INTO users(email,password,pseudo) VALUES (:email,:password,:pseudo)";
    $prepare = $pdo->prepare($sql);
    $prepare->execute([
        "email"=>$_POST["email"],
        "password"=>$_POST["password"],
        "pseudo"=>$_POST["pseudo"]
    ]);
    header("Location:index.php?page=login");
    exit();
}
else{
    $_SESSION["inscription_error"]=true;
    header("location:index.php?page=inscription");
}
?>