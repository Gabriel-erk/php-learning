<?php

namespace Alura\Mvc\Infrastructure\Repository;

use Alura\Mvc\Domain\Model\Video;
use Alura\Mvc\Domain\Repository\VideoRepository;
use PDO;
use PDOException;
use PdoStatement;

class VideoPdoRepository implements VideoRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function index(): array|string
    {
        $sql = 'SELECT * FROM videos';
        try {
            $stmt = $this->connection->query($sql);
            return $this->hydrateVideos($stmt);
        } catch (PDOException $e) {
            return $e->getMessage();
        }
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

    public function insert(Video $video): bool|string
    {
        $sql = 'INSERT INTO videos(title, url) VALUES(:title, :url)';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':title', $video->getTitle());
        $stmt->bindValue(':url', $video->getUrl());
        try {
            if ($stmt->execute()) {
                $video->setId($this->connection->lastInsertId());
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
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
