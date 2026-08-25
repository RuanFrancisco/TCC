<?php
include 'conexao.php';


// Verifica se o parâmetro 'id' está presente na URL
if (isset($_GET['id'])) {
    // Obtém o valor do parâmetro 'id' e atribui à variável $cnpj
    $cnpj = $_GET['id'];

    // Consulta para obter dados da tabela usando o $cnpj
    $sql = "SELECT * FROM SERVICOS WHERE cnpj = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cnpj);
    $stmt->execute();
    $result = $stmt->get_result();
    $dados_servico = $result->fetch_assoc();

    // Atribuir valores a variáveis
    $categoria = $dados_servico['categoria'];
    $especificidade = $dados_servico['especificidade'];
    $detalhe1 = $dados_servico['detalhe1'];
    $duracao1 = $dados_servico['duracao1'];
    $preco1 = $dados_servico['preco1'];
    $detalhe2 = $dados_servico['detalhe2'];
    $duracao2 = $dados_servico['duracao2'];
    $preco2 = $dados_servico['preco2'];
    $detalhe3 = $dados_servico['detalhe3'];
    $duracao3 = $dados_servico['duracao3'];
    $preco3 = $dados_servico['preco3'];
    $descricao = $dados_servico['descricao'];
    $path_foto1 = $dados_servico['path_foto1'];
    $path_foto2 = $dados_servico['path_foto2'];
    $path_foto3 = $dados_servico['path_foto3'];

    // Restante do seu código PHP aqui...

    // Agora, crie um SELECT COUNT() para contar os registros para o CNPJ na tabela
    $count_sql = "SELECT COUNT(*) AS total FROM SERVICOS WHERE cnpj = ?";
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param("s", $cnpj);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $count_row = $count_result->fetch_assoc();
    $total_registros = $count_row['total'];

    if ($total_registros == 0) {
        echo '<script>
                alert("Você não tem serviços cadastrados.");
                window.location.href = document.referrer;
              </script>';
        exit;
    }

} else {
    // Se o parâmetro 'id' não estiver presente na URL, redirecione ou trate de acordo
    echo "ID não encontrado na URL.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Serviços</title>
    <link rel="stylesheet" href="VerServico.css">


</head>
<body>
<main>

<div class="primeira">

<h2><u> Qual Serviço ?</u></h2>
    <br>
    <div class="primeira-label-select">
        <label for="servicos">Selecione o seu Serviço:</label>
        <form method="post">
        <select name="servico" id="servico">
            <?php
            // Loop para gerar as opções com base no número de serviços
            for ($i = 1; $i <= $total_registros; $i++) {
                echo "<option value=\"$i\">$i º Serviço</option>";
            }
            ?>
        </select>
    </div>
    <br>
    <input type="submit" class="seleciona-servico" value="Selecionar" onclick="atualizarTitulo()">
    </form>

 </div> <!-- Fim primeira Div -->




<div class="segunda">
<h2 id="seu-servico-title">Seu serviço </h2>
    <br>
            <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Obtém o valor selecionado do serviço
                $servico_selecionado = isset($_POST['servico']) ? $_POST['servico'] : 1;

                // Consulta para obter dados do serviço selecionado
                $sql_servico = "SELECT * FROM SERVICOS WHERE cnpj = ? ORDER BY id LIMIT 1 OFFSET ?";
                $stmt_servico = $conn->prepare($sql_servico);
                $servico_offset = $servico_selecionado - 1;
                $stmt_servico->bind_param("si", $cnpj, $servico_offset);
                $stmt_servico->execute();
                $result_servico = $stmt_servico->get_result();
                $dados_servico = $result_servico->fetch_assoc();

                // Atribuir valores a variáveis
                $categoria = $dados_servico['categoria'];
                $especificidade = $dados_servico['especificidade'];
                $detalhe1 = $dados_servico['detalhe1'];
                $duracao1 = $dados_servico['duracao1'];
                $preco1 = $dados_servico['preco1'];
                $detalhe2 = $dados_servico['detalhe2'];
                $duracao2 = $dados_servico['duracao2'];
                $preco2 = $dados_servico['preco2'];
                $detalhe3 = $dados_servico['detalhe3'];
                $duracao3 = $dados_servico['duracao3'];
                $preco3 = $dados_servico['preco3'];
                $descricao = $dados_servico['descricao'];
                $path_foto1 = $dados_servico['path_foto1'];
                $path_foto2 = $dados_servico['path_foto2'];
                $path_foto3 = $dados_servico['path_foto3'];

                // Restante do seu código HTML
            }
            ?>

    <table>
        <tr>
            <th><?php echo $categoria; ?></th>
            <th><?php echo $especificidade; ?></th>
        </tr>

        <tr>
            <td class="th1"><?php echo $detalhe1; ?></td>
            <td class="th1"><?php echo $duracao1; ?></td>
            <td class="th1"><?php echo $preco1; ?></td>
        </tr>

        <tr>
            <td class="th1"><?php echo $detalhe2; ?></td>
            <td class="th1"><?php echo $duracao2; ?></td>
            <td class="th1"><?php echo $preco2; ?></td>
        </tr>

        <tr>
            <td class="th1"><?php echo $detalhe3; ?></td>
            <td class="th1"><?php echo $duracao3; ?></td>
            <td class="th1"><?php echo $preco3; ?></td>
        </tr>
    </table>
    <br>

    <label for="descricao">Descrição:</label>
    <br>
    <textarea name="descricao" readonly id="descricao" cols="30" rows="5"><?php echo $descricao; ?></textarea>

    <div class="terceira">
        <h2><u>Imagens do Serviço</u></h2>
        <div class="imagem-container">
            <img src="<?php echo $path_foto1; ?>" alt="Imagem 1" class="imagem-1">
            <img src="<?php echo $path_foto2; ?>" alt="Imagem 2" class="imagem">
            <img src="<?php echo $path_foto3; ?>" alt="Imagem 3" class="imagem">
        </div>
    </div>

</div> <!-- Fim segunda div -->
 


</main>



<script>
        function atualizarTitulo() {
            var select = document.getElementById("servico");
            var selectedOption = select.options[select.selectedIndex].text;
            document.getElementById("seu-servico-title").innerText = selectedOption;
        }
    </script>

</body>
</html>