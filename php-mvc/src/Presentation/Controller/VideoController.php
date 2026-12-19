<?php

namespace AluraPlay\Mvc\Presentation\Controller;

use AluraPlay\Mvc\Domain\Repository\VideoRepository;
use AluraPlay\Mvc\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;
use PDO;

class VideoController
{
    public function __construct(private VideoRepository $videoRepository)
    {
    }

    public function index(): void
    {
        $videos = $this->videoRepository->index();
    }
}