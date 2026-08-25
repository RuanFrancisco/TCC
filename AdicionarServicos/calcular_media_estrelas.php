<?php

include("conexao.php");

if (isset($_POST['cnpj'])) {
    $cnpj = $_POST['cnpj'];

    $consultaMediaEstrelas = "SELECT AVG(estrelas) AS media_estrelas FROM FEEDBACK WHERE cpf_cnpj = '$cnpj'";
    $resultado = mysqli_query($conn, $consultaMediaEstrelas);

    if ($row = mysqli_fetch_assoc($resultado)) {
        echo $row['media_estrelas'];
    } else {
        echo "0"; // Nenhuma avaliação encontrada para o CNPJ
    }
}
?>
