<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    echo $nom_POST = $_POST["name"];
    echo $email_POST = $_POST["email"];
    echo $message_POST = $_POST["message"];

    $ligne = "nom : $nom_POST, email : $email_POST, message : $message_POST". PHP_EOL;
    file_put_contents("messages.txt",$ligne,FILE_APPEND);
    isset($_SESSION["success"]);
}

