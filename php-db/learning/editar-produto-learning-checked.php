<?php
//require_once 'src/Domain/Model/Produto.php';
//require_once 'src/Domain/Repository/ProdutoRepository.php';
//require_once 'src/Infrastructure/Persistence/ConnectionCreator.php';
//require_once 'src/Infrastructure/Repository/ProdutoPdoRepository.php';
//
//use Src\Infrastructure\Persistence\ConnectionCreator;
//use Src\Infrastructure\Repository\ProdutoPdoRepository;
//
//$pdo = ConnectionCreator::CreateConnection();
//$produtoPdoRepository = new ProdutoPdoRepository($pdo);
//$produto = $produtoPdoRepository->findById($_GET['id']);
//
//if (isset($_POST['editar'])) {
//    $produto->setTipo($_POST['tipo']);
//    $produto->setNome($_POST['nome']);
//    $produto->setDescricao($_POST['descricao']);
//    $produto->setImagem($_POST['imagem']);
//    $produto->setPreco($_POST['preco']);
//
//    $produtoPdoRepository->update($produto);
//    header('Location: admin.php');
//
//}
//
//?>
<!---->
<!--<!doctype html>-->
<!--<html lang="pt-br">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <meta name="viewport"-->
<!--          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">-->
<!--    <meta http-equiv="X-UA-Compatible" content="ie=edge">-->
<!--    <link rel="stylesheet" href="css/reset.css">-->
<!--    <link rel="stylesheet" href="css/index.css">-->
<!--    <link rel="stylesheet" href="css/admin.css">-->
<!--    <link rel="stylesheet" href="css/form.css">-->
<!--    <title>Serenatto - Editar Produto</title>-->
<!--</head>-->
<!--<body>-->
<!--<main>-->
<!--    <section class="container-admin-banner">-->
<!--        <img src="img/logo-serenatto-horizontal.png" class="logo-admin" alt="logo-serenatto">-->
<!--        <h1>Editar Produto</h1>-->
<!--        <img class="ornaments" src="img/ornaments-coffee.png" alt="ornaments">-->
<!--    </section>-->
<!--    <section class="container-form">-->
<!--        <form method="post">-->
<!---->
<!--            <label for="nome">Nome</label>-->
<!--            <input type="text" id="nome" name="nome" value="--><?php //= $produto->getNome() ?><!--" required>-->
<!---->
<!--            <div class="container-radio">-->
<!--                <div>-->
<!--                    <label for="cafe">Café</label>-->
<!--                    --><?php //if ($produto->getTipo() == 'Café'): ?>
<!--                        <input type="radio" id="cafe" name="tipo" value="Café" checked>-->
<!--                    --><?php //else: ?>
<!--                        <input type="radio" id="cafe" name="tipo" value="Café">-->
<!--                    --><?php //endif; ?>
<!--                </div>-->
<!--                <div>-->
<!--                    <label for="almoco">Almoço</label>-->
<!--                    --><?php //if ($produto->getTipo() == 'Almoço'): ?>
<!--                        <input type="radio" id="almoco" name="tipo" value="Almoço" checked>-->
<!--                    --><?php //else: ?>
<!--                        <input type="radio" id="almoco" name="tipo" value="Almoço">-->
<!--                    --><?php //endif; ?>
<!--                </div>-->
<!--            </div>-->
<!---->
<!--            <label for="descricao">Descrição</label>-->
<!--            <input type="text" id="descricao" name="descricao" value="--><?php //= $produto->getDescricao() ?><!--" required>-->
<!---->
<!--            <label for="preco">Preço</label>-->
<!--            <input type="text" id="preco" name="preco" value="--><?php //$produto->getPrecoFormatado() ?><!--" required>-->
<!---->
<!--            <label for="imagem">Envie uma imagem do produto</label>-->
<!--            <input type="file" name="imagem" accept="image/*" id="imagem" placeholder="Envie uma imagem">-->
<!---->
<!--            <input type="submit" name="editar" class="botao-cadastrar" value="Editar produto"/>-->
<!--        </form>-->
<!---->
<!--    </section>-->
<!--</main>-->
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js" type="text/javascript"></script>-->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-maskmoney/3.0.2/jquery.maskMoney.min.js"-->
<!--        integrity="sha512-Rdk63VC+1UYzGSgd3u2iadi0joUrcwX0IWp2rTh6KXFoAmgOjRS99Vynz1lJPT8dLjvo6JZOqpAHJyfCEZ5KoA=="-->
<!--        crossorigin="anonymous" referrerpolicy="no-referrer"></script>-->
<!--<script src="js/index.js"></script>-->
<!--</body>-->
<!--</html>-->