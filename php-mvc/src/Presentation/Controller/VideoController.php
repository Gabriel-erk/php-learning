<?php

namespace AluraPlay\Mvc\Presentation\Controller;

use AluraPlay\Mvc\Domain\Repository\VideoRepository;
use AluraPlay\Mvc\Domain\Model\Video;
use InvalidArgumentException;
use JetBrains\PhpStorm\NoReturn;
use PDOException;
use Exception;

class VideoController implements Controller
{
    public function __construct(private VideoRepository $videoRepository)
    {
    }

    public function index(): void
    {
        $videos = $this->videoRepository->index();
        // chamando minha view (página html) abaixo, assim, removemos o html que estava inserido neste método e conseguimos permitir que nosso controller apenas faça sua função: receber e tratar requisições (e devolvendo uma resposta/Response)
        require_once  __DIR__ . '/../../../views/index.php';
    }

    /**
     * @param string $action
     * @param ?Video $video
     * @return void
     */
    private function loadForm(string $action, ?Video $video): void
    {
        // método in_array para verificar se o valor da váriavel $action está dentro do array que passei no segundo parâmetro do metódo ( ['store', 'update'] ) e o terceiro parâmetro é se eu desejo comparação estrita ou não (comparação de tipo E valor
        if (!in_array($action, ['store', 'update'], true)) {
            throw new InvalidArgumentException('Operação inválida.');
        }

        if ($action == 'update' && $video === null) {
            throw new InvalidArgumentException('É necessário informar um vídeo.');
        }

        $title = $action == 'store' ? 'Envie' : 'Edite';

        require_once __DIR__ . '/../../../views/form.php';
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

        $this->loadForm('store', null);
    }

    public function update(): void
    {
        if ($_GET['id'] === null) {
            header("Location: /?sucesso=0");
            exit();
        }

        $video = $this->videoRepository->findById($_GET['id']);
        // se existir um input com o name 'update', entra no if para realizar a busca do video no banco, se não, retorna para a tela inicial com a váriavel $sucesso com valor igual a 0
        if ($_POST['update']) {
            var_dump($_POST);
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

        $this->loadForm('update', $video);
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