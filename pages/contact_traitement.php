<?php
require __DIR__ . '/../lib/PHPMailer-master/src/Exception.php';
require __DIR__ . '/../lib/PHPMailer-master/src/PHPMailer.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if(!empty($_POST["nom"]) && !empty($_POST["email"]) && !empty($_POST["message"])){
    $nom = htmlspecialchars($_POST["nom"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);
}
if(!empty($_POST["message"])){
    $message = " bonjour nous accusons reception de votre mail 
            <div style='
            width: 100%;
            min-height: 100%;
            background-color: #4CAF50;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-family: Arial, sans-serif;
            border: 2px solid #333;
            border-radius: 10px;
            margin: 50px auto;'>
            <div style=' 
            width: 20%;
            height: 200px;
            padding: 1em;
            background-color: blue;
            border: 2px solid black;
            text-align: center;
            align-content: center;
            '>".$_POST["message"]."</div></div>";
}
$mail = new PHPMailer(true);
try{
    $mail->setFrom($_POST["email"],$_POST["prenom"],$_POST["nom"]);
    $mail->addAddress("nono.fresneau@gmail.com");
    $mail->Subject = "Contact depuis le formulaire";
    $mail->isHTML(true);
    $mail->Body = $message;
    $mail->send();
    header("location:index.php?page=contact&mail=success");
}catch(Exception $e){
    header("location:index.php?page=contact&mail=error");
}
?>