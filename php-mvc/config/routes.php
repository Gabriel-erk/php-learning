<?php

use AluraPlay\Mvc\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;
use AluraPlay\Mvc\Presentation\Controller\VideoController;

$videoRepository = new VideoPdoRepository(ConnectionCreator::createConnection());

require_once __DIR__ . '/../vendor/autoload.php';

return [
    // seguindo as boas práticas, para se criar uma rota, fazemos da seguinte forma, o nosso arquivo atual vai retornar (com o return na linha acima) um array associativo contendo conjuntos de chave-valor, onde a chave == 'MÉTODO HTTP PIPE(|) URL/NOME_DA_ROTA' == 'GET|/novo-video' e o valor dessa chave vai ser o NOME da classe que será utilizada (como no exemplo abaixo: VideoController::class)
    // método acima mais comumente usado, porém, no meu caso, diferente do código do instrutor, no meu arquivo principal, para chamar as rotas (public/indexBeforeSettingRoute.php) eu não uso apenas um método ao final do código, eu uso um método para CADA vez que entra em um if (se é uma rota ou não) logo, eu não posso simplesmente retornar o nome da classe que será utilizada, será uma abordagem melhor devolver logo uma instância da classe (passando sua dependência/injetando sua dependência aqui mesmo) como valor para cada chave do array associativo abaixo
    'GET|/' => new VideoController($videoRepository),
    'GET|/enviar-video' => new VideoController($videoRepository),
    'POST|/enviar-video' => new VideoController($videoRepository),
    'GET|/editar-video' => new VideoController($videoRepository),
    'POST|/editar-video' => new VideoController($videoRepository),
    'POST|/excluir-video' => new VideoController($videoRepository)
];