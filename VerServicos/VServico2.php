<?php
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

    // Defina um valor padrão para evitar erros de variável indefinida
$categoria = $especificidade = $detalhe1 = $duracao1 = $preco1 = '';
$detalhe2 = $duracao2 = $preco2 = $detalhe3 = $duracao3 = $preco3 = '';
$descricao = $nome_foto1 = $path_foto1 = $nome_foto2 = $path_foto2 = '';
$nome_foto3 = $path_foto3 = '';

// Verifica se o parâmetro 'cnpj' está presente na URL
if (isset($_GET['id'])) {
    // Obtém o valor do parâmetro 'cnpj' da URL
    $cnpj = $_GET['id'];

    // Conta o número de serviços associados ao CNPJ
    $countQuery = "SELECT COUNT(*) as total FROM SERVICOS WHERE cnpj = '$cnpj'";
    $countResult = $conn->query($countQuery);

    if ($countResult->num_rows > 0) {
        $countData = $countResult->fetch_assoc();
        $numServicos = $countData['total'];
        if ($numServicos == 0) {
            // Se não houver serviços cadastrados, exibe o alerta
            echo '<script>alert("Nenhum serviço cadastrado");</script>';
            // Adiciona um botão "Voltar" que redireciona para a tela anterior
            echo '<br>';

            echo '<button onclick="window.history.back()">Voltar</button>';
            exit; // Encerra o script aqui para evitar a exibição do restante da página
        }
}
}


// Obtém o valor da opção selecionada no SELECT
if (isset($_POST['servicos']) && isset($_GET['id'])) {
    $numeroServicoSelecionado = $_POST['servicos'];
    $cnpj = $_GET['id'];

    // Faz uma nova consulta para obter os detalhes do serviço selecionado
    $servicoQuery = "SELECT * FROM SERVICOS WHERE cnpj = '$cnpj' LIMIT $numeroServicoSelecionado, 1";
    $servicoResult = $conn->query($servicoQuery);

    if ($servicoResult->num_rows > 0) {
        $servico = $servicoResult->fetch_assoc();
        // Atualiza as variáveis com os detalhes do serviço selecionado
        $categoria = $servico['categoria'];
        $especificidade = $servico['especificidade'];
        $detalhe1 = $servico['detalhe1'];
        $duracao1 = $servico['duracao1'];
        $preco1 = $servico['preco1'];
        $detalhe2 = $servico['detalhe2'];
        $duracao2 = $servico['duracao2'];
        $preco2 = $servico['preco2'];
        $detalhe3 = $servico['detalhe3'];
        $duracao3 = $servico['duracao3'];
        $preco3 = $servico['preco3'];
        $descricao = $servico['descricao'];
        $nome_foto1 = $servico['nome_foto1'];
        $path_foto1 = $servico['path_foto1'];
        $nome_foto2 = $servico['nome_foto2'];
        $path_foto2 = $servico['path_foto2'];
        $nome_foto3 = $servico['nome_foto3'];
        $path_foto3 = $servico['path_foto3'];
    }
}


// Fechar a conexão
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seus Serviços !!</title>
    <link rel="stylesheet" href="VerServico1.css">
     <!-- Fonts Google -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">

</head>
<body>
     <main> 





    <div class="primeira">

<h2><u> Qual Serviço ?</u></h2>
<br>
<div class="primeira-label-select">
<label for="servicos">Selecione o seu Serviço:</label>
<select name="servicos" id="servicosSelect">
<?php for ($i = 1; $i <= $numServicos; $i++) : ?>
    <option value="<?php echo $i; ?>"><?php echo   $i . "º" . "   Serviço "; ?></option>
                <?php endfor; ?>
</select>   
</div>
<br>
<input type="button" class="seleciona-servico" value="Selecionar" onclick="atualizarTitulo()">


 </div> <!-- Fim primeira Div -->







        <div class="segunda">
            <?php if (isset($cnpj)) : ?>
                <h2><u id="tituloServico"></u></h2>
                
                <table>
                <th><p>Categoria: <?php echo $categoria; ?></p></th>
                <th><p>Especificidade: <?php echo $especificidade; ?></p></th>
                    <tr>
                        <td><?php echo $detalhe1; ?></td>
                        <td><?php echo $duracao1; ?></td>
                        <td><?php echo $preco1; ?></td>
                    </tr>
                    <tr>
                        <td><?php echo $detalhe2; ?></td>
                        <td><?php echo $duracao2; ?></td>
                        <td><?php echo $preco2; ?></td>
                    </tr>
                    <tr>
                        <td><?php echo $detalhe3; ?></td>
                        <td><?php echo $duracao3; ?></td>
                        <td><?php echo $preco3; ?></td>
                    </tr>
                </table>
                <br>
                <label for="descricao">Descrição:</label>
                <br>
                <textarea name="descricao" id="" cols="30" rows="10" readonly><?php echo $descricao; ?></textarea>
                <div class="terceira">
                    <h2><u>Imagens do Serviço</u></h2>
                    <div class="imagem-container">
                        <img src="<?php echo $path_foto1; ?>" alt="Imagem 1" class="imagem-1">
                        <img src="<?php echo $path_foto2; ?>" alt="Imagem 2" class="imagem">
                        <img src="<?php echo $path_foto3; ?>" alt="Imagem 3" class="imagem">
                    </div>
                </div>
            <?php endif; ?>
        </div> <!-- Fim segunda div -->




    </main>

    <script>
    function atualizarTitulo() {
        // Obtém o elemento select
        var select = document.getElementById("servicosSelect");

        // Obtém o elemento título
        var tituloServico = document.getElementById("tituloServico");

        // Obtém o texto da opção selecionada
        var opcaoSelecionada = select.options[select.selectedIndex].text;

        // Atualiza o conteúdo do título
        tituloServico.innerHTML = "Seu " + opcaoSelecionada;
    }
</script>



</body>
</html>