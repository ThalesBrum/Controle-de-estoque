<?php
include '../Controllers/ControlaSmartphone.php';

if (!isset($_GET['idsmartphone'])) {
    die('ID do smartphone não encontrado.');
}

$controlaSmartphone = new ControlaSmartphones();
$smartphones = $controlaSmartphone->buscarPorId($_GET['idsmartphone']);

if (!$smartphones) {
    die('Smartphone não encontrado!.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Estilo/VisualEditaSmart.css">
    <title>Editar Smartphone</title>
</head>
<body>
    <div class="textcentral">
        <h2>Editar Smartphone</h2>
    </div>
    <form action="../Services/processaEdicao.php" method="post">
        <input type="hidden" name="idsmartphone" value="<?= $smartphones['idsmartphone'] ?>">
        <div class= "inputnome">
            <label>Nome do Smartphone</label>
            <input type="text" name="nomesmartphone" value="<?= $smartphones['nomesmartphone'] ?>" required>
        </div>
        <br>
        <div class="inputdescri">
            <label>Descrição do Smartphone</label>
            <input type="text" name="descricaosmartphone" value="<?= $smartphones['descricaosmartphone'] ?>" required>
        </div>
        <br>
        <div class="inputpreco">
        <label>Preço do Smartphone</label>
            <input type="decimal" name="precosmartphone" value="<?= $smartphones['precosmartphone'] ?>" required>
        </div>
        <br>
        <a href="URL"><button id="btsalvar" class="botaosalva">Salvar</button></a>
    </form>
</body>
</html>
