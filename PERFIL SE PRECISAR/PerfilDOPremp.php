<?php
// Conecte-se ao banco de dados (use o código de conexão que você já tem)
include("conexao.php");

// Função para limpar e validar dados
function limpar_entrada($entrada) {
    $entrada = trim($entrada);
    $entrada = stripslashes($entrada);
    $entrada = htmlspecialchars($entrada);
    return $entrada;
}

// Verifique se o CPF foi passado como parâmetro na URL
if (isset($_GET['id'])) {
    $cnpj = limpar_entrada($_GET['id']);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Dados foram enviados via formulário, vamos atualizar o banco de dados
        $novoNome = limpar_entrada($_POST['nome']);
        $novoEmail = limpar_entrada($_POST['email']);
        $novaSenha = limpar_entrada($_POST['senha']);
        $novoTelefone1 = limpar_entrada($_POST['telefone1']);
        $novoTelefone2 = limpar_entrada($_POST['telefone2']);
        
        $updateQueryCliente = "UPDATE PRESTADOR SET nome = '$novoNome', email = '$novoEmail', senha = '$novaSenha', telefone1 = '$novoTelefone1', telefone2 = '$novoTelefone2' WHERE cnpj = '$cnpj'";
        $updateResultCliente = $con->query($updateQueryCliente);

        $novaRegiao = limpar_entrada($_POST['regiao']);
        $novoEstado = limpar_entrada($_POST['estado']);
        $novaCidade = limpar_entrada($_POST['cidade']);
        $novaReferencia = limpar_entrada($_POST['referencia']);

        $updateQueryRegiao = "UPDATE REGIAO_PRESTADOR SET regiao = '$novaRegiao', estado = '$novoEstado', cidade = '$novaCidade', ponto_de_referencia = '$novaReferencia' WHERE cnpj_prestador = '$cnpj'";
        $updateResultRegiao = $con->query($updateQueryRegiao);

        if ($updateResultCliente && $updateResultRegiao) {
            echo '<script>alert("Dados atualizados com sucesso!");</script>';
        } else {
            echo '<script>alert("Erro ao atualizar dados.");</script>';
        }
    }

    // Consulta SQL para buscar as informações do cliente e localidade pelo CPF
    $query = " SELECT p.*, rp.estado, rp.regiao, rp.cidade, rp.ponto_de_referencia
    FROM PRESTADOR p
    LEFT JOIN REGIAO_PRESTADOR rp ON p.cnpj = rp.cnpj_prestador
    WHERE p.cnpj = '$cnpj'";
$result = $con->query($query);

    if ($result->num_rows > 0) {
        // Se houver resultados, preencha os campos de entrada com as informações do cliente e localidade
        $row = $result->fetch_assoc();
        $nome = $row['nome'];
        $email = $row['email'];
        $telefone1 = $row['telefone1'];
        $telefone2 = $row['telefone2'];
        $senha = $row['senha'];
        $regiao = $row['regiao'];
        $estado = $row['estado'];
        $cidade = $row['cidade'];
        $referencia = $row['ponto_de_referencia'];
    }

    $pasta="uploads/";

if (isset($_FILES['profileImageInput'])) {
    $profileImageInput = $_FILES['profileImageInput'];
    $NomeDoprofileImageInput = $profileImageInput['name'];
    // $novoNomeDoprofileImageInput = uniqid();
    $extensaoprofileImageInput = strtolower(pathinfo($NomeDoprofileImageInput, PATHINFO_EXTENSION));
    $pathDoprofileImageInput = $pasta . $NomeDoprofileImageInput . "." . $extensaoprofileImageInput;
    $moverprofileImageInput = move_uploaded_file($profileImageInput["tmp_name"], $pathDoprofileImageInput);
}
     if(isset($cnpj) && isset($NomeDoprofileImageInput)){

       // Consulta SQL para atualizar a imagem de perfil do cliente
       $sql = "UPDATE PRESTADOR SET imagem = '$NomeDoprofileImageInput', imagem_path = '$pathDoprofileImageInput' WHERE cnpj = '$cnpj'";

       if ($con->query($sql) === TRUE) {
           echo '<script>alert("Imagem de perfil atualizada com sucesso!");</script>';
       } else {
           echo '<script>alert("Erro ao atualizar imagem de perfil: ' . $con->error . '");</script>';
       }


     }
}





