<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entre no site</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Login.css">

    <script>
        // Função para exibir uma mensagem de erro semelhante a um alert
        function exibirMensagemDeErro(mensagem) {
            alert(mensagem);
        }
    </script>
</head>
<body>

<div class="login-container">
    <div class="login-title">Login</div>
    <form method="POST">
        <div class="form-group">
            <label for="cpf-cnpj">CPF ou CNPJ:</label>
            <input type="text" id="cpf-cnpj" name="cpf-cnpj" placeholder="Digite seu CPF ou CNPJ"
                   onfocus="removePlaceholder(this)" onblur="restorePlaceholder(this)" required>
        </div>

        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha"
                   onfocus="removePlaceholder(this)" onblur="restorePlaceholder(this)" required>
        </div>

        <button type="submit" class="login-btn">Entrar</button>
    </form>
</div>

<?php
// Incluir o arquivo de conexão com o banco de dados
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recuperar as credenciais do formulário
    $cpfCnpj = $_POST["cpf-cnpj"];
    $senha = $_POST["senha"];

    // Consultar o banco de dados para verificar as credenciais em todas as três tabelas
    $query = "SELECT 'CLIENTE' AS tipo, cpf AS id FROM CLIENTE WHERE cpf = '$cpfCnpj' AND senha = '$senha'
              UNION
              SELECT 'PRESTADOR' AS tipo, cnpj AS id FROM PRESTADOR WHERE cnpj = '$cpfCnpj' AND senha = '$senha'
              UNION
              SELECT 'EMPRESA' AS tipo, cnpj AS id FROM EMPRESA WHERE cnpj = '$cpfCnpj' AND senha = '$senha'";

    $result = mysqli_query($con, $query);

    if ($result) {
        // Verificar se encontrou um registro correspondente
        if (mysqli_num_rows($result) == 1) {
            // Autenticação bem-sucedida, redirecionar para a página de perfil apropriada
            $row = mysqli_fetch_assoc($result);
            $tipo = $row["tipo"];
            $id = $row["id"];

            if ($tipo === 'CLIENTE') {
                header("Location:/TELAS%20TCC/Serviços/Servicos.php?id=$id");
            } elseif ($tipo === 'PRESTADOR') {
                header("Location:/TELAS%20TCC/Serviços/ServiçoPREMP.php?id=$id");
            } elseif ($tipo === 'EMPRESA') {
                header("Location:/TELAS%20TCC/Serviços/ServiçoPREMP.php?id=$id");
            }
            exit();
        } else {
            // Credenciais inválidas, exibir uma mensagem de erro semelhante a um alert
            echo '<script>exibirMensagemDeErro("CPF ou CNPJ, senha errados.");</script>';
        }
    } else {
        // Erro na consulta ao banco de dados, exibir uma mensagem de erro semelhante a um alert
        echo '<script>exibirMensagemDeErro("Erro no banco de dados. Por favor, tente novamente mais tarde.");</script>';
    }
}

// Fechar a conexão com o banco de dados
mysqli_close($con);
?>

</body>
</html>
