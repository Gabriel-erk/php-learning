<?php

require_once '../src/Domain/Model/Produto.php';
require_once '../src/Domain/Repository/ProdutoRepository.php';
require_once '../src/Infrastructure/Persistence/ConnectionCreator.php';
require_once '../src/Infrastructure/Repository/ProdutoPdoRepository.php';

use Src\Infrastructure\Persistence\ConnectionCreator;
use Src\Infrastructure\Repository\ProdutoPdoRepository;

$pdo = ConnectionCreator::CreateConnection();
$produtoPdoRepository = new ProdutoPdoRepository($pdo);

//var_dump($_POST);

//exit();

$produto = [
    'tipo' => $_POST['tipo'],
    'nome' => $_POST['nome'],
    'descricao' => $_POST['descricao'],
    'imagem' => $_POST['imagem'],
    'preco' => $_POST['preco']
];

$produtoPdoRepository->save($produto);

header('Location: ../admin.php');