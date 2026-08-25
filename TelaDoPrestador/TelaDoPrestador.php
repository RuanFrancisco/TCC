<?php
require("conexao.php");

// Verifica se o parâmetro 'id' está presente na URL
if (isset($_GET['id'])) {
    // Pega o valor do parâmetro 'id' e atribui à variável $id
    $id = $_GET['id'];

    // Consulta SQL para obter informações do prestador e seus serviços com base no ID
    $query = "SELECT p.nome, p.email, p.telefone1, p.imagem_path, s.preco1, s.preco2, s.preco3, s.duracao1, s.duracao2, s.duracao3, s.descricao, s.detalhe1, s.detalhe2, s.detalhe3
              FROM prestador p
              INNER JOIN servicos s ON p.cnpj = s.cnpj
              WHERE p.cnpj = '$id'";

    $result = $conn->query($query);

    // Verifica se a consulta foi bem-sucedida
    if ($result) {
        // Obtém os dados do prestador e seus serviços
        $dadosPrestador = $result->fetch_assoc();

        // Atribui os valores às variáveis
        $nome = $dadosPrestador['nome'];
        $email = $dadosPrestador['email'];
        $telefone = $dadosPrestador['telefone1'];
        $imagem = $dadosPrestador['imagem_path'];
        $preco1 = $dadosPrestador['preco1'];
        $preco2 = $dadosPrestador['preco2'];
        $preco3 = $dadosPrestador['preco3'];
        $duracao1 = $dadosPrestador['duracao1'];
        $duracao2 = $dadosPrestador['duracao2'];
        $duracao3 = $dadosPrestador['duracao3'];
        $descricao = $dadosPrestador['descricao'];
        $detalhe1 = $dadosPrestador['detalhe1'];
        $detalhe2 = $dadosPrestador['detalhe2'];
        $detalhe3 = $dadosPrestador['detalhe3'];

        // Fecha o resultado da consulta
        $result->close();
    } else {
        // Trate o caso em que a consulta falhou
        echo "Erro na consulta: " . $conn->error;
        exit; // Ou lida de outra maneira, dependendo do seu fluxo de trabalho
    }
} else {
    // Trate o caso em que 'id' não está presente na URL
    echo "ID não fornecido na URL.";
    exit; // Ou lida de outra maneira, dependendo do seu fluxo de trabalho
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mais Informações</title>

<link rel="stylesheet" href="TelaDoPrestador.css">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
        <script src="https://kit.fontawesome.com/9f3d446de6.js" crossorigin="anonymous" defer></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
    
    <header>

        <h2 class="Titulo-Header">DOB</h2>

        <div class="Links-Header">

            <a href="../Login (Visual montado)/Login.html" class="Paginas-Header" target="_blank">Login</a>
            <a href="" class="Paginas-Header">Serviços</a>
            <a href="../Sobre ( Visual Montado )/Sobre.html" class="Paginas-Header3" target="_blank">Sobre Nós</a>

            <a href="" class="Icone-Header"><i class="fa-brands fa-github"></i></a>
            <a href="" class="Icone-Header"><i class="fa-brands fa-twitter"></i></a>
            <a href="" class="Icone-Header"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="" class="Icone-Header"><i class="fa-brands fa-instagram"></i></a>
        </div>
        

    </header>

   
    <main>
        <div class="box" >
            <img src="<?php echo  $imagem?>" alt="Imagem" class="box-image">
                <div class="labels">
                    <div class="info">
                        <strong>Nome:</strong> <span><?php echo $nome ?></span>
                    </div>
                    <div class="info">
                        <strong>Email:</strong> <span><?php echo $email ?></span>
                    </div>
                    <div class="info">
                        <strong>Telefone: </strong> <span><?php echo $telefone ?></span>
                    </div>
                </div>

                <div class="avaliacao-container">
    <label for="avaliacao" class="avaliacao-titulo">Avaliação média:</label>
  </div>
  <div class="estrelas">
    <label class="Estrela-Avaliacao">Estrelas:</label>
    <label id="quantidade-estrelas">0</label>
    <br>
    <div class="estrelas-icones">
    <!-- Aqui as estrelas preenchidas serão adicionadas dinamicamente -->
  </div>
    
  </div>
                  </div>
        
        </div> <!-- primeiradiv -->

        <div class="box" >
            <h2 class="titulo-detalhes">Detalhes</h2>
                <div class="labels2">
                    <label class="nomes"><?php echo $detalhe1?> </label>
                    <label class="nomes"><?php echo $detalhe2?></label>
                    <label class="nomes"><?php echo $detalhe3?></label>
                    <label class="label4">Descrição:</label>
                    <label class="label5">ENTRE EM CONTATO:</label>
                </div>
        </div><!-- segundadiv -->
        <div class="box">
            <h2 class="titulo-duracao">Duração</h2>
                <div class="labels3">
                    <label class="tempos"><?php echo $duracao1?></label>
                    <label class="tempos"><?php echo $duracao2?></label>
                    <label class="tempos"><?php echo $duracao3?></label>
                    <label class="texto-util"><?php echo $descricao?></label>
                    <div class="Contato">
                    <div class="Contato-icons">
                        <a href="" class="Icone-Header-Contato"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="" class="Icone-Header-Contato"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                 </div>
                </div>

        </div><!-- terceiradiv -->

        <div class="box" >
            <h2 class="titulo-preco">Preço</h2>
            <div class="labels4">
                <label class="precos"><?php echo $preco1?></label>
                <label class="precos"><?php echo $preco2?></label>
                <label class="precos"><?php echo $preco3?></label>
            </div>

        </div><!-- quartadiv -->
    </main>





    <footer>
        <!-- Código do rodapé -->
        <h4 class="texto-footer">© Directed Opus Brasil, 2023 - Todos os direitos reservados</h4>
    </footer>

    <script>

function atualizarEstrelas(mediaEstrelas) {
  var estrelasContainer = $(".estrelas-icones");
  estrelasContainer.empty(); // Limpe as estrelas existentes

  var mediaArredondada = Math.round(mediaEstrelas); // Arredonde a média

  for (var i = 0; i < mediaArredondada; i++) {
    estrelasContainer.append('<i class="fas fa-star maior-espacamento"></i>'); // Adicione uma estrela preenchida
  }

  var estrelasVazias = 5 - mediaArredondada; // O total é 5 estrelas
  for (var i = 0; i < estrelasVazias; i++) {
    estrelasContainer.append('<i class="far fa-star maior-espacamento"></i>'); // Adicione uma estrela vazia
  }

  $("#quantidade-estrelas").text(mediaArredondada); // Atualize a quantidade de estrelas exibidas
}

    </script>


</body>
</html>