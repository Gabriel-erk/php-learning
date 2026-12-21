<?php

namespace AluraPlay\Mvc\Infrastructure\Repository;

use AluraPlay\Mvc\Domain\Model\Video;
use AluraPlay\Mvc\Domain\Repository\VideoRepository;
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

    public function index(): array|PdoException
    {
        $sql = 'SELECT * FROM videos';
        try {
            $stmt = $this->connection->query($sql);
            return $this->hydrateVideos($stmt);
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage());
        }
    }

    /**
     * @return Video[]
     */
    private function hydrateVideos(PDOStatement $stmt): array
    {
        $videosData = $stmt->fetchAll();
        $videos = [];
        foreach ($videosData as $videoData) {
            $videos[] = new Video($videoData['id'], $videoData['title'], $videoData['url'], $videoData['channel_logo']);
        }
        return $videos;
    }

    public function insert(Video $video): bool|PdoException
    {
        $sql = 'INSERT INTO videos(title, url, channel_logo) VALUES(:title, :url, :channel_logo)';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':title', $video->getTitle());
        $stmt->bindValue(':url', $video->getUrl());
        $stmt->bindValue(':channel_logo', $video->getChannelLogo());
        try {
            if ($stmt->execute()) {
                $video->setId($this->connection->lastInsertId());
                return true;
            }
            return false;
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage());
        }
    }

    public function update(Video $video): bool|PdoException
    {
        if (!is_null($video->getId())) {
            try {
                $sql = 'UPDATE videos SET title = :title, url = :url, channel_logo = :channel_logo WHERE id = :id';
                $stmt = $this->connection->prepare($sql);
                $stmt->bindValue(':title', $video->getTitle());
                $stmt->bindValue(':url', $video->getUrl());
                $stmt->bindValue(':channel_logo', $video->getChannelLogo());
                $stmt->bindValue(':id', $video->getId(), PDO::PARAM_INT);
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                throw new PDOException($e->getMessage());
            }
        }
        return $this->insert($video);
    }

    public function delete(Video $video): bool|PdoException
    {
        try {
            $sql = 'DELETE FROM videos WHERE id = :id';
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':id', $video->getId(), PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage());
        }
    }

    public function findById(int $id): ?Video
    {
        $sql = 'SELECT * FROM videos WHERE id = :id';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $videoData = $stmt->fetch();
        if (is_null($videoData)) {
            return null;
        }
        return new Video($videoData['id'], $videoData['title'], $videoData['url'], $videoData['channel_logo']);
    }
}