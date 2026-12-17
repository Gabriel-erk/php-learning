<?php

use AluraPlay\Mvc\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;

$conn = ConnectionCreator::CreateConnection();
$videoPdoRepository = new VideoPdoRepository($conn);

if (filter_input($_POST['userId'], FILTER_VALIDATE_INT)) {
    $video = $videoPdoRepository->findById($_POST['userId']);
    if (!is_null($video) && $videoPdoRepository->delete($video)) {
        header('location: /?sucesso=1');
    } else {
        header('location: /?sucesso=0');
    }
}