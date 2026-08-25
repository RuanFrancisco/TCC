<?php
// Verificar se o parâmetro 'cpfCnpj' foi enviado via POST
if (isset($_POST['cpfCnpj'])) {
    // Receber o valor do CPF/CNPJ enviado via POST
    $cpfCnpj = $_POST['cpfCnpj'];

    // Configurações do banco de dados (substitua pelos seus valores)
$host="127.0.0.1";
$user="root";
$password="";
$dbname="TCC";

    // Conexão com o banco de dados
    $con = new mysqli($host, $user, $password, $dbname)
    or die ('Não foi possível fazer conexão com o banco' . mysqli_connect_error());
    

    // Consulta SQL para verificar o CPF/CNPJ nas tabelas CLIENTE, EMPRESA e PRESTADOR
    $sql = "SELECT cpf FROM CLIENTE WHERE cpf = '$cpfCnpj'
            UNION
            SELECT cnpj FROM EMPRESA WHERE cnpj = '$cpfCnpj'
            UNION
            SELECT cnpj FROM PRESTADOR WHERE cnpj = '$cpfCnpj'";

    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        echo "EXISTENTE";
    } else {
        echo "NÃO_EXISTENTE";
    }

    // Fechar a conexão com o banco de dados
    $con->close();
} else {
    echo "Parâmetro 'cpfCnpj' não encontrado.";
}
?>
