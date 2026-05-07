<?php

include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cep = $_POST['cep'];
    $logradouro = $_POST['logradouro'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $numero = $_POST['numero'];
    $complemento = $_POST['complemento'];

    $sql = "INSERT INTO enderecos
    (cep, logradouro, bairro, cidade, estado, numero, complemento)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "sssssss",
        $cep,
        $logradouro,
        $bairro,
        $cidade,
        $estado,
        $numero,
        $complemento
    );

    if ($stmt->execute()) {
        echo "
        <script>
            alert('Endereço salvo com sucesso!');
            window.location.href='index.html';
        </script>
        ";
    } else {
        echo "Erro ao salvar: " . $stmt->error;
    }

    $stmt->close();
}

$conexao->close();

?>
