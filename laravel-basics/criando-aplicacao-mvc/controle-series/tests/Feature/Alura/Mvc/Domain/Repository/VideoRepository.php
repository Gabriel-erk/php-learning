<?php

namespace Alura\Mvc\Domain\Repository;

use Alura\Mvc\Domain\Model\Video;

interface VideoRepository
{
    public function index(): array;
    public function insert(Video $video): bool;
    public function update(Video $video): bool;
    public function delete(Video $video): bool;
    public function findById(Video $video): ?Video;
}