// Agora, feche a conexão com o banco de dados
$con->close();
?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="premp1.css">
        <title> Suas Informações</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
    <!-- Icons -->
    <script src="https://kit.fontawesome.com/9f3d446de6.js" crossorigin="anonymous" defer></script>
    

    </head>
    <body>
        
        <header>
            <!-- Código do cabeçalho -->
            <h2 class="Titulo-Header">DOB</h2>
            
            <div class="Links-Header">

                <a href="/TELAS%20TCC/Home/TelaHome.html" class="Paginas-Header">Home</a>
                <a href="/TELAS%20TCC/Login/Login.php" class="Paginas-Header">Login</a>
                <a href="/TELAS%20TCC/Serviços/Servicos.php" class="Paginas-Header">Serviços</a>
                <a href="/TELAS%20TCC/TelaDarFeedback/TelaDarFeedBack.php" class="Paginas-Header" target="_blank">Dê uma opinião</a>
                <a href="/TELAS%20TCC/TelaVerFeedBack/TelaVerFeedBack%20copy.php" class="Paginas-Header" target="_blank">Avaliações</a>
                <a href="/TELAS%20TCC/Sobre/Sobre.html" class="Paginas-Header3" target="_blank">Sobre Nós</a>

                <a href="" class="Icone-Header"><i class="fa-brands fa-github"></i></a>
                <a href="" class="Icone-Header"><i class="fa-brands fa-twitter"></i></a>
                <a href="" class="Icone-Header"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="" class="Icone-Header"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </header>

        <main>
            <!-- Código do main com três divisões iguais -->
            
            <div class="divisao">
            <form action="" method="post" enctype="multipart/form-data">
                <img class="profile-image" id="profileImage"  src="<?php echo $pathDoprofileImageInput; ?>" alt="">
                <input type="file" id="profileImageInput" name="profileImageInput" accept="image/*" style="display: none;">
             <button id="changeImageButton" class="changeImageButton" type="button">Sua Foto</button>
         </div>     <!--  div da imagem -->


            <div class="divisao">

                <div class="divisao">
                    <!-- Conteúdo da segunda divisão -->
                    <h3 class="section-title">Informações Pessoais</h3>
                    <div class="input-container">
                       
                    <label for="nome">Nome completo:</label>
        <input type="text" id="nome" name="nome" value="<?php echo $nome; ?>" readonly data-original-value="<?php echo $nome; ?>">
    </div>
    <div class="input-container">
        <label for="CNPJ">CNPJ:</label>
        <input type="text" id="CNPJ" name="CNPJ" value="<?php echo $cnpj; ?>" readonly data-original-value="<?php echo $cnpj; ?>">
    </div>
    <div class="input-container">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>" readonly data-original-value="<?php echo $email; ?>">
    </div>
    <div class="input-container">
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" value="<?php echo $senha; ?>" readonly data-original-value="<?php echo $senha; ?>">
    </div>
    <div class="input-container">
        <label for="telefone1">Telefone 1:</label>
        <input type="text" id="telefone1" name="telefone1" value="<?php echo $telefone1; ?>" readonly data-original-value="<?php echo $telefone1; ?>">
    </div>
    <div class="input-container">
        <label for="telefone2">Telefone 2:</label>
        <input type="text" id="telefone2" name="telefone2" value="<?php echo $telefone2; ?>" readonly data-original-value="<?php echo $telefone2; ?>">
            
        </div>
        
    
        
                    <a href="http://localhost/TELAS%20TCC/AdicionarServicos/adicionar.php" class="link-servico">ADICIONE SEUS SERVIÇOS</a>
                    <a href="http://localhost/TELAS%20TCC/VerServicos/VerServicoOficial.php?id=<?php echo isset($cnpj) ? $cnpj : ''; ?>" class="link-servico">VER SEUS SERVIÇOS</a>
                    <a href="http://localhost/TELAS%20TCC/DOCUMENTAÇÃO/documentacao.php" class="link-servico">DOCUMENTAÇÃO</a>
        
                </div>

   
                
        </div>      <!--  div maior -->


            </div>
            <div class="divisao">
                <h3 class="section-title">Sua localidade</h3>
                <div class="input-container">
                <label for="regiao">Região:</label>
        <input type="text" id="regiao" name="regiao" value="<?php echo $regiao; ?>" readonly data-original-value="<?php echo $regiao; ?>">
    </div>
    <div class="input-container">
        <label for="estado">Estado:</label>
        <input type="text" id="estado" name="estado" value="<?php echo $estado; ?>" readonly data-original-value="<?php echo $estado; ?>">
    </div>
    <div class="input-container">
        <label for="cidade">Cidade:</label>
        <input type="text" id="cidade" name="cidade" value="<?php echo $cidade; ?>" readonly data-original-value="<?php echo $cidade; ?>">
    </div>
    <div class="input-container">
        <label for="referencia">Ponto de referência:</label>
        <textarea id="referencia" readonly name="referencia" data-original-value="<?php echo $referencia; ?>"><?php echo $referencia; ?></textarea>
    </div>
                <button class="alterar-btn" id="alterar-btn" type="button">Alterar informações</button>
                <button class="cancelar-btn" id="cancelar-btn" type="button">Cancelar</button>
                <input type="submit" class="salvar-btn" id="salvar-btn" value="Salvar"></button>
            </div>
            </form>
        </main>

        <footer>
            <!-- Código do rodapé -->
            <h4 class="texto-footer">© Directed Opus Brasil, 2023 - Todos os direitos reservados</h4>
        </footer>


        <script>


    const profileImage = document.getElementById('profileImage');
    const profileImageInput = document.getElementById('profileImageInput');
    const changeImageButton = document.getElementById('changeImageButton');

    changeImageButton.addEventListener('click', () => {
        profileImageInput.click();
    });

    profileImageInput.addEventListener('change', (event) => {
        const selectedFile = event.target.files[0];
        if (selectedFile) {
            const reader = new FileReader();
            reader.onload = (e) => {
                profileImage.src = e.target.result;
            };
            reader.readAsDataURL(selectedFile);
        }

    });


          // Obtém os elementos dos botões
