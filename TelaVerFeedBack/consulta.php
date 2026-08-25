<?php
// Inclua o arquivo de conexão com o banco de dados aqui
include("conexao.php");

if (isset($_POST['cpfCnpj'])) {
    $cpfCnpj = mysqli_real_escape_string($con, $_POST['cpfCnpj']);

    $queryCliente = "SELECT * FROM CLIENTE WHERE cpf = '$cpfCnpj'";
    $resultCliente = mysqli_query($con, $queryCliente);

    if (mysqli_num_rows($resultCliente) > 0) {
        $clienteData = mysqli_fetch_assoc($resultCliente);
        $cpfCnpjType = 'Cliente';
    }

    $queryPrestador = "SELECT * FROM PRESTADOR WHERE cnpj = '$cpfCnpj'";
    $resultPrestador = mysqli_query($con, $queryPrestador);

    if (mysqli_num_rows($resultPrestador) > 0) {
        $prestadorData = mysqli_fetch_assoc($resultPrestador);
        $cpfCnpjType = 'Prestador';
    }

    $queryEmpresa = "SELECT * FROM EMPRESA WHERE cnpj = '$cpfCnpj'";
    $resultEmpresa = mysqli_query($con, $queryEmpresa);

    if (mysqli_num_rows($resultEmpresa) > 0) {
        $empresaData = mysqli_fetch_assoc($resultEmpresa);
        $cpfCnpjType = 'Empresa';
    }

    if (isset($cpfCnpjType)) {
        echo json_encode(['success' => $cpfCnpjType . ' encontrado e suas ultimas 5 avaliações: ']);
        exit;
    } else {
        echo json_encode(['error' => 'CPF/CNPJ não encontrado no banco de dados']);
    }
}

// Fecha a conexão com o banco de dados
$con->close();
?>
