<?php

use AluraPlay\Mvc\Infrastructure\Persistence\ConnectionCreator;
use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;
use AluraPlay\Mvc\Presentation\Controller\VideoController;

require_once __DIR__ . '/../vendor/autoload.php';

$videoController = new VideoController(new VideoPdoRepository(ConnectionCreator::CreateConnection()));

// arquivo que estamos trabalhando agora é um front-controller, um 'controlador frontal, pois tudo passa por ele primeiro, o nosso autoload vai ser chamado APENAS neste arquivo e todo arquivo chamadao a partir daqui, conseguirá usufruir do autoloader, toda vez que entrarmos na página ou pedirmos para acessar uma 'rota' (/enviar-video, /editar-video, /excluir-video...acessar essas 'rotas', chamo de rotas pois elas não possuem extensão, cairá na página index e o php fará o redirecionamento correto para a página desejada)

// por padrão, o comportamento de um servidor embutido do php, sempre que tentarmos acessar alguma url, que não possua uma extensão (.php, .css, .html...) ele irá redirecionar para o arquivo indexBeforeSettingRoute.php/index.html, SEMPRE, logo, sempre que uma 'rota' não existir, cairá aqui, claro, se for um arquivo com extensão, ele vai tentar procurar e talvez não ache e por isso, não caia na indexBeforeSettingRoute.php

// váriavel superglobal $_SERVER nos dá acesso a muitas informações de CABEÇALHO, incluindo método que veio na requisição (POST ou GET) CASO tenha acontecido uma, se não aconteceu, não virá nenhum valor na chave da váriavel superglobal responsável por armazenar qual metódo veio narequisição
// uma dessas outras informações da superglobal $_SERVER é a PATH_INFO que está sendo usada abaixo, ela é responsável por armazenar a 'rota' que o usuário desejava acessar, este é nosso front-controller, sempre que a aplicação for acessada, cairá nele primeiro e ele tomará as decisões de para ONDE o usuário será redirecionado

$videoRepository = new VideoPdoRepository(ConnectionCreator::CreateConnection());
// a única coisa que esse arquivo faz é RETORNAR um array associativo, então, não tem problema de fazer com que a váriavel $routes receba como valor um require_once, pois ele vai receber como valor APENAS o array associativo retornado por esse arquivo, nem uma outra lógica com php, nem arquivo html, pois o arquivo apenas RETORNA um array
$routes = require_once __DIR__ . '/../config/routes.php';
// pathInfo vai guardar a nossa 'rota atual/página que o usuário quer acessar agora', então verificamos a nossa váriavel superglobal $_SERVER na chave PATH_INFO == rota digitada na url (recurso == requisição do front-end para o nosso back-end (controller) tratar e devolver uma resposta (Response))
// caso $_SERVER['PATH_INFO'] NÃO possua um valor, o valor que será passado a váriavel $pathInfo será '/', pois caso não tenha achado a rota procurada, mande-me para a index é isso que o '??' significa, caso não ache valor na primeira expressão ($_SERVER['PATH_INFO'] use o valor da segunda '/'
$pathInfo = $_SERVER['PATH_INFO'] ?? '/';
$httpMethod = $_SERVER['REQUEST_METHOD'];

$controller = $routes["$httpMethod|$pathInfo"];

if ("$httpMethod|$pathInfo" == 'GET|/') {
    $controller->index();
} else if ("$httpMethod|$pathInfo" == 'GET|/enviar-video' || "$httpMethod|$pathInfo" == 'POST|/enviar-video') {
    $controller->store();
} else if ("$httpMethod|$pathInfo" == 'GET|/editar-video' || "$httpMethod|$pathInfo" == 'POST|/editar-video') {
    $controller->update();
} else if ("$httpMethod|$pathInfo" == 'POST|/excluir-video') {
    $controller->delete();
} else {
    // se chegar até aqui, significa que o conjunto: MÉTODO_HTTP|URL (ex: POST|/enviar-video) não existe
    // código abaixo nos entrega uma página de código de status http 404 (recurso não encontrado, recurso == url procurada)
    http_response_code(404);
}