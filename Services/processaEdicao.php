<?php
include '../Models/Smartphones.php';
include '../Controllers/ControlaSmartphone.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idsmartphone'])) {
    $idsmartphone = $_POST['idsmartphone'];
    $nomesmartphone = $_POST['nomesmartphone'];
    $descricaosmartphone = $_POST['descricaosmartphone'];
    $precosmartphone = $_POST['precosmartphone'];

    $smartphones = new Smartphones($nomesmartphone, $descricaosmartphone, $precosmartphone);
    $smartphones->setIdSmartphone($idsmartphone);
    $controlasmartphones = new ControlaSmartphones();

    $controlasmartphones->atualizar($smartphones);

    header("Location: ../Views/index.php");
    exit;
} 