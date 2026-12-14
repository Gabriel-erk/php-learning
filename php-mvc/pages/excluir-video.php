<?php

use AluraPlay\Src\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Src\Infrastructure\Repository\VideoPdoRepository;

require_once '../src/Infrastructure/Persistence/ConnectionCreator.php';
require_once '../src/Domain/Repository/VideoRepository.php';
require_once '../src/Infrastructure/Repository/VideoPdoRepository.php';

$conn = ConnectionCreator::CreateConnection();
$videoPdoRepository = new VideoPdoRepository($conn);

if (filter_var($_POST['userId'], FILTER_VALIDATE_INT)) {
    $video = $videoPdoRepository->findById($_POST['userId']);
    if (!is_null($video) && $videoPdoRepository->delete($video)) {
        header('location: index.php?sucesso=1');
    } else {
        header('location: index.php?sucesso=0');
    }
}