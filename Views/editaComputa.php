<?php
include '../Controllers/ControlaComputador.php';

if (!isset($_GET['idcomputador'])) {
    die('ID do Computador não encontrado.');
}

$controlaComputador = new ControlaComputador();
$computadores = $controlaComputador->buscarPorIdcomputa($_GET['idcomputador']);

if (!$computadores) {
    die('Computador não encontrado!.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Estilo/VisualEditaComputa.css">
    <title>Editar Computador</title>
</head>
<body>
    <div class="textcentral">
        <h2>Editar Computador</h2>
    </div>
    <form action="../Services/processaEdiComputa.php" method="post">
        <input type="hidden" name="idcomputador" value="<?= $computadores['idcomputador'] ?>">
        <div class="inputnome">
            <label>Nome do Computador</label>
            <input type="text" name="nomecomputador" value="<?= $computadores['nomecomputador'] ?>" required>
        </div>
        <br>
        <div class="inputdescri">
            <label>Descrição do Computador</label>
            <input type="text" name="descricaocomputador" value="<?= $computadores['descricaocomputador'] ?>" required>
        </div>
        <br>
        <div class = "inputpreco">
            <label>Preço do Computador</label>
            <input type="decimal" name="precocomputador" value="<?= $computadores['precocomputador'] ?>" required>
        </div>
        <br>
        <a href="URL"><button id="btsalvar" class="botaosalva">Salvar</button></a>
    </form>
</body>
</html>
