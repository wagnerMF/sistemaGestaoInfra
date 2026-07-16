<?php

    $servidor = 'wmfgestaoti.mysql.dbaas.com.br';
    $usuario = 'wmfgestaoti';
    $senha = 'W@25ddjh@#5sef';
    $banco = 'wmfgestaoti';
    
    //$conexao = new mysqli($dbHost,$dbUsername,$dbPassword,$dbName);
    $conexao = new mysqli(
    $servidor,
    $usuario,
    $senha,
    $banco
);

if($conexao->connect_error){
    die("Erro de conexão: " . $conexao->connect_error);
}

$conexao->set_charset("utf8mb4");



?>