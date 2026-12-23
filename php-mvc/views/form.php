<?php

use AluraPlay\Mvc\Domain\Model\Video;

/**
 * @var string $action
 * @var ?Video $video
 * @var string $title
 */
require_once __DIR__ . '/components/opening-html.php'; ?>

    <main class="container">

        <form class="container__formulario" method="post">
            <h2 class="formulario__titulo"><?= $title ?> um vídeo!</h2>
            <div class="formulario__campo">
                <label class="campo__etiqueta" for="url">Link embed:</label>
                <!-- atributo value abaixo possui uma sintaxe diferente: $video?->getUrl() que diz que: caso esta váriavel/objeto NÃO for nullo, traga o valor dela que está procurando, aqui, estamos chamando o método getUrl do objeto $video, caso ele não for nullo (significa que o formulário é de atualização), chamamos o retorno do método getUrl, caso FOR nullo (significa que o formulário atual é inserção/'create') e ele não executa nada, deixa como nullo mesmo (como o if ternário que faziamos aqui e deixávamos '' caso a condição fosse falsa-->
                <input name="url" class="campo__escrita" required
                       value="<?= $video?->getUrl() ?>"
                       placeholder="Por exemplo: https://www.youtube.com/embed/FAY1K2aUg5g" id='url'/>
            </div>

            <div class="formulario__campo">
                <label class="campo__etiqueta" for="titulo">Titulo do vídeo:</label>
                <input name="title" class="campo__escrita" required
                       value="<?= $video?->getTitle() ?>"
                       placeholder="Neste campo, dê o nome do vídeo"
                       id='titulo'/>
            </div>

            <div class="formulario__campo">
                <label class="campo__etiqueta" for="canalLogo">Link da logo:</label>
                <input name="channel_logo" class="campo__escrita" required
                       value="<?= $video?->getChannelLogo() ?>"
                       placeholder="Por exemplo: https://yt3.ggpht.com/zlYQzUlo5eWdlJMe9pUU4xkwFiB8cTGaqNglt0H_3Eyik9JMUVpcOknpnhngwWn56eg7zDsTpA=s48-c-k-c0x00ffffff-no-rj"
                       id='canalLogo'/>
            </div>

            <?php if ($action == 'update'): ?>
                <input type="hidden" name="id" value="<?= $video->getId() ?>">
            <?php endif; ?>

            <!-- nesse ponto, o valor de action é update ou create (se adequando a minha lógica dos métodos)-->
            <input class="formulario__botao" name="<?= $action ?>" type="submit" value="Enviar"/>
        </form>

    </main>

<?php require_once __DIR__ . '/components/closing-html.php';