<?php

// arquivo que estamos trabalhando agora é um front-controller, um 'controlador frontal, pois tudo passa por ele primeiro, o nosso autoload vai ser chamado APENAS neste arquivo e todo arquivo chamadao a partir daqui, conseguirá usufruir do autoloader, toda vez que entrarmos na página ou pedirmos para acessar uma 'rota' (/enviar-video, /editar-video, /excluir-video...acessar essas 'rotas', chamo de rotas pois elas não possuem extensão, cairá na página index e o php fará o redirecionamento correto para a página desejada)

// por padrão, o comportamento de um servidor embutido do php, sempre que tentarmos acessar alguma url, que não possua uma extensão (.php, .css, .html...) ele irá redirecionar para o arquivo index.php/index.html, SEMPRE, logo, sempre que uma 'rota' não existir, cairá aqui, claro, se for um arquivo com extensão, ele vai tentar procurar e talvez não ache e por isso, não caia na index.php

// váriavel superglobal $_SERVER nos dá acesso a muitas informações de CABEÇALHO, incluindo método que veio na requisição (POST ou GET) CASO tenha acontecido uma, se não aconteceu, não virá nenhum valor na chave da váriavel superglobal responsável por armazenar qual metódo veio narequisição
// uma dessas outras informações da superglobal $_SERVER é a PATH_INFO que está sendo usada abaixo, ela é responsável por armazenar a 'rota' que o usuário desejava acessar, este é nosso front-controller, sempre que a aplicação for acessada, cairá nele primeiro e ele tomará as decisões de para ONDE o usuário será redirecionado
// abaixo é usado uma sequência padrão de ifs, onde, caso na url esteja /, mande para a página de listagem de videos, caso seja '/enviar-video, CARREGUE o arquivo de enviar-video.php, pois é exatamente isso que o require_once faz, ele CARREGA um arquivo inteiro na nossa página/arquivo atual, logo, 'aqui na index, teremos todo o contéudo da página carregada'
// minha url pode não ter nenhum valor sendo passo para ela, pode ser que esteja vazio, sem um /, sem um '/enviar-video'... e consequentemente, a chave 'PATH_INFO' não vai existir, se ela não existe, como eu comparo se ela é igual a / e redireciono para a página de listagem-videos (nossa index. quando falamos do laravel)? por isso, verificamos se a chave PATH_INFO NÃO existe no array $_SERVER (como o método array_keys_exists e permitimos que entre no if se o mesmo retornar false por conta do efeito de negação '!'), assim mesmo a chave PATH_INFO não existindo OU seu valor sendo exatamente igual a /, carregará o arquivo de listagem-videos
if (!array_key_exists("PATH_INFO", $_SERVER) || $_SERVER["PATH_INFO"] === "/") {
    require_once 'listagem-videos.php';
} else if ($_SERVER["PATH_INFO"] === "/enviar-video") {
    require_once 'enviar-video.php';
} else if ($_SERVER["PATH_INFO"] === "/editar-video") {
    require_once 'editar-video.php';
} else if ($_SERVER["PATH_INFO"] === "/excluir-video") {
    require_once 'excluir-video.php';
}