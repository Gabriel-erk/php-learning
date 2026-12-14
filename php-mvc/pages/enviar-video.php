<?php

use AluraPlay\Src\Domain\Model\Video;
use AluraPlay\Src\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Src\Infrastructure\Repository\VideoPdoRepository;

require_once '../src/Infrastructure/Persistence/ConnectionCreator.php';
require_once '../src/Domain/Repository/VideoRepository.php';
require_once '../src/Infrastructure/Repository/VideoPdoRepository.php';

$conn = ConnectionCreator::CreateConnection();
$videoPdoRepository = new VideoPdoRepository($conn);

// se existir um input com o id 'create', entra no if para realizar a inserção do video no banco, se não, retorna para a tela inicial com a váriavel $sucesso com valor igual a 0
if ($_POST['create']) {
    $video = new Video(
            null,
            $_POST['title'],
            $_POST['url'],
    );

    if ($videoPdoRepository->insert($video)) {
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

    <form class="container__formulario" method="post">
        <h2 class="formulario__titulo">Envie um vídeo!</h2>
        <div class="formulario__campo">
            <label class="campo__etiqueta" for="url">Link embed</label>
            <input name="url" class="campo__escrita" required
                   placeholder="Por exemplo: https://www.youtube.com/embed/FAY1K2aUg5g" id='url'/>
        </div>

        <div class="formulario__campo">
            <label class="campo__etiqueta" for="titulo">Titulo do vídeo</label>
            <input name="title" class="campo__escrita" required placeholder="Neste campo, dê o nome do vídeo"
                   id='titulo'/>
        </div>

        <input class="formulario__botao" name="create" type="submit" value="Enviar"/>
    </form>

</main>

</body>

</html>