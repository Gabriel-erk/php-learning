<?php

namespace Alura\Mvc\Src\Infrastructure\Repository;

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
        $sql = 'INSERT INTO videos(title, url) VALUES(:title, :url)';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':title', $video->getTitle());
        $stmt->bindValue(':url', $video->getUrl());
        return $stmt->execute();
    }

    public function update(Video $video): bool
    {
        if (!is_null($video->getId())) {
            $sql = 'UPDATE videos SET title = :title, url = :url WHERE id = :id';
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':title', $video->getTitle());
            $stmt->bindValue(':url', $video->getUrl());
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