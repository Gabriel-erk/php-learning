<?php

require_once 'src/Domain/Model/Produto.php';
require_once 'src/Domain/Repository/ProdutoRepository.php';
require_once 'src/Infrastructure/Persistence/ConnectionCreator.php';
require_once 'src/Infrastructure/Repository/ProdutoPdoRepository.php';

use Src\Infrastructure\Persistence\ConnectionCreator;
use Src\Infrastructure\Repository\ProdutoPdoRepository;

$pdo = ConnectionCreator::CreateConnection();
$produtoPdoRepository = new ProdutoPdoRepository($pdo);
$produtos = $produtoPdoRepository->index();

?>

<style>
    table {
        width: 90%;
        margin: auto 0;
    }

    table, th, td {
        border: 1px solid #000;
    }

    table th {
        padding: 11px 0 11px;
        font-weight: bold;
        font-size: 18px;
        text-align: left;
        padding: 8px;
    }

    table tr {
        border: 1px solid #000;
    }

    table td {
        font-size: 18px;
        padding: 8px;
    }

    .container-admin-banner h1 {
        margin-top: 40px;
        font-size: 30px;
</style>

<!-- num arquivo de extensão .php, tudo que não estive entre a abertura e fechamento das tags php será (como os códigos acima) vai ser interpretado como um código HTML (exemplo logo abaixo) -->
<table>
    <thead>
    <tr>
        <th>Produto</th>
        <th>Tipo</th>
        <th>Descricão</th>
        <th>Valor</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($produtos as $produto): ?>
        <tr>
            <td><?= $produto->getNome() ?></td>
            <td><?= $produto->getTipo() ?></td>
            <td><?= $produto->getDescricao() ?></td>
            <td><?php $produto->getPrecoFormatado() ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>