<?php

namespace AluraPlay\Mvc\Domain\Repository;

use AluraPlay\Mvc\Domain\Model\Video;
use PDOException;

interface VideoRepository
{
    public function index(): array|PdoException;
    public function insert(Video $video): bool|PdoException;
    public function update(Video $video): bool|PdoException;
    public function delete(Video $video): bool|PdoException;
    public function findById(Video $video): ?Video;
}
