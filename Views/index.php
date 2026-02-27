<?php
require_once '../Controllers/ControlaSmartphone.php';

$controlasmartphone = new ControlaSmartphones();
$smartphones = $controlasmartphone->listar();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<link rel="stylesheet" href="../Estilo/VisualSmart.css">
<head>
    <meta charset="UTF-8">
    <title>Lista de Smartphone</title>
</head>
<body>
    <div class= "textcentral">
        <h2>Smartphones em estoque</h2>
    </div>
    <?php if (count($smartphones) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Id do Smartphone</th>
                    <th>Nome do Smartphone</th>
                    <th>Descrição do Smartphone</th>
                    <th>Preço do Smartphone</th>
                    <th>Opções</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($smartphones as $smartphones): ?>
                    <tr>
                        <td><?= $smartphones['idsmartphone'] ?></td>
                        <td><?= $smartphones['nomesmartphone'] ?></td>
                        <td><?= $smartphones['descricaosmartphone'] ?></td>
                        <td>R$<?= $smartphones['precosmartphone'] ?></td>
                        <td>
                            <a class="button" href="edita.php?idsmartphone=<?= $smartphones['idsmartphone'] ?>">Editar</a>
                            <a class="button delete" href="../Services/exclui.php?idsmartphone=<?= $smartphones['idsmartphone'] ?>">Excluir</a>
                        </td>
                    </tr>                
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
        <a class="button voltar" href="cadastra.html?">Voltar ao Cadastro</a>
        <a class="button voltarmenu" href="../index.html">Voltar ao Menu</a>
        <br>
    <?php else: ?>
        <div class="nenhum">
            <p>Nenhum smartphone no estoque!</p>
        </div>
        <br>
        <a class="button voltar" href="cadastra.html?">Voltar ao Cadastro</a>
        <a class="button voltarmenu" href="../index.html">Voltar ao Menu</a>
        <br>
    <?php endif; ?>
</body>
</html>
