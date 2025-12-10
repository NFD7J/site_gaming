<?php
$sql = "SELECT * FROM users";
$prepare = $pdo->prepare($sql);
$prepare->execute();
$users = $prepare->fetchAll(PDO::FETCH_ASSOC);
if(!empty($_POST["email"]) && !empty($_POST["password"])){
    foreach($users as $user){
        if($user["email"]==$_POST["email"] && $user["password"]==$_POST["password"]){
            $_SESSION["isconnected"] = true;
            $_SESSION["pseudo"] = $user["pseudo"];
            $_SESSION["email"]=$user["email"];
            if($user["status"]=="admin"){
               $_SESSION["admin"]=true; 
            }
            header("location:index.php");
            exit();
        }
    }
    $_SESSION["isconnected"]=false;
    header("Location: index.php?page=login");
}
?>