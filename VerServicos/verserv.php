<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Serviços</title>
    <link rel="stylesheet" href="VerServico.css">
    <!-- Inclua a biblioteca jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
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
                        <option value="<?php echo $i; ?>"><?php echo $i . "º" . "   Serviço "; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <br>
            <!-- Use o botão para acionar a função de atualização -->
            <input type="button" class="seleciona-servico" value="Selecionar" onclick="atualizarServico()" onclick="atualizarServico1()";>
        </div> <!-- Fim primeira Div -->

        <div class="segunda">
            <h2><u id="tituloServico">Escolha um serviço</u></h2>
            <table>
                <th><p id="categoria"></p></th>
                <th><p id="especificidade"></p></th>
                <tr>
                    <td id="detalhe1"></td>
                    <td id="duracao1"></td>
                    <td id="preco1"></td>
                </tr>
                <tr>
                    <td id="detalhe2"></td>
                    <td id="duracao2"></td>
                    <td id="preco2"></td>
                </tr>
                <tr>
                    <td id="detalhe3"></td>
                    <td id="duracao3"></td>
                    <td id="preco3"></td>
                </tr>
            </table>
            <br>
            <label for="descricao">Descrição:</label>
            <br>
            <textarea name="descricao" id="descricao" cols="30" rows="10" readonly></textarea>
            <div class="terceira">
                <h2><u>Imagens do Serviço</u></h2>
                <div class="imagem-container">
                    <img id="imagem1" alt="Imagem 1" class="imagem-1">
                    <img id="imagem2" alt="Imagem 2" class="imagem">
                    <img id="imagem3" alt="Imagem 3" class="imagem">
                </div>
            </div>
        </div> <!-- Fim segunda div -->
    </main>

    <script>

        function atualizarServico(){
                   // Obtém o elemento select
        var select = document.getElementById("servicosSelect");

// Obtém o elemento título
var tituloServico = document.getElementById("tituloServico");

// Obtém o texto da opção selecionada
var opcaoSelecionada = select.options[select.selectedIndex].text;

// Atualiza o conteúdo do título
tituloServico.innerHTML = "Seu " + opcaoSelecionada;
        }

        function atualizarServico1() {

       
            // Obtém o valor do serviço selecionado
            var numeroServicoSelecionado = document.getElementById("servicosSelect").value;

            // Faz uma solicitação AJAX para obter os detalhes do serviço
            $.ajax({
                type: "POST",
                url: "obter-servico.php", // Substitua pelo caminho correto do seu arquivo PHP
                data: { servico: numeroServicoSelecionado, id: "<?php echo $cnpj; ?>" },
                dataType: 'json',
                success: function (response) {
                    // Atualiza a segunda div com os detalhes do serviço
                    document.getElementById("tituloServico").innerHTML = "Seu " + response.categoria;
                    document.getElementById("categoria").innerHTML = "Categoria: " + response.categoria;
                    document.getElementById("especificidade").innerHTML = "Especificidade: " + response.especificidade;
                    document.getElementById("detalhe1").innerHTML = response.detalhe1;
                    document.getElementById("duracao1").innerHTML = response.duracao1;
                    document.getElementById("preco1").innerHTML = response.preco1;
                    document.getElementById("detalhe2").innerHTML = response.detalhe2;
                    document.getElementById("duracao2").innerHTML = response.duracao2;
                    document.getElementById("preco2").innerHTML = response.preco2;
                    document.getElementById("detalhe3").innerHTML = response.detalhe3;
                    document.getElementById("duracao3").innerHTML = response.duracao3;
                    document.getElementById("preco3").innerHTML = response.preco3;
                    document.getElementById("descricao").innerHTML = response.descricao;
                    document.getElementById("imagem1").src = response.path_foto1;
                    document.getElementById("imagem2").src = response.path_foto2;
                    document.getElementById("imagem3").src = response.path_foto3;
                },
                error: function (error) {
                    // Em caso de erro, você pode tratar conforme necessário
                    console.error("Erro ao obter detalhes do serviço:", error);
                }
            });
        }
    </script>
</body>
</html>