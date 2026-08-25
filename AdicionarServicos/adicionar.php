<?php
require("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifica se os campos de arquivo foram definidos
    if (
        isset($_FILES["imagem1"]) && isset($_FILES["imagem2"]) && isset($_FILES["imagem3"]) &&
        !empty($_FILES["imagem1"]["name"]) && !empty($_FILES["imagem2"]["name"]) && !empty($_FILES["imagem3"]["name"])
    ) {
        // Dados do formulário
        $cnpj = $_POST["cnpj"];
        $categoria = $_POST["categoria"];
        $especificidade = $_POST["especificidade"];
        $detalhe1 = $_POST["detalhe1"];
        $tempo1 = $_POST["tempo1"];
        $precos1 = $_POST["precos1"];
        $detalhe2 = $_POST["detalhe2"];
        $tempo2 = $_POST["tempo2"];
        $precos2 = $_POST["precos2"];
        $detalhe3 = $_POST["detalhe3"];
        $tempo3 = $_POST["tempo3"];
        $precos3 = $_POST["precos3"];
        $descricao = $_POST["descricao"];

        $nome_foto1 = $_FILES["imagem1"]["name"];
        $path_foto1 = "uploads/" . $nome_foto1;

        $nome_foto2 = $_FILES["imagem2"]["name"];
        $path_foto2 = "uploads/" . $nome_foto2;

        $nome_foto3 = $_FILES["imagem3"]["name"];
        $path_foto3 = "uploads/" . $nome_foto3;

        // Move as imagens para o diretório desejado
        move_uploaded_file($_FILES["imagem1"]["tmp_name"], $path_foto1);
        move_uploaded_file($_FILES["imagem2"]["tmp_name"], $path_foto2);
        move_uploaded_file($_FILES["imagem3"]["tmp_name"], $path_foto3);

        // Verifica se a conexão foi estabelecida corretamente
        if ($conn) {
            // Prepara e executa a consulta SQL para inserir os dados na tabela SERVICOS
            $sql = "INSERT INTO SERVICOS (cnpj, categoria, especificidade, detalhe1, detalhe2, detalhe3, duracao1, duracao2, duracao3, preco1, preco2, preco3, nome_foto1, path_foto1, nome_foto2, path_foto2, nome_foto3, path_foto3, descricao)
            VALUES ('$cnpj', '$categoria', '$especificidade', '$detalhe1', '$detalhe2', '$detalhe3', '$tempo1', '$tempo2', '$tempo3', '$precos1', '$precos2', '$precos3', '$nome_foto1', '$path_foto1', '$nome_foto2', '$path_foto2', '$nome_foto3', '$path_foto3', '$descricao')";

            if (mysqli_query($conn, $sql)) {
                echo "<script> alert('Serviço adicionado com sucesso!'); </script>";
            } else {
                echo "Erro ao adicionar serviço: " . mysqli_error($conn);
            }

            // Feche a conexão
            mysqli_close($conn);
        } else {
            echo "Erro na conexão com o banco de dados.";
        }
    } else {
        echo "Por favor, selecione todas as três imagens.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
        <script src="https://kit.fontawesome.com/9f3d446de6.js" crossorigin="anonymous" defer></script>

        <link rel="stylesheet" href="a.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <title>Adicione seus serviços !!</title>
</head>
<body>



<!-- coloque até 3 detalhamentos de serviços !!!! -->


<main class="principal">
<div id="div1" class="side-div">
  <!-- Conteúdo da primeira div -->
  <h1 class="titulo-div1">Adicione seu Serviço !!!</h1>
  <!-- Restante do conteúdo do corpo do HTML -->
  <form method="POST" enctype="multipart/form-data">
  <label for="name" class="cnpj">Confirme seu CNPJ:</label>
  <input type="text" id="cnpj" name="cnpj" class="cnpj-input" placeholder="Seu CNPJ"  onblur="validateCNPJ(this)">
  <input type="button" name="consultar" value="Consultar" class="consultar" onclick="consultarCNPJ()">
  
  <div class="avaliacao-container">
    <label for="avaliacao" class="avaliacao-titulo">Sua avaliação média:</label>
  </div>
  <div class="estrelas">
    <label class="Estrela-Avaliacao">Estrelas:</label>
    <label id="quantidade-estrelas">0</label>
    <br>
    <div class="estrelas-icones">
    <!-- Aqui as estrelas preenchidas serão adicionadas dinamicamente -->
  </div>
    
  </div>
  <a href="/TELAS%20TCC/TelaVerFeedBack/TelaVerFeedBack%20copy.php" class="link-div1">Ver suas 5 últimas avaliações</a>    
</div>

<div id="div2" class="side-div">
<h2>Preencha as informações:</h2>
<form id="salvar-servico-form">
<table>
        <thead>
            <tr style="background-color: #4E4FEB; color: white;">
                <th>Categorias</th>
                <th>Especificidade</th>
                <th>Detalhes</th>
                <th>Duração</th>
                <th>Preços</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td>
    <select name="categoria" id="categoria">
      <option value="" disabled selected>Selecione uma Categoria</option>
      <option value="Serviços Domésticos">Serviços Domésticos</option>
      <option value="Reformas e Construção">Reformas e Construção</option>
      <option value="Cuidados Pessoais">Cuidados Pessoais</option>
      <option value="Entrega e Transporte">Entrega e Transporte</option>
      <option value="Educação e Tutoria">Educação e Tutoria</option>
      <option value="Serviços de Consultorias">Serviços de Consultorias</option>
      <option value="Saúde e Bem-Estar">Saúde e Bem-Estar</option>
    </select>
  </td>
  <td>
    <select name="especificidade" id="especificidade">
      <option value="" disabled selected>Selecione uma Especificidade</option>
    
    </select>
  </td>
                <td> <input type="text" name="detalhe1" placeholder="Ex: Lavagem c/ cândida"></td>
                <td> <input type="text" name="tempo1" placeholder="Ex: 01:30 h "></td>
                <td><input type="text" name="precos1" placeholder="Ex: 200,00 "></td>
            </tr>
            <tr>
              <td><h3>Segundo Detalhe</h3></td>
              <td><h4>(opcional)</h4></td>
              
                <td> <input type="text" name="detalhe2" placeholder="Ex: Lavagem s/ cândida"></td>
                <td> <input type="text" name="tempo2" placeholder="Ex: 02:00 h "></td>
                <td><input type="text" name="precos2" placeholder="Ex: 150,00 "></td>
            </tr>
            <tr>
              <td><h3>Terceiro Detalhe</h3></td>
              <td><h4>(opcional)</h4></td>
              
                <td> <input type="text" name="detalhe3" placeholder="Ex: Lavagem c/ vap"></td>
                <td> <input type="text" name="tempo3"placeholder="Ex: 01:00 h"></td>
                <td><input type="text" name="precos3" placeholder="Ex: 250,00 "></td>
            </tr>
        </tbody>
    </table>

    <div class="input-file-container">
    <label for="imagens" class="custom-file-upload">Adicione fotos desse serviço ( máximo 3 )</label>
    
    <div class="espaco-fotos">
    <input type="file" id="imagem1" name="imagem1" class="imagem-input" accept="image/*">
    <br>
    <input type="file" id="imagem2" name="imagem2" class="imagem-input" accept="image/*">
    <br>
    <input type="file" id="imagem3" name="imagem3" class="imagem-input" accept="image/*">
    </div>
    </div>
    <button id="apagar-existente" class="apagar" type="button">Apagar</button>
    <br>
    <label for="descricao">Descrição:</label>
    <textarea id="descricao" name="descricao" class="descricao" placeholder="Adicione uma descrição para o seu serviço"></textarea>
    <br>
    <button type="submit" name="salvar-servico" class="adicionar-servico">Salvar Serviço</button>
</form>
    <button id="excluir" class="excluir" type="button">Excluir</button>

    
</div>

<script>

// Botão "Apagar"
const botaoApagar = document.getElementById('apagar-existente');
botaoApagar.addEventListener('click', function () {
  // Limpe o conteúdo dos inputs de imagem
  var imagem1Input = document.getElementById('imagem1');
  var imagem2Input = document.getElementById('imagem2');
  var imagem3Input = document.getElementById('imagem3');

  imagem1Input.value = ''; // Limpe o conteúdo do primeiro input de imagem
  imagem2Input.value = ''; // Limpe o conteúdo do segundo input de imagem
  imagem3Input.value = ''; // Limpe o conteúdo do terceiro input de imagem
});


function consultarCNPJ() {
  var cnpj = $("#cnpj").val();
  
  $.ajax({
    type: "POST",
    url: "consulta.php", // O arquivo PHP que fará a consulta
    data: { cnpj: cnpj },
    success: function(response) {
      if (response === "encontrado") {
        alert("CNPJ foi encontrado no Banco de Dados.");
       
        $.ajax({
          type: "POST",
          url: "calcular_media_estrelas.php", // Crie um arquivo PHP para essa consulta
          data: { cnpj: cnpj },
          success: function(mediaEstrelas) {
            atualizarEstrelas(mediaEstrelas);
            // Se o CNPJ foi encontrado, você pode prosseguir para o envio dos documentos aqui
          }
        });

      } else {
        alert("CNPJ não foi encontrado no Banco de Dados.");
        setTimeout(function() {
          $("#cnpj").val("");
        }, 100);
      }
    }
  });
}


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



function validateCNPJ(input) {
  // Remove todos os caracteres não numéricos do valor de entrada
  const numericValue = input.value.replace(/\D/g, '');

  // Verifique se a string resultante tem 14 dígitos (números)
  if (numericValue.length === 14) {
    // O valor é válido, mantenha-o no campo
    input.value = numericValue;
  } else {
    // O valor não é válido, limpe o campo
    input.value = '';
    alert('O CNPJ deve conter 14 números.');
  }
}

// Quando o select da categoria for alterado
document.getElementById('categoria').addEventListener('change', function () {
  var categoriaSelect = document.getElementById('categoria');
  var especificidadeSelect = document.getElementById('especificidade');
  
  // Limpe as opções atuais no select da especificidade
  especificidadeSelect.innerHTML = '<option value="" disabled selected>Selecione uma Especificidade</option>';
  
  // Obtenha a categoria selecionada
  var categoriaSelecionada = categoriaSelect.value;

  // Com base na categoria selecionada, adicione as opções apropriadas no select da especificidade
  if (categoriaSelecionada === 'Serviços Domésticos') {
    var opcoes = ['Limpeza Residencial', 'Limpeza de Piscina', 'Lavanderia', 'Jardinagem', 'Limpeza Pesada'];
    adicionarOpcoes(opcoes);
  } else if (categoriaSelecionada === 'Reformas e Construção') {
    var opcoes = ['Construção', 'Reforma Residencial', 'Pintura', 'Encanamento', 'Eletricidade'];
    adicionarOpcoes(opcoes);
  } else if (categoriaSelecionada === 'Cuidados Pessoais') {
    var opcoes = ['Manicure', 'Sobrancelhas', 'Massagem Terapêutica', 'Estética Facial', 'Estética Corporal', 'Tratamento Capilar', 'Depilação', 'Serviços de Spa', 'Maquiagem', 'Pedicure'];
    adicionarOpcoes(opcoes);
  } else if (categoriaSelecionada === 'Entrega e Transporte') {
    var opcoes = ['Entrega de Alimentos', 'Transporte de Produto', 'Mudanças Residenciais', 'Transporte de Pessoas', 'Transporte de Animais'];
    adicionarOpcoes(opcoes);
  } else if (categoriaSelecionada === 'Educação e Tutoria') {
    var opcoes = ['Aulas Particulares', 'Tutoria Acadêmica', 'Treinamentos Profissionais', 'Cursos', 'Cursos Online'];
    adicionarOpcoes(opcoes);
  } else if (categoriaSelecionada === 'Serviços de Consultorias') {
    var opcoes = ['Financeira', 'Marketing', 'Empresarial', 'Jurídica', 'Recursos Humanos'];
    adicionarOpcoes(opcoes);
  } else if (categoriaSelecionada === 'Saúde e Bem-Estar') {
    var opcoes = ['Terapia', 'Nutrição', 'Coaching Pessoal', 'Yoga', 'Atividades Físicas'];
    adicionarOpcoes(opcoes);
  }
 


  // Função para adicionar opções ao select
  function adicionarOpcoes(opcoes) {
    opcoes.forEach(function (opcao) {
      var option = document.createElement('option');
      option.value = opcao;
      option.text = opcao;
      especificidadeSelect.appendChild(option);
    });
  }
});


// Botão "Excluir"
const botaoExcluir = document.getElementById('excluir');
botaoExcluir.addEventListener('click', function () {
  // Limpe as opções do select de categoria
  var categoriaSelect = document.getElementById('categoria');
  categoriaSelect.value = '';

  // Limpe as opções do select de especificidade
  var especificidadeSelect = document.getElementById('especificidade');
  especificidadeSelect.innerHTML = '<option value="" disabled selected>Selecione uma Especificidade</option>';

 // Limpe os campos de detalhes, duração e preços
 var detalhesInputs = document.querySelectorAll('input[name^="detalhe"]');
  var tempoInputs = document.querySelectorAll('input[name^="tempo"]');
  var precosInputs = document.querySelectorAll('input[name^="precos"]');

  detalhesInputs.forEach(function (input) {
    input.value = '';
  });

  tempoInputs.forEach(function (input) {
    input.value = '';
  });

  precosInputs.forEach(function (input) {
    input.value = '';
  });

  for (var i = 0; i < detalhesInputs.length; i++) {
    detalhesInputs[i].value = '';
    tempoInputs[i].value = '';
    precosInputs[i].value = '';
  }

  var imagem1Input = document.getElementById('imagem1');
  var imagem2Input = document.getElementById('imagem2');
  var imagem3Input = document.getElementById('imagem3');


  imagem1Input.value = ''; // Limpe o conteúdo do primeiro input de imagem
  imagem2Input.value = ''; // Limpe o conteúdo do segundo input de imagem
  imagem3Input.value = ''; // Limpe o conteúdo do terceiro input de imagem

  // Limpe a descrição
  var descricaoTextarea = document.getElementById('descricao');
  descricaoTextarea.value = '';
});






</script>

</body>
</html>