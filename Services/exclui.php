<?php
include '../Controllers/ControlaSmartphone.php';

if (!isset($_GET['idsmartphone'])) {
    die('ID não fornecido para exclusão.');
}

$idsmartphone = $_GET['idsmartphone'];
$controlasmartphone = new ControlaSmartphones();
$controlasmartphone->excluir($idsmartphone);

header("Location: ../Views/index.php");
exit;
