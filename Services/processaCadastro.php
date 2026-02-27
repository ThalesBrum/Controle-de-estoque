<?php
include '../Models/Smartphones.php';
include '../Controllers/ControlaSmartphone.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nomesmartphone = $_POST['nomesmartphone'];
    $descricaosmartphone = $_POST['descricaosmartphone'];
    $precosmartphone = $_POST['precosmartphone'];

    $smartphones = new Smartphones($nomesmartphone, $descricaosmartphone, $precosmartphone);
    $controlaSmartphone = new ControlaSmartphones();
    $controlaSmartphone->salvar($smartphones);

    header("Location: ../Views/cadastra.html");
}