const alterarBtn = document.getElementById("alterar-btn");
const cancelarBtn = document.getElementById("cancelar-btn");
const salvarBtn = document.getElementById("salvar-btn");

const CNPJInput = document.getElementById("CNPJ");
const nomeInput = document.getElementById("nome");
const emailInput = document.getElementById("email");
const senhaInput = document.getElementById("senha");
const telefone1Input = document.getElementById("telefone1");
const telefone2Input = document.getElementById("telefone2");
const regiaoInput = document.getElementById("regiao");
const estadoInput = document.getElementById("estado");
const cidadeInput = document.getElementById("cidade");
const referenciaTextarea = document.getElementById("referencia");

let originalValues = {};

// Define um manipulador de evento para o botão "Alterar informações"
alterarBtn.addEventListener("click", function () {

    originalValues = {
        nome: nomeInput.value,
        email: emailInput.value,
        senha: senhaInput.value,
        telefone1: telefone1Input.value,
        telefone2: telefone2Input.value,
        regiao: regiaoInput.value,
        estado: estadoInput.value,
        cidade: cidadeInput.value,
        referencia: referenciaTextarea.value
    };

    nomeInput.removeAttribute("readonly");
    emailInput.removeAttribute("readonly");
    senhaInput.removeAttribute("readonly");
    telefone1Input.removeAttribute("readonly");
    telefone2Input.removeAttribute("readonly");
    regiaoInput.removeAttribute("readonly");
    estadoInput.removeAttribute("readonly");
    cidadeInput.removeAttribute("readonly");
    referenciaTextarea.removeAttribute("readonly");

    // Adiciona/Remove classes CSS para alterar a aparência do botão
    alterarBtn.classList.toggle("alterar-active");
    cancelarBtn.classList.toggle("cancelar-active");
    salvarBtn.classList.toggle("salvar-active");

    if (alterarBtn.classList.contains("alterar-active")) {
        // Quando clicar em "Alterar informações" novamente, mostra os botões
        cancelarBtn.style.display = "block";
        salvarBtn.style.display = "block";
        // Altera o estilo do botão "Alterar informações" quando clicado
        alterarBtn.style.backgroundColor = "white";
        alterarBtn.style.color = "#4E4FEB";
    } else {
        // Quando clicar em "Cancelar", oculta os botões e restaura o estilo original
        cancelarBtn.style.display = "none";
        salvarBtn.style.display = "none";
        alterarBtn.style.backgroundColor = ""; // Volta ao estilo padrão
        alterarBtn.style.color = ""; // Volta ao estilo padrão
    }
});
cancelarBtn.addEventListener("click", function () {
        // Oculta os botões "Cancelar" e "Salvar"
        cancelarBtn.style.display = "none";
        salvarBtn.style.display = "none";

        // Restaura o estilo original do botão "Alterar informações"
        alterarBtn.style.backgroundColor = ""; // Volta ao estilo padrão
        alterarBtn.style.color = ""; // Volta ao estilo padrão

        nomeInput.value = originalValues.nome;
    emailInput.value = originalValues.email;
    senhaInput.value = originalValues.senha;
    telefone1Input.value = originalValues.telefone1;
    telefone2Input.value = originalValues.telefone2;
    regiaoInput.value = originalValues.regiao;
    estadoInput.value = originalValues.estado;
    cidadeInput.value = originalValues.cidade;
    referenciaTextarea.value = originalValues.referencia;

    nomeInput.setAttribute("readonly", "readonly");
    emailInput.setAttribute("readonly", "readonly");
    senhaInput.setAttribute("readonly", "readonly");
    telefone1Input.setAttribute("readonly", "readonly");
    telefone2Input.setAttribute("readonly", "readonly");
    regiaoInput.setAttribute("readonly", "readonly");
    estadoInput.setAttribute("readonly", "readonly");
    cidadeInput.setAttribute("readonly", "readonly");
    referenciaTextarea.setAttribute("readonly", "readonly");
    });


        </script>


        </body>

</html>

