<?php

use AluraPlay\Src\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Src\Infrastructure\Repository\VideoPdoRepository;

require_once 'src/Infrastructure/Persistence/ConnectionCreator.php';
require_once 'src/Domain/Repository/VideoRepository.php';
require_once 'src/Infrastructure/Repository/VideoPdoRepository.php';

$conn = ConnectionCreator::CreateConnection();
$videoPdoRepository = new VideoPdoRepository($conn);
$videos = $videoPdoRepository->index();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/app.css">
    <title>AluraPlay</title>
    <link rel="shortcut icon" href="./img/favicon.ico" type="image/x-icon">
</head>

<body>

<header>

    <nav class="cabecalho">
        <a class="logo" href="/"></a>

        <div class="cabecalho__icones">
            <a href="pages/enviar-video.php" class="cabecalho__videos"></a>
            <a href="./pages/login.html" class="cabecalho__sair">Sair</a>
        </div>
    </nav>

</header>
<main>
    <div>
        <?php if ($sucesso = 0): ?>
            echo "Não foi possível efetuar a operação"
        <?php endif; ?>
    </div>

    <section>
        <ul class="videos__container" alt="videos alura">
            <?php foreach ($videos as $video): ?>
                <li class="videos__item">
                    <iframe width="100%" height="72%" src="<?= $video->getUrl(); ?>"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    <div class="descricao-video">
                        <img src="./img/logo.png" alt="logo canal alura">
                        <h3><?= $video->getTitle() ?></h3>
                        <div class="acoes-video">
                            <a href="pages/enviar-video.php?<?= $video->getId() ?>">Editar</a>
                            <form action="pages/excluir-video.php" method="post">
                                <button type="submit" name="userId" value="<?= $video->getId() ?>">Excluir</button>
                            </form>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</main>
</body>

</html>