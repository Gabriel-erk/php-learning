<?php

use AluraPlay\Mvc\Presentation\Controller\VideoController;

$videoController = new VideoController();

?>

<?php require_once 'components/opening-html.php'; ?>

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
                                <a href="/editar-video?id=<?=$video->getId()?>">Editar</a>
                                <form action="/excluir-video" method="post">
                                    <input type="hidden" name="id" value="<?=$video->getId()?>">
                                    <button type="submit">Excluir</button>
                                </form>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

<?php require_once 'components/closing-html.php'; ?>