<?php
require_once '../Controllers/ControlaComputador.php';

$controlacomputador = new ControlaComputador();
$computadores = $controlacomputador->listarComputa();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<link rel="stylesheet" href="../Estilo/VisualComputa.css">
<head>
    <meta charset="UTF-8">
    <title>Lista de Computadores</title>
</head>
<body>
    <div class="textcentral">
        <h2>Computadores em estoque</h2>
    </div>
    <?php if (count($computadores) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Id do Computador</th>
                    <th>Nome do Computador</th>
                    <th>Descrição do Computador</th>
                    <th>Preço do Computador</th>
                    <th>Opções</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($computadores as $computadores): ?>
                    <tr>
                        <td><?= $computadores['idcomputador'] ?></td>
                        <td><?= $computadores['nomecomputador'] ?></td>
                        <td><?= $computadores['descricaocomputador'] ?></td>
                        <td>R$<?= $computadores['precocomputador'] ?></td>
                        <td>
                            <a class="button" href="editaComputa.php?idcomputador=<?= $computadores['idcomputador'] ?>">Editar</a>
                            <a class="button delete" href="../Services/excluiComputa.php?idcomputador=<?= $computadores['idcomputador'] ?>">Excluir</a>
                        </td>
                    </tr>                
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
        <a class="button voltar" href="cadastraComputa.html?">Voltar ao Cadastro</a>
        <a class="button voltarmenu" href="../index.html">Voltar ao Menu</a>
        <br>
    <?php else: ?>
        <div class="nenhum">
            <p>Nenhum computador no estoque!</p>
        </div>
        <br>
        <a class="button voltar" href="cadastraComputa.html?">Voltar ao Cadastro</a>
        <a class="button voltarmenu" href="../index.html">Voltar ao Menu</a>
        <br>
    <?php endif; ?>
</body>
</html>
