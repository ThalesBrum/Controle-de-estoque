<?php
include '../Controllers/ControlaComputador.php';

if (!isset($_GET['idcomputador'])) {
    die('ID não fornecido para exclusão.');
}

$idcomputador = $_GET['idcomputador'];
$controlacomputador = new ControlaComputador();
$controlacomputador->excluirComputa($idcomputador);

header("Location: ../Views/indexComputa.php");
exit;
