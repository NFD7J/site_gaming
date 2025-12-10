<?php
if(isset($_SESSION["isconnected"]) && $_SESSION["isconnected"]==true){
    $sql = "DELETE FROM users WHERE email=:email";
    $prepare = $pdo->prepare($sql);
    $prepare->execute([
    "email" => $_SESSION["email"]
    ]);
    unset($_SESSION["isconnected"]);
}
header("location:index.php");
?>