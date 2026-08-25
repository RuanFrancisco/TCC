<?php
// obter_servico.php

// Verifica se o parâmetro 'cnpj' e 'servico' estão presentes na solicitação
if (isset($_POST['id']) && isset($_POST['servico'])) {
    // Obtém os valores dos parâmetros
    $cnpj = $_POST['id'];
    $numeroServicoSelecionado = $_POST['servico'];

    // Conexão com o banco de dados (substitua os valores pelos seus dados)
    $servername = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "TCC";

    // Criando a conexão
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verifica a conexão
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

    // Consulta para obter os detalhes do serviço selecionado
    $servicoQuery = "SELECT * FROM SERVICOS WHERE cnpj = '$cnpj' LIMIT $numeroServicoSelecionado, 1";
    $servicoResult = $conn->query($servicoQuery);

    if ($servicoResult->num_rows > 0) {
        $servico = $servicoResult->fetch_assoc();
        // Envia os detalhes do serviço como resposta
        echo json_encode($servico);
    } else {
        // O serviço não foi encontrado
        echo json_encode(array('error' => 'Serviço não encontrado'));
    }

    // Fechar a conexão
    $conn->close();
} else {
    // Parâmetros ausentes na solicitação
    echo json_encode(array('error' => 'Parâmetros ausentes'));
}
?>
