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

<?php require_once 'components/opening-html.php'; ?>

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
                            <img src="public/img/logo.png" alt="logo canal alura">
                            <h3><?= $video->getTitle() ?></h3>
                            <div class="acoes-video">
                                <a href="enviar-video.php?<?= $video->getId() ?>">Editar</a>
                                <form action="excluir-video.php" method="post">
                                    <button type="submit" name="userId" value="<?= $video->getId() ?>">Excluir</button>
                                </form>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

<?php require_once 'components/closing-html.php'; ?>