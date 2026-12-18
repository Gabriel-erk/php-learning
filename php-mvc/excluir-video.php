<?php

use AluraPlay\Mvc\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;

$conn = ConnectionCreator::CreateConnection();
$videoPdoRepository = new VideoPdoRepository($conn);

$video = $videoPdoRepository->findById(intval($_POST['id']));
if (!is_null($video) && $videoPdoRepository->delete($video)) {
    header('location: /?sucesso=1');
    exit();
}

header('location: /?sucesso=0');
exit();