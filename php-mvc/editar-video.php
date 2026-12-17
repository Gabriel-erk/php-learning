<?php

use AluraPlay\Mvc\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;

require_once 'src/Infrastructure/Persistence/ConnectionCreator.php';
require_once 'src/Domain/Repository/VideoRepository.php';
require_once 'src/Infrastructure/Repository/VideoPdoRepository.php';

$conn = ConnectionCreator::CreateConnection();
$videoPdoRepository = new VideoPdoRepository($conn);

if ($_GET['id'] === null) {
    header("Location: /?sucesso=0");
    exit();
}

$video = $videoPdoRepository->findById($_GET['id']);
// se existir um input com o id 'update', entra no if para realizar a busca do video no banco, se não, retorna para a tela inicial com a váriavel $sucesso com valor igual a 0
if ($_POST['update']) {
    $video->setTitle($_POST['title']);
    $video->setUrl($_POST['url']);
    try {
        if ($videoPdoRepository->update($video)) {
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
?>
<?php require_once 'components/opening-html.php'; ?>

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

<?php require_once 'components/closing-html.php'; ?>