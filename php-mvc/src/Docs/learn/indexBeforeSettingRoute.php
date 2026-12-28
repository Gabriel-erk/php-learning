<?php
//
//use AluraPlay\Mvc\Infrastructure\Persistence\ConnectionCreator;
//use AluraPlay\Mvc\Infrastructure\Repository\VideoPdoRepository;
//use AluraPlay\Mvc\Presentation\Controller\VideoController;
//
//require_once __DIR__ . '/../vendor/autoload.php';
//
//$videoController = new VideoController(new VideoPdoRepository(ConnectionCreator::CreateConnection()));
//
//// arquivo que estamos trabalhando agora é um front-controller, um 'controlador frontal, pois tudo passa por ele primeiro, o nosso autoload vai ser chamado APENAS neste arquivo e todo arquivo chamadao a partir daqui, conseguirá usufruir do autoloader, toda vez que entrarmos na página ou pedirmos para acessar uma 'rota' (/enviar-video, /editar-video, /excluir-video...acessar essas 'rotas', chamo de rotas pois elas não possuem extensão, cairá na página index e o php fará o redirecionamento correto para a página desejada)
//
//// por padrão, o comportamento de um servidor embutido do php, sempre que tentarmos acessar alguma url, que não possua uma extensão (.php, .css, .html...) ele irá redirecionar para o arquivo indexBeforeSettingRoute.php/index.html, SEMPRE, logo, sempre que uma 'rota' não existir, cairá aqui, claro, se for um arquivo com extensão, ele vai tentar procurar e talvez não ache e por isso, não caia na indexBeforeSettingRoute.php
//
//// váriavel superglobal $_SERVER nos dá acesso a muitas informações de CABEÇALHO, incluindo método que veio na requisição (POST ou GET) CASO tenha acontecido uma, se não aconteceu, não virá nenhum valor na chave da váriavel superglobal responsável por armazenar qual metódo veio narequisição
//// uma dessas outras informações da superglobal $_SERVER é a PATH_INFO que está sendo usada abaixo, ela é responsável por armazenar a 'rota' que o usuário desejava acessar, este é nosso front-controller, sempre que a aplicação for acessada, cairá nele primeiro e ele tomará as decisões de para ONDE o usuário será redirecionado
//// abaixo é usado uma sequência padrão de ifs, onde, caso na url esteja /, mande para a página de listagem de videos, caso seja '/enviar-video, CARREGUE o arquivo de enviar-video.php, pois é exatamente isso que o require_once faz, ele CARREGA um arquivo inteiro na nossa página/arquivo atual, logo, 'aqui na index, teremos todo o contéudo da página carregada'
//// minha url pode não ter nenhum valor sendo passo para ela, pode ser que esteja vazio, sem um /, sem um '/enviar-video'... e consequentemente, a chave 'PATH_INFO' não vai existir, se ela não existe, como eu comparo se ela é igual a / e redireciono para a página de listagem-videos (nossa index. quando falamos do laravel)? por isso, verificamos se a chave PATH_INFO NÃO existe no array $_SERVER (como o método array_keys_exists e permitimos que entre no if se o mesmo retornar false por conta do efeito de negação '!'), assim mesmo a chave PATH_INFO não existindo OU seu valor sendo exatamente igual a /, carregará o arquivo de listagem-videos
//if (!array_key_exists("PATH_INFO", $_SERVER) || $_SERVER["PATH_INFO"] === "/") {
//    // método responsável por carregar meu html (que exibirá a página inicial do sistema, listando todos os vídeos registrados) e a lógica por trás dele, pegando os dados de um repositório e devolvendo um html listando esses dados, ele, por ser um método de um controller, quando chega aqui, é este método que vai 'devolver' uma 'Response'/Resposta para a requisição feita ao nosso servidor php (que pode-se obeservar no IF, a 'Request'/Requisição aqui foi por um caminho na url ($_SERVER["PATH_INFO"] exatamente igual a /, onde, caso isso seja verdade ou a chave "PATH_INFO" não exista no array $_SERVER, nosso controller devolverá a mesma resposta/Response para o usuário == carregar o html dentro do método index listando todos os dados do banco)
//    $videoController->index();
//} else if ($_SERVER["PATH_INFO"] === "/enviar-video") {
//    $videoController->store();
//} else if ($_SERVER["PATH_INFO"] === "/editar-video") {
//    $videoController->update();
//} else if ($_SERVER["PATH_INFO"] === "/excluir-video") {
//    $videoController->delete();
//} else {
//    // caso caia aqui, significa que foi realizada uma tentativa de acesso a uma página que NÃO existe, logo, chamamos um método que passa o STATUS CODE: 404 ,
//    // estamos enviando um cabeçalho (header) chamado de status code com o valor de 404 (poderiamos fazer isso com a função header(), como usamos para mandar um valor para o cabeçalho de Location, porém, a forma abreviada é o método abaixo:http_response_code(códigoQueDesejamosEnviarParaOcabecalhoStatusCode), onde navegador já irá realizar uma estilização para nós (aquela padrão de quando estamos sem internet ou uma página não é carregada para nós)
//    http_response_code(404);
//}