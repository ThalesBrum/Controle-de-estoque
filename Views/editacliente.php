<?php
include '../Controllers/ControlaCliente.php';

if (!isset($_GET['idcliente'])) {
    die('ID do cliente não encontrado!.');
}

$controlaCliente = new ControlaCliente();
$cliente = $controlaCliente->buscarPorIdCliente($_GET['idcliente']);

if (!$cliente) {
    die('Cliente não encontrado!.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Estilo/VisualEditaSmart.css">
    <title>Editar dados do Cliente</title>
</head>
<body>
    <div class="textcentral">
        <h2>Editar Cliente</h2>
    </div>
    <form action="../Services/processaEdiCliente.php" method="post">
        <input type="hidden" name="idcliente" value="<?= $cliente['idcliente'] ?>">
        <div class= "inputnomecliente">
            <label>Nome</label>
            <input type="text" name="nomecliente" value="<?= $cliente['nomecliente'] ?>" required>
        </div>
        <br>
        <div class="inputcpf">
            <label>Cpf</label>
            <input type="text" name="cpfcliente" value="<?= $cliente['cpfcliente'] ?>" required>
        </div>
        <br>
        <div class="inputendereco">
        <label>Endereco</label>
            <input type="text" name="enderecocliente" value="<?= $cliente['enderecocliente'] ?>" required>
        </div>
        <br>
        <a href="URL"><button id="btsalvar" class="botaosalva">Salvar</button></a>
    </form>
</body>
</html>
