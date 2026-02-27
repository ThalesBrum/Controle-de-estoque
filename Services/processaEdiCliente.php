<?php
include '../Models/Clientes.php';
include '../Controllers/ControlaCliente.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idcliente'])) {
    $idcliente = $_POST['idcliente'];
    $nomecliente = $_POST['nomecliente'];
    $cpfcliente = $_POST['cpfcliente'];
    $enderecocliente = $_POST['enderecocliente'];

    $cliente = new Cliente($nomecliente, $cpfcliente, $enderecocliente);
    $cliente->setIdcliente($idcliente);
    $controlacliente = new ControlaCliente();

    $controlacliente->atualizarCliente($cliente);

    header("Location: ../Views/indexCliente.php");
    exit;
} 