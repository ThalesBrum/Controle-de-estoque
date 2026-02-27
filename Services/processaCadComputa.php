<?php
include '../Models/Computadores.php';
include '../Controllers/ControlaComputador.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nomecomputador = $_POST['nomecomputador'];
    $descricaocomputador = $_POST['descricaocomputador'];
    $precocomputador = $_POST['precocomputador'];

    $computadores = new Computadores($nomecomputador, $descricaocomputador, $precocomputador);
    $controlaComputador = new ControlaComputador();

    $controlaComputador->salvarComputa($computadores);

    header("Location: ../Views/cadastraComputa.html");
}