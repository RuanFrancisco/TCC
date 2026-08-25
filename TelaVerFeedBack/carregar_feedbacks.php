<?php
include("conexao.php");

if (isset($_POST['cpfCnpj'])) {
    $cpfCnpj = mysqli_real_escape_string($con, $_POST['cpfCnpj']);

    // Consulta feedbacks relacionados ao CPF ou CNPJ
    $queryFeedbacks = "SELECT * FROM FEEDBACK WHERE cpf_cnpj = '$cpfCnpj'";
    $resultFeedbacks = mysqli_query($con, $queryFeedbacks);

    $feedbackArray = [];
    $totalEstrelas = 0;
    $numFeedbacks = mysqli_num_rows($resultFeedbacks);

    while ($row = mysqli_fetch_assoc($resultFeedbacks)) {
        $feedbackArray[] = $row['feedback_text'];
        $totalEstrelas += $row['estrelas'];
    }

    // Calcula a média de estrelas
    $mediaEstrelas = ($numFeedbacks > 0) ? $totalEstrelas / $numFeedbacks : 0;

    // Prepara os dados de resposta em formato JSON
    $response = [
        'success' => true,
        'feedback' => $feedbackArray,
        'mediaEstrelas' => $mediaEstrelas
    ];

    echo json_encode($response);
} else {
    // Caso não seja fornecido um CPF/CNPJ válido
    $response = [
        'error' => 'CPF/CNPJ inválido ou não fornecido'
    ];

    echo json_encode($response);
}

// Fecha a conexão com o banco de dados
$con->close();
?>
