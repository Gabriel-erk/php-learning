<?php

require_once '../src/Domain/Model/Produto.php';
require_once '../src/Domain/Repository/ProdutoRepository.php';
require_once '../src/Infrastructure/Persistence/ConnectionCreator.php';
require_once '../src/Infrastructure/Repository/ProdutoPdoRepository.php';

use Src\Infrastructure\Persistence\ConnectionCreator;
use Src\Infrastructure\Repository\ProdutoPdoRepository;

$pdo = ConnectionCreator::CreateConnection();
$produtoPdoRepository = new ProdutoPdoRepository($pdo);
// métodos super-globais: $_POST e $_GET são métodos que permitem que resgatemos valores enviados, no método POST são informações que não foram passadas via URL e sim via cabeçalho (CORPO da requisição), e o GET permite pegar informações vindas da URL, ambos contem um array associativo com as informações envidadas pelos formulários (os formulários necessitam estar em GET ou POST)
// através dos colchetes, conseguimos acessar cada valor disponível, abaixo, estamos acessando os valores passados via POST na chave id (foi nomeada como id, pois o input do formulário que nos entregou esta informação, possui o atributo 'name' = id)
$produto = $produtoPdoRepository->findById($_POST['id']);
$produtoPdoRepository->delete($produto);
//função header nos permite passar valores para os cabeçalhos
// um dos cabeçalhos se chama Location, onde o seu valor, é a URL/arquivo que queremos redirecionar o usuário, então, sempre que o usuário chegar até este arquivo aqui, ele será redirecionado para a URL/arquivo que estamos passando para o cabeçalho abaixo (a página inicial de admin)
//estou dizendo que quero ir para o arquivo de admin.php, logo, a minha url padrão é: http:// + onde quero abrir o servidor (localhost):portaQueQueroAbrirOservidor (8081/8080), então, quando o valor abaixo (admin.php) for passado ao cabeçalho (Location) a url ficará: http://localhost:8081/admin.php
header('Location: ../admin.php');