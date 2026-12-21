<?php

namespace AluraPlay\Mvc\Presentation\Controller;

use AluraPlay\Mvc\Domain\Repository\VideoRepository;
use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;
use PDO;

class VideoController
{
    public function __construct(private VideoRepository $videoRepository)
    {
    }

    public function index(): void
    {
        $videos = $this->videoRepository->index();
        // abaixo pode-se visualizar o processo de 'renderizar/carregar' um arquivo html, dentro de um método
//        $absolutePath = __DIR__ . '../../../components/opening-html.php';
//        var_dump($absolutePath);
//        exit();
        require_once __DIR__ . '/../../../components/opening-html.php';
        // é necessário esse fechamento para começar a carregar código html
        ?>

        <main>
            <section>
                <ul class="videos__container" alt="videos alura">
                    <?php foreach ($videos as $video): ?>
                        <li class="videos__item">
                            <iframe width="100%" height="72%" src="<?= $video->getUrl(); ?>"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                            <div class="descricao-video">
                                <img src="img/logo.png" alt="logo canal alura">
                                <h3><?= $video->getTitle() ?></h3>
                                <div class="acoes-video">
                                    <a href="/editar-video?id=<?= $video->getId() ?>">Editar</a>
                                    <form action="/excluir-video" method="post">
                                        <input type="hidden" name="id" value="<?= $video->getId() ?>">
                                        <button type="submit">Excluir</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </main>
        <!-- é necessária essa abertura abaixo para carregar código PHP (e como se pode ver, não é necessário fechamento para a mesma) -->
        <?php require_once __DIR__ . '/../../../components/closing-html.php';
    }
}