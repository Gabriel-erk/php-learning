<?php

use AluraPlay\Mvc\Domain\Model\Video;
use AluraPlay\Mvc\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;

$conn = ConnectionCreator::CreateConnection();
$videoPdoRepository = new VideoPdoRepository($conn);

// se existir um input com o id 'create', entra no if para realizar a inserção do video no banco, se não, retorna para a tela inicial com a váriavel $sucesso com valor igual a 0
if ($_POST['create']) {
    $video = new Video(
            null,
            $_POST['title'],
            $_POST['url'],
    );

    try {
        if ($videoPdoRepository->insert($video)) {
            header('location: /?sucesso=1');
            exit();
        }
        header('location: /?sucesso=0');
        exit();
    } catch (PDOException $e) {
        var_dump($e->getMessage());
        exit();
        $message = $e->getMessage();
        header("location: /?erro=$message");
    }
}
?>

<?php require_once 'components/opening-html.php'; ?>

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

<?php require_once 'components/closing-html.php'; ?>