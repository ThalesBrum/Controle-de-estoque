<?php
include '../Models/Computadores.php';
include '../Controllers/ControlaComputador.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idcomputador'])) {
    $idcomputador = $_POST['idcomputador'];
    $nomecomputador = $_POST['nomecomputador'];
    $descricaocomputador = $_POST['descricaocomputador'];
    $precocomputador = $_POST['precocomputador'];

    $computadores = new Computadores($nomecomputador, $descricaocomputador, $precocomputador);
    $computadores->setIdcomputador($idcomputador);
    $controlacomputador = new ControlaComputador();

    $controlacomputador->atualizarComputa($computadores);

    header("Location: ../Views/indexComputa.php");
    exit;
} 