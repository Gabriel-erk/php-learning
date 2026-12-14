<?php

namespace AluraPlay\Src\Infrastructure\Repository;

use AluraPlay\Src\Domain\Model\Video;
use AluraPlay\Src\Domain\Repository\VideoRepository;
use PDO;
use PdoStatement;

class VideoPdoRepository implements VideoRepository
{
    private PDO $connection;
    public function __construct(PDO $connection){
        $this->connection = $connection;
    }

    public function index(): array
    {
        $sql = 'SELECT * FROM videos';
        $stmt = $this->connection->query($sql);
        return $this->hydrateVideos($stmt);
    }

    private function hydrateVideos(PDOStatement $stmt): array
    {
        $videosData = $stmt->fetchAll();
        $videos = [];
        foreach ($videosData as $videoData) {
            $videos[] = new Video($videoData['id'], $videoData['title'], $videoData['url']);
        }
        return $videos;
    }

    public function insert(Video $video): bool
    {
        if ($this->save($video)) {
            $video->setId($this->connection->lastInsertId());
            return true;
        }
        return $this->update($video);
    }

    private function save(Video $video): bool
    {
        // filter_var usado para filtrar váriaveis com base numa condição que impormos, o primeiro parâmetro é a 'váriavel' que queremos filtrar e o segundo parâmetro COMO queremos filtrar, aqui estamos usando a constante: FILTER_SANITIZE_URL que filtra se o valor do primeiro parâmetro É uma URL e caso tenha QUALQUER caracter inválido de uma URL, ele remove (por isso o SANITIZE, de: limpar mesmo)
        // logo, estamos validando a nossa URL para ver se ela REALMENTE é uma URL antes de tentar inserir no nosso banco de dados
        $url = filter_var($video->getUrl(), FILTER_SANITIZE_URL);
        // isso aqui está nesse filter_var simplesmente pq o instrutor do curso mandou mesmo, não tem nada para filtrar de fato aqui
        $title = filter_var($video->getTitle());
        // caso o valor de $url OU $title for ESTRITAMENTE igual a false, retornaremos false (se for estritamente igual a false, significa que não passou no filtro, logo, não é uma URL/titulo válido)
        if ($url === false || $title === false) {
            return false;
        }

        $sql = 'INSERT INTO videos(title, url) VALUES(:title, :url)';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':url', $url);
        return $stmt->execute();
    }

    public function update(Video $video): bool
    {
        if (!is_null($video->getId())) {
            $url = filter_var($video->getUrl(), FILTER_SANITIZE_URL);
            $title = filter_var($video->getTitle());
            if ($url === false || $title === false) {
                return false;
            }

            $sql = 'UPDATE videos SET title = :title, url = :url WHERE id = :id';
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':title', $title);
            $stmt->bindValue(':url', $url);
            $stmt->bindValue(':id', $video->getId(), PDO::PARAM_INT);
            return $stmt->execute();
        }
        return $this->insert($video);
    }

    public function delete(Video $video): bool
    {
        $sql = 'DELETE FROM videos WHERE id = :id';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $video->getId(), PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function findById(Video $video): ?Video
    {
        $sql = 'SELECT * FROM videos WHERE id = :id';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $video->getId(), PDO::PARAM_INT);
        $stmt->execute();
        $videoData = $stmt->fetch();
        if (is_null($videoData)) {
            return null;
        }
        return new Video($videoData['id'], $videoData['title'], $videoData['url']);
    }
}