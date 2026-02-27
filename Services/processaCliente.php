<?php
include '../Models/Clientes.php';
include '../Controllers/ControlaCliente.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nomecliente = $_POST['nomecliente'];
    $cpfcliente = $_POST['cpfcliente'];
    $enderecocliente = $_POST['enderecocliente'];

    $cliente = new Cliente($nomecliente, $cpfcliente, $enderecocliente);
    $controlaCliente = new ControlaCliente();

    $controlaCliente->salvarCliente($cliente);

    header("Location: ../Views/cadastraCliente.html");
}