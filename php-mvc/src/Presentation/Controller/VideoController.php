<?php

namespace AluraPlay\Mvc\Presentation\Controller;

use AluraPlay\Mvc\Domain\Repository\VideoRepository;
use AluraPlay\Mvc\Domain\Model\Video;
use InvalidArgumentException;
use JetBrains\PhpStorm\NoReturn;
use PDOException;
use Exception;

class VideoController
{
    public function __construct(private VideoRepository $videoRepository)
    {
    }

    public function index(): void
    {
        $videos = $this->videoRepository->index();
        // abaixo pode-se visualizar o processo de 'renderizar/carregar' um arquivo html, dentro de um método
        require_once __DIR__ . '/../../../components/opening-html.php';
        // é necessário esse fechamento para começar a carregar código html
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
        <?php require_once __DIR__ . '/../../../components/closing-html.php';
    }

    /**
     * @param string $action
     * @param ?Video $video
     * @return void
     */
    private function loadForm(string $action, ?Video $video): void
    {
        // método in_array para verificar se o valor da váriavel $action está dentro do array que passei no segundo parâmetro do metódo ( ['store', 'update'] ) e o terceiro parâmetro é se eu desejo comparação estrita ou não (comparação de tipo E valor
        if (in_array($action, ['store', 'update'], true)) {
            throw new InvalidArgumentException('Operação inválida.');
        }

        if ($action == 'update' && $video === null) {
            throw new InvalidArgumentException('É necessário informar um vídeo.');
        }

        require_once __DIR__ . '/../../../components/opening-html.php'; ?>

        <main class="container">

            <form class="container__formulario" method="post">
                <h2 class="formulario__titulo">Envie um vídeo!</h2>
                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="url">Link embed:</label>
                    <input name="url" class="campo__escrita" required
                           value="<?= $action == 'update' ? $video->getUrl() : ''; ?>"
                           placeholder="Por exemplo: https://www.youtube.com/embed/FAY1K2aUg5g" id='url'/>
                </div>

                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="titulo">Titulo do vídeo:</label>
                    <input name="title" class="campo__escrita" required
                           value="<?= $action == 'update' ? $video->getTitle() : ''; ?>"
                           placeholder="Neste campo, dê o nome do vídeo"
                           id='titulo'/>
                </div>

                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="canalLogo">Link da logo:</label>
                    <input name="channel_logo" class="campo__escrita" required
                           value="<?= $action == 'update' ? $video->getChannelLogo() : ''; ?>"
                           placeholder="Por exemplo: https://yt3.ggpht.com/zlYQzUlo5eWdlJMe9pUU4xkwFiB8cTGaqNglt0H_3Eyik9JMUVpcOknpnhngwWn56eg7zDsTpA=s48-c-k-c0x00ffffff-no-rj"
                           id='canalLogo'/>
                </div>

                <input class="formulario__botao" name="create" type="submit" value="Enviar"/>
            </form>

        </main>

        <?php require_once __DIR__ . '/../../../components/closing-html.php';
    }

    public function store(): void
    {
        // se existir um input com o id 'create', entra no if para realizar a inserção do video no banco, se não, retorna para a tela inicial com a váriavel $sucesso com valor igual a 0
        if ($_POST['create']) {
            $video = new Video(
                    null,
                    $_POST['title'],
                    $_POST['url'],
                    $_POST['channel_logo']
            );

            try {
                if ($this->videoRepository->insert($video)) {
                    header('location: /?sucesso=1');
                    exit();
                }
                header('location: /?sucesso=0');
                exit();
            } catch (PDOException $e) {
                var_dump($e->getMessage());
                exit();
            }
        }

        require_once __DIR__ . '/../../../components/opening-html.php'; ?>

        <main class="container">

            <form class="container__formulario" method="post">
                <h2 class="formulario__titulo">Envie um vídeo!</h2>
                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="url">Link embed:</label>
                    <input name="url" class="campo__escrita" required
                           placeholder="Por exemplo: https://www.youtube.com/embed/FAY1K2aUg5g" id='url'/>
                </div>

                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="titulo">Titulo do vídeo:</label>
                    <input name="title" class="campo__escrita" required placeholder="Neste campo, dê o nome do vídeo"
                           id='titulo'/>
                </div>

                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="canalLogo">Link da logo:</label>
                    <input name="channel_logo" class="campo__escrita" required
                           placeholder="Por exemplo: https://yt3.ggpht.com/zlYQzUlo5eWdlJMe9pUU4xkwFiB8cTGaqNglt0H_3Eyik9JMUVpcOknpnhngwWn56eg7zDsTpA=s48-c-k-c0x00ffffff-no-rj"
                           id='canalLogo'/>
                </div>

                <input class="formulario__botao" name="create" type="submit" value="Enviar"/>
            </form>

        </main>

        <?php require_once __DIR__ . '/../../../components/closing-html.php';
    }

    public function update(): void
    {
        if ($_GET['id'] === null) {
            header("Location: /?sucesso=0");
            exit();
        }

        $video = $this->videoRepository->findById($_GET['id']);
        // se existir um input com o id 'update', entra no if para realizar a busca do video no banco, se não, retorna para a tela inicial com a váriavel $sucesso com valor igual a 0
        if ($_POST['update']) {
            $video->setTitle($_POST['title']);
            $video->setUrl($_POST['url']);
            try {
                if ($this->videoRepository->update($video)) {
                    header('location: /?sucesso=1');
                    exit();
                }
                header('location: /?sucesso=0');
                exit();
            } catch (Exception $e) {
                var_dump($e->getMessage());
                exit();
            }
        }

        require_once __DIR__ . '/../../../components/opening-html.php'; ?>

        <main class="container">

            <form class="container__formulario" action="" method="post">
                <h2 class="formulario__titulo">Envie um vídeo!</h2>
                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="url">Link embed:</label>
                    <input name="url" class="campo__escrita" required value="<?= $video->getUrl(); ?>"
                           placeholder="Por exemplo: https://www.youtube.com/embed/FAY1K2aUg5g" id='url'/>
                </div>

                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="titulo">Titulo do vídeo:</label>
                    <input name="title" class="campo__escrita" required value="<?= $video->getTitle() ?>"
                           placeholder="Neste campo, dê o nome do vídeo"
                           id='titulo'/>
                </div>

                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="canalLogo">Link da logo:</label>
                    <input name="channel_logo" class="campo__escrita" required value="<?= $video->getChannelLogo() ?>"
                           placeholder="Por exemplo: https://yt3.ggpht.com/zlYQzUlo5eWdlJMe9pUU4xkwFiB8cTGaqNglt0H_3Eyik9JMUVpcOknpnhngwWn56eg7zDsTpA=s48-c-k-c0x00ffffff-no-rj"
                           id='canalLogo'/>
                </div>

                <div class="formulario__campo">
                    <input type="hidden" name="id" value="<?= $video->getId(); ?>">
                </div>

                <input class="formulario__botao" name="update" type="submit" value="Enviar"/>
            </form>

        </main>

        <?php require_once __DIR__ . '/../../../components/closing-html.php';
    }

    #[NoReturn]
    public function delete(): void
    {
        $video = $this->videoRepository->findById(intval($_POST['id']));
        if (!is_null($video) && $this->videoRepository->delete($video)) {
            header('location: /?sucesso=1');
            exit();
        }

        header('location: /?sucesso=0');
        exit();
    }
}