<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dê seu FeedBack !!</title>

  <link rel="stylesheet" href="TelaDarFeedBack.css">

<!-- Fonts Google -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
<!-- Icons -->
<script src="https://kit.fontawesome.com/9f3d446de6.js" crossorigin="anonymous" defer></script>

</head>
<body>

    <header>

        <h2 class="Titulo-Header">DOB</h2>

        <div class="Links-Header">

            <a href="http://localhost/TELAS%20TCC/Home/TelaHome.html"  class="Paginas-Header">Home</a>
            <a href="/TELAS TCC/Login/Login.php" class="Paginas-Header" >Login</a>
            <a href="/TELAS%20TCC/Serviços/Servicos.php" class="Paginas-Header">Serviços</a>
            <a href="http://localhost/TELAS%20TCC/TelaVerFeedBack/TelaVerFeedBack%20copy.php" class="Paginas-Header">Avaliações</a>
            <a href="/TELAS%20TCC/Sobre/Sobre.html" class="Paginas-Header3" >Sobre Nós</a>

            <a href="https://github.com" class="Icone-Header"><i class="fa-brands fa-github"></i></a>
            <a href="https://twitter.com" class="Icone-Header"><i class="fa-brands fa-twitter"></i></a>
            <a href="https://web.whatsapp.com" class="Icone-Header"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="https://www.instagram.com" class="Icone-Header"><i class="fa-brands fa-instagram"></i></a>
        </div>
        

    </header>

    <!-- fim header -->


    <main>
        <div class="div-25">
           
            <h2 class="titulo-centralizado">Quem você procura?</h2>
            <div class="input-container">
                <label for="cpf-cnpj">CPF ou CNPJ:</label>
                <input type="text" id="cpf-cnpj" name="cpf-cnpj" placeholder="SOMENTE NÚMEROS">
            </div>
            <button class="procurar-button" id="procurar-button">Procurar</button>
        </div>

        <div class="div-75">
            <h2 class="titulo-esquerda">Avalie</h2>
            <div class="rating" id="starsContainer">
            <input type="radio" name="stars" id="star5" value="1"><label for="star5"><i class="far fa-star"></i></label>
            <input type="radio" name="stars" id="star4" value="2"><label for="star4"><i class="far fa-star"></i></label>
            <input type="radio" name="stars" id="star3" value="3"><label for="star3"><i class="far fa-star"></i></label>
            <input type="radio" name="stars" id="star2" value="4"><label for="star2"><i class="far fa-star"></i></label>
            <input type="radio" name="stars" id="star1" value="5"><label for="star1"><i class="far fa-star"></i></label>


            </div>

            <div class="estrelas">
                <label>Estrelas:</label>
                <span id="quantidade-estrelas">0</span>
            </div>

            <label class="label-feedback">Dê seu feedback aqui:</label>

            <div class="textarea-container">
                <textarea class="feedback-textarea" rows="5" cols="50" id="feedback-textarea"></textarea>
                <button class="registre-button"  id="registre-button">Registre</button>
            </div>
            <input type="hidden" id="stars" name="stars" value="0">
        </div>

    </main>



    
    <footer>

        <h4 class="texto-footer">© Directed Opus Brasil, 2023 - Todos os direitos reservados</h4>
 
     </footer>
     <!-- fim footer -->

 
     
     <script>
        document.addEventListener("DOMContentLoaded", function () {
            const stars = document.querySelectorAll('input[name="stars"]');
            const labels = document.querySelectorAll('.rating label');
            const quantidadeEstrelas = document.getElementById('quantidade-estrelas');
            const feedbackTextarea = document.getElementById('feedback-textarea');
            const cpfCnpjInput = document.getElementById('cpf-cnpj');
            const procurarButton = document.getElementById('procurar-button');
            const registreButton = document.getElementById('registre-button');
            const starsInput = document.getElementById('stars'); // Novo campo oculto



           // Função para atualizar a exibição das estrelas ao clicar
function atualizarEstrelas(i) {
    quantidadeEstrelas.textContent = i + 1; // Atualiza a quantidade de estrelas no elemento HTML
    starsInput.value = i + 1; // Atualiza o valor oculto do campo 'stars' no formulário

    // Loop através de todos os labels
    for (let j = 0; j < labels.length; j++) {
        // Verifica se o índice atual é menor ou igual ao índice clicado (i)
        if (j <= i) {
            labels[j].classList.add('filled');
            labels[j].innerHTML = '<i class="fas fa-star"></i>'; // Ícone de estrela preenchida
        } else {
            labels[j].classList.remove('filled');
            labels[j].innerHTML = '<i class="far fa-star"></i>'; // Ícone de estrela vazia
        }
    }
}



            // Event listeners para as estrelas
    for (let i = 0; i < stars.length; i++) {
        stars[i].addEventListener('click', function () {
            atualizarEstrelas(i);
        });
    }




            // Event listener para o botão "Procurar"
            procurarButton.addEventListener('click', function () {
                let cleanedValue = cpfCnpjInput.value.replace(/\D/g, ""); // Remove caracteres não numéricos

                if (cleanedValue.length !== 11 && cleanedValue.length !== 14) {
                    alert("CPF deve conter 11 dígitos e CNPJ deve conter 14 dígitos.");
                    cpfCnpjInput.value = ""; // Limpa o campo se o número de dígitos for incorreto
                } else {
                    // O código aqui é executado se o número de dígitos for correto

                    // Faça a verificação no servidor (usando AJAX, por exemplo) e exiba a mensagem apropriada
                    const xmlhttp = new XMLHttpRequest();
                    xmlhttp.onreadystatechange = function () {
                        if (xmlhttp.readyState === 4) {
                            if (xmlhttp.status === 200) {
                                const response = xmlhttp.responseText;
                                if (response === "EXISTENTE") {
                                    alert("CPF/CNPJ existente e cadastrado.");
                                } else {
                                    alert("CPF/CNPJ não encontrado no banco de dados.");
                                    cpfCnpjInput.value = ""; // Limpa o campo se não encontrado
                                }
                            } else {
                                alert("Erro ao verificar CPF/CNPJ.");
                            }
                        }
                    };

                    xmlhttp.open("POST", "verificar_cpf_cnpj.php", true);
                    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                    xmlhttp.send("cpfCnpj=" + cleanedValue);
                }
            });

            function desmarcarEstrelas() {
    const starsContainer = document.getElementById('starsContainer');
    const stars = starsContainer.querySelectorAll('input[name="stars"]');
    stars.forEach((star, index) => {
        star.checked = false;
        labels[index].classList.remove('filled'); // Remova a classe 'filled' para desmarcar visualmente as estrelas
        labels[index].innerHTML = '<i class="far fa-star"></i>'; // Altere o ícone para estrela vazia
    });

    // Atualizar a contagem de estrelas
    quantidadeEstrelas.textContent = "0";
}

            

                registreButton.addEventListener('click', function (event) {
            event.preventDefault(); // Evita o envio do formulário

            let cleanedValue = cpfCnpjInput.value.replace(/\D/g, ""); // Remove caracteres não numéricos

            if (cleanedValue.length !== 11 && cleanedValue.length !== 14) {
                alert("CPF deve conter 11 dígitos e CNPJ deve conter 14 dígitos.");
                cpfCnpjInput.value = ""; // Limpa o campo se o número de dígitos for incorreto
            } else {
                // O código aqui é executado se o número de dígitos for correto

                // Coletar o texto do feedback do textarea
                const feedbackText = feedbackTextarea.value;
                
                // Obter a quantidade de estrelas selecionadas
                const starsValue = document.querySelector('input[name="stars"]:checked');
                
                // Verificar se uma estrela foi selecionada
                if (starsValue) {
                    // Enviar o feedback para o servidor (usando AJAX, por exemplo)
                    const xmlhttp = new XMLHttpRequest();
                    xmlhttp.onreadystatechange = function () {
                        if (xmlhttp.readyState === 4) {
                            if (xmlhttp.status === 200) {
                                const response = xmlhttp.responseText;
                                if (response === "SUCESSO") {
                                
                                    alert("Feedback registrado com sucesso!");
            // Limpar o textarea após o registro bem-sucedido
            feedbackTextarea.value = "";
            
            // Desmarcar todas as estrelas
            desmarcarEstrelas();    
            
        } else {
        
                alert("Feedback registrado com sucesso!");
                desmarcarEstrelas();  
                feedbackTextarea.value = ""; 
                            }
                        }
                    };
                }
                    
                    xmlhttp.open("POST", "registrar_feedback.php", true);
                    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                    xmlhttp.send("cpfCnpj=" + cleanedValue + "&feedbackText=" + encodeURIComponent(feedbackText) + "&stars=" + starsValue.value);
                } else {
                    alert("Selecione uma quantidade de estrelas antes de registrar o feedback.");
                }
            }
        });
    });
    </script>
</body>
</html>