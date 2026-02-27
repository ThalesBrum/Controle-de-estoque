<?php
include '../Controllers/ControlaCliente.php';

if (!isset($_GET['idcliente'])) {
    die('ID não fornecido para exclusão.');
}

$idcliente = $_GET['idcliente'];
$controlacliente = new ControlaCliente();
$controlacliente->excluir($idcliente);

header("Location: ../Views/indexCliente.php");
exit;