<?php

use AluraPlay\Src\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Src\Infrastructure\Repository\VideoPdoRepository;

require_once '../src/Infrastructure/Persistence/ConnectionCreator.php';
require_once '../src/Domain/Repository/VideoRepository.php';
require_once '../src/Infrastructure/Repository/VideoPdoRepository.php';

$conn = ConnectionCreator::CreateConnection();
$videoPdoRepository = new VideoPdoRepository($conn);

// se existir um input com o id 'update' e a váriavel superglobal $_GET for um id inteiro (descobrimos isso através do método (filter_var) que filtra váriaveis com base em uma condição que impusermos (se o numéro passado no primeiro parâmetro do método é inteiro ou não 'FILTER_VALIDADE_INT')), entra no if para realizar a busca do video no banco, se não, retorna para a tela inicial com a váriavel $sucesso com valor igual a 0
if ($_POST['update'] && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $video = $videoPdoRepository->findById($_GET['id']);
    $video->setTitle($_POST['title']);
    $video->setUrl($_POST['url']);
    if ($videoPdoRepository->update($video)) {
        header('location: index.php?sucesso=1');
        exit();
    }
} else {
    header('location: index.php?sucesso=0');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/app.css">
    <title>AluraPlay</title>
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
</head>

<body>

<!-- Cabecalho -->
<header>

    <nav class="cabecalho">
        <a class="logo" href="/"></a>

        <div class="cabecalho__icones">
            <a href="enviar-video.php" class="cabecalho__videos"></a>
            <a href="../pages/login.html" class="cabecalho__sair">Sair</a>
        </div>
    </nav>

</header>

<main class="container">

    <form class="container__formulario" action="" method="post">
        <h2 class="formulario__titulo">Envie um vídeo!</h2>
        <div class="formulario__campo">
            <label class="campo__etiqueta" for="url">Link embed</label>
            <input name="url" class="campo__escrita" required value="<?= $video->getUrl(); ?>"
                   placeholder="Por exemplo: https://www.youtube.com/embed/FAY1K2aUg5g" id='url'/>
        </div>

        <div class="formulario__campo">
            <label class="campo__etiqueta" for="titulo">Titulo do vídeo</label>
            <input name="title" class="campo__escrita" required value="<?= $video->getTitle() ?>"
                   placeholder="Neste campo, dê o nome do vídeo"
                   id='titulo'/>
        </div>

        <div class="formulario__campo">
            <input type="hidden" name="id" value="<?= $video->getId(); ?>">
        </div>

        <input class="formulario__botao" name="update" type="submit" value="Enviar"/>
    </form>

</main>

</body>

</html>