<?php

namespace Alura\Mvc\Domain\Repository;

use Alura\Mvc\Domain\Model\Video;

interface VideoRepository
{
    public function index(): array|string;
    public function insert(Video $video): bool|string;
    public function update(Video $video): bool;
    public function delete(Video $video): bool;
    public function findById(Video $video): ?Video;
}
