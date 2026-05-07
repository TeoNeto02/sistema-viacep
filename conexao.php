<?php

$host = "sqlXXX.infinityfree.com";
$usuario = "if0_XXXXXXX";
$senha = "SUA_SENHA";
$banco = "if0_XXXXXXX_sistema_cep";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

?>
