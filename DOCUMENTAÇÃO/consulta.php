<?php
include("conexao.php");

if (isset($_POST['cnpj'])) {
    $cnpj = $_POST['cnpj'];

    // Realize a consulta no banco de dados aqui
    // Você pode usar as informações do CNPJ para consultar as tabelas "EMPRESA" e "PRESTADOR"
    
    // Exemplo de consulta (você deve adaptar isso às suas tabelas e estrutura de banco de dados)
    $consultaEmpresa = "SELECT * FROM EMPRESA WHERE cnpj = '$cnpj'";
    $consultaPrestador = "SELECT * FROM PRESTADOR WHERE cnpj = '$cnpj'";
    
     // Execute as consultas
     $resultEmpresa = mysqli_query($conn, $consultaEmpresa);
     $resultPrestador = mysqli_query($conn, $consultaPrestador);

         
    // Se encontrar, envie a resposta "encontrado"
    if (mysqli_num_rows($resultEmpresa) > 0 || mysqli_num_rows($resultPrestador) > 0) {
        echo "encontrado";
    } else {
        echo "nao-encontrado";
    }
}
?>