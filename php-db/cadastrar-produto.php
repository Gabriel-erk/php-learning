<?php

require_once 'src/Domain/Model/Produto.php';
require_once 'src/Domain/Repository/ProdutoRepository.php';
require_once 'src/Infrastructure/Persistence/ConnectionCreator.php';
require_once 'src/Infrastructure/Repository/ProdutoPdoRepository.php';

use Src\Domain\Model\Produto;
use Src\Infrastructure\Persistence\ConnectionCreator;
use Src\Infrastructure\Repository\ProdutoPdoRepository;

$pdo = ConnectionCreator::CreateConnection();
$produtoPdoRepository = new ProdutoPdoRepository($pdo);

// para evitar um cenário onde tentamos inserir um registo no banco sem possuir as informações dele (pois, se estivermos entrando pela primeira vez, na página, que tipo de requisição teremos enviado? logo, para tentar evitar criar um array com informações vazias, verificamos através do método isset() se a váriavel SUPERGLOBAL existe e possui a chave 'cadastro' nela, chave essa, que pertence ao input do type 'submit', nosso famoso botão de enviar informações da requisição, logo, toda vez que clicarmos nele, a requisição for enviada para está página novamente, verificamos se a chave/nameDoInputButton existe no if abaixo, caso sim, criamos o array com as informaçõs do produto e depois inserimos no banco)
if (isset($_POST['cadastro'])) {
    if (isset($_FILES['imagem'])) {
        // para evitar que tenhamos várias imagens com o mesmo nome, utilizaremos o método uniqid() que o php nos fornece para gerar um conjunto de string ÚNICO (ex: 123412dsadlf) e concatenamos com o nome da imagem (ficando: 12908dhflafcafe.png), assim, toda imagem terá um nome único
        $imgProduto = uniqid() . $_FILES['imagem']['name'];
        // $_FILES == superglobal do php responsável por armazenar arquivos, como as imagens são arquivos, a acessariamos aqui (em outra página) através dela
        // para cada arquivo dentro da superglobal, temos uma chave (aqui, a chave que representa o arquivo da imagem enviada pelo usuário é: 'imagem' (pois é o name do input que obtivemos o arquivo) e dentro de cada chave equivalente a um arquivo, temos outro array associativo com outras informações do arquivo em questão, porém o que nos interessa aqui, é o CAMINHO completo daquele arquivo no nosso sistema, é o caminho dele no sistema que salvaremos no banco de dados (pois salvar muitas imagens no banco não é uma boa prática e pode sobrecarregá-lo, geralmente os arquivo em si, ficam numa nuvem) e caso seja necessário buscar a imagem, será pego o caminho da mesma no banco que aponta para onde ela está no sistema
        // tmp_name é uma das chaves que a superglobal $_FILES nos retorna, e, toda a vez que um arquivo é enviado via formulário, o php guarda a imagem enviada em um 'local temporário', onde a chave tmp_name possui este caminho como valor (o valor de tmp_name é o lugar temporário onde a imagem enviada pelo formulário está
        // aqui, o método move_uploaded_file nos permite mudar a localização/caminho daquela imagem enviada via formulário para outro diretório, o primeiro parâmetro é o caminho da onde queremos tirar aquele arquivo e o segundo, para ONDE queremos envia-lo
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'img/' . $imgProduto);
    } else {
        $imgProduto = 'logo-serenatto.png';
    }

    $produto = new Produto(
            null,
            $_POST['tipo'],
            $_POST['nome'],
            $_POST['descricao'],
            $imgProduto,
            $_POST['preco']
    );

    $produtoPdoRepository->save($produto);
    // ao entrar neste if e chegar até a linha abaixo, ele redirecionará o usuário para a página de admin.php
    header('Location: admin.php');
}

?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="icon" href="img/icone-serenatto.png" type="image/x-icon">
    <title>Serenatto - Cadastrar Produto</title>
</head>
<body>
<main>
    <section class="container-admin-banner">
        <img src="img/logo-serenatto-horizontal.png" class="logo-admin" alt="logo-serenatto">
        <h1>Cadastro de Produtos</h1>
        <img class="ornaments" src="img/ornaments-coffee.png" alt="ornaments">
    </section>
    <section class="container-form">
        <!-- não é necessário um action aqui, pois ao clicarmos em enviar (que enviará uma requisição contendo todas as informações do formulário abaixo), a requisição, sem um action será enviada diretamente para esta página aqui, logo, podemos tratar e manipular as informações de inserção de produto diretamente nesta página (nas tags php no topo do arquivo) -->
        <form method="post" enctype="multipart/form-data">

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" placeholder="Digite o nome do produto" required>
            <div class="container-radio">
                <div>
                    <label for="cafe">Café</label>
                    <input type="radio" id="cafe" name="tipo" value="Café" checked>
                </div>
                <div>
                    <label for="almoco">Almoço</label>
                    <input type="radio" id="almoco" name="tipo" value="Almoço">
                </div>
            </div>
            <label for="descricao">Descrição</label>
            <input type="text" id="descricao" name="descricao" placeholder="Digite uma descrição" required>

            <label for="preco">Preço</label>
            <input type="text" id="preco" name="preco" placeholder="Digite uma descrição" required>

            <label for="imagem">Envie uma imagem do produto</label>
            <input type="file" name="imagem" accept="image/*" id="imagem" placeholder="Envie uma imagem">

            <input type="submit" name="cadastro" class="botao-cadastrar" value="Cadastrar produto"/>
            <a class="botao-cadastrar" href="admin.php" style="text-align: center; margin-bottom: 20px">Voltar</a>
        </form>
    </section>
</main>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-maskmoney/3.0.2/jquery.maskMoney.min.js"
        integrity="sha512-Rdk63VC+1UYzGSgd3u2iadi0joUrcwX0IWp2rTh6KXFoAmgOjRS99Vynz1lJPT8dLjvo6JZOqpAHJyfCEZ5KoA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="js/index.js"></script>
</body>
</html>