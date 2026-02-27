<?php
require_once '../Controllers/ControlaCliente.php';

$controlacliente = new ControlaCliente();
$cliente = $controlacliente->listarCliente();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<link rel="stylesheet" href="../Estilo/VisualCliente.css">
<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>
</head>
<body>
    <div class="textcentral">
        <h2>Clientes</h2>
    </div>
    <?php if (count($cliente) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Id do Cliente</th>
                    <th>Nome do Cliente</th>
                    <th>Cpf do Cliente</th>
                    <th>Endereço do Cliente</th>
                    <th>Opções</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cliente as $cliente): ?>
                    <tr>
                        <td><?= $cliente['idcliente'] ?></td>
                        <td><?= $cliente['nomecliente'] ?></td>
                        <td><?= $cliente['cpfcliente'] ?></td>
                        <td><?= $cliente['enderecocliente'] ?></td>
                        <td>
                            <a class="button" href="editacliente.php?idcliente=<?= $cliente['idcliente'] ?>">Editar</a>
                            <a class="button delete" href="../Services/excluiCliente.php?idcliente=<?= $cliente['idcliente'] ?>">Excluir</a>
                        </td>
                    </tr>                
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
        <a class="button voltar" href="cadastraCliente.html?">Voltar ao Cadastro</a>
        <a class="button voltarmenu" href="../index.html">Voltar ao Menu</a>
        <br>
    <?php else: ?>
        <div class="nenhum">
            <p>Nenhum Cliente cadastrado!</p>
        </div>
        <br>
        <a class="button voltar" href="cadastraCliente.html?">Voltar ao Cadastro</a>
        <a class="button voltarmenu" href="../index.html">Voltar ao Menu</a>
        <br>
    <?php endif; ?>
</body>
</html>
