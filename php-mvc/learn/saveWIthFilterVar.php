<?php

//private function save(Video $video): bool
//{
//     filter_var usado para filtrar váriaveis com base numa condição que impormos, o primeiro parâmetro é a 'váriavel' que queremos filtrar e o segundo parâmetro COMO queremos filtrar, aqui estamos usando a constante: FILTER_SANITIZE_URL que filtra se o valor do primeiro parâmetro É uma URL e caso tenha QUALQUER caracter inválido de uma URL, ele remove (por isso o SANITIZE, de: limpar mesmo)
//     logo, estamos validando a nossa URL para ver se ela REALMENTE é uma URL antes de tentar inserir no nosso banco de dados
//     $url = filter_var($video->getUrl(), FILTER_SANITIZE_URL);
//     isso aqui está nesse filter_var simplesmente pq o instrutor do curso mandou mesmo, não tem nada para filtrar de fato aqui
//      $title = filter_var($video->getTitle());
//     caso o valor de $url OU $title for ESTRITAMENTE igual a false, retornaremos false (se for estritamente igual a false, significa que não passou no filtro, logo, não é uma URL/titulo válido)
//            if ($url === false || $title === false) {
//                return false;
//            }
//
//    $sql = 'INSERT INTO videos(title, url) VALUES(:title, :url)';
//    $stmt = $this->connection->prepare($sql);
//    $stmt->bindValue(':title', $video->getTitle());
//    $stmt->bindValue(':url', $video->getUrl());
//    return $stmt->execute();
//}