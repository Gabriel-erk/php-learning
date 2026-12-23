<?php

use AluraPlay\Mvc\Domain\Model\Video;

require_once __DIR__ . '/components/opening-html.php';
// comentário abaixo para dizer para a IDE que a váriavel $videos existe e é um array da classe Video, ele foi deixadopara a IDE parar de apontar um erro na váriavel $videos dentro do HTML abaixo, pois, de fato, neste arquivo, a váriavel/array não existe, mas este arquivo foi feito para ser chamado por um controller, e nesse controller, a váriavel existe, então, como forma de 'burlar' usamos o comentário abaixo (porém a váriavel $videos, de fato, existe)
/** @var Video[] $videos */
?>

    <main>
        <section>
            <ul class="videos__container" alt="videos">
                <?php foreach ($videos as $video): ?>
                    <li class="videos__item">
                        <iframe width="100%" height="72%" src="<?= $video->getUrl(); ?>"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                        <div class="descricao-video">
                            <img src="<?= $video->getChannelLogo() ?>" alt="logo do canal">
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
<?php require_once __DIR__ . '/components/closing-html.php';