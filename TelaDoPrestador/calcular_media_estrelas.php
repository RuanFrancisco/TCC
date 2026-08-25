<?php
include("conexao.php");

if (isset($_GET['id'])) {
    $cnpj = $_GET['id'];
    

    $consultaMediaEstrelas = "SELECT AVG(estrelas) AS media_estrelas FROM FEEDBACK WHERE cpf_cnpj = '$cnpj'";
    $resultado = mysqli_query($conn, $consultaMediaEstrelas);

    if ($row = mysqli_fetch_assoc($resultado)) {
        echo $row['media_estrelas'];
    } else {
        echo "0"; // Nenhuma avaliação encontrada para o CNPJ
    }
}
?>
