<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FeedBacks</title>

    <link rel="stylesheet" href="TelaVerFeedBack copy.css">

    <!-- Fonts Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
    <!-- Icons -->
    <script src="https://kit.fontawesome.com/9f3d446de6.js" crossorigin="anonymous" defer></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<header>
    <h2 class="Titulo-Header">DOB</h2>
    <div class="Links-Header">
    <a href="http://localhost/TELAS%20TCC/Home/TelaHome.html"  class="Paginas-Header">Home</a>
            <a href="/TELAS TCC/Login/Login.php" class="Paginas-Header" >Login</a>
            <a href="/TELAS%20TCC/Serviços/Servicos.php" class="Paginas-Header">Serviços</a>
            <a href="hhttp://localhost/TELAS%20TCC/TelaDarFeedback/TelaDarFeedBack.php" class="Paginas-Header">Dar Feedback</a>
            <a href="/TELAS%20TCC/Sobre/Sobre.html" class="Paginas-Header3" >Sobre Nós</a>

        <a href="" class="Icone-Header"><i class="fa-brands fa-github"></i></a>
        <a href="" class="Icone-Header"><i class="fa-brands fa-twitter"></i></a>
        <a href="" class="Icone-Header"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="" class="Icone-Header"><i class="fa-brands fa-instagram"></i></a>
    </div>
</header>

<main>
    <div class="div-25">
        <h2 class="titulo-centralizado">Avaliações !!</h2>
        <form method="post" id="cpfForm">
            <div class="input-container">
                <label for="cpf-cnpj">CPF ou CNPJ:</label>
                <input type="text" id="cpf-cnpj" name="cpf-cnpj" onblur="validarCpfCnpj()">
            </div>
            <input type="button" class="procurar-button" name="procurar" id="procurar" value="Procurar" onclick="verificarCpfCnpj()">
        </form>
        <div class="avaliacao-container">
            <label for="avaliacao" class="avaliacao-titulo">Avaliação:</label>
            <div class="rating">
                <input type="radio" name="stars" id="star5"><label for="star5"><i class="far fa-star"></i></label>
                <input type="radio" name="stars" id="star4"><label for="star4"><i class="far fa-star"></i></label>
                <input type="radio" name="stars" id="star3"><label for="star3"><i class="far fa-star"></i></label>
                <input type="radio" name="stars" id="star2"><label for="star2"><i class="far fa-star"></i></label>
                <input type="radio" name="stars" id="star1"><label for="star1"><i class="far fa-star"></i></label>
            </div>
        </div>
        <div class="estrelas">
            <label class="Estrela-Avaliacao">Estrelas:</label>
            <label id="quantidade-estrelas">0</label>
        </div>
    </div>

    <div class="div-75">
        <div class="textarea-container">
            <textarea class="feedback-textarea" readonly placeholder="Feedback 1"></textarea>
        </div>
        <div class="textarea-container">
            <textarea class="feedback-textarea" readonly placeholder="Feedback 2"></textarea>
        </div>
        <div class="textarea-container">
            <textarea class="feedback-textarea" readonly placeholder="Feedback 3"></textarea>
        </div>
        <div class="textarea-container">
            <textarea class="feedback-textarea" readonly placeholder="Feedback 4"></textarea>
        </div>
        <div class="textarea-container">
            <textarea class="feedback-textarea" readonly placeholder="Feedback 5"></textarea>
        </div>
    </div>
</main>

<footer>
    <h4 class="texto-footer">© Directed Opus Brasil, 2023 - Todos os direitos reservados</h4>
</footer>

<script>
    // Função para validar o campo de entrada
    function validarCpfCnpj() {
        var input = document.getElementById("cpf-cnpj");
        var valor = input.value.replace(/\D/g, ''); // Remove tudo que não for número
        var tamanho = valor.length;

        // Verifica se o valor tem 11 ou 14 dígitos (CPF ou CNPJ, respectivamente)
        if (tamanho === 11 || tamanho === 14) {
            input.value = valor; // Atualiza o valor no campo
        } else {
            input.value = ''; // Campo não contém 11 ou 14 dígitos, limpa o campo
            alert("O CPF ou CNPJ deve ter 11 ou 14 dígitos.");
        }
    }

    function verificarCpfCnpj() {
        var input = document.getElementById("cpf-cnpj");
        var valor = input.value.replace(/\D/g, ''); // Remove tudo que não for número
        var tamanho = valor.length;

        // Verifica se o valor tem 11 ou 14 dígitos (CPF ou CNPJ, respectivamente)
        if (tamanho === 11 || tamanho === 14) {
            input.value = valor; // Atualiza o valor no campo

            // Envia a solicitação AJAX para consultar CPF/CNPJ
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "consulta.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        alert(response.success); // Mostra mensagem de sucesso
                        carregarFeedbacks(); // Carrega feedbacks e média de estrelas
                    } else if (response.error) {
                        alert(response.error); // Mostra mensagem de erro
                    }
                }
            };
            xhr.send("cpfCnpj=" + valor);
        } else {
            input.value = ''; // Campo não contém 11 ou 14 dígitos, limpa o campo
            alert("O CPF ou CNPJ deve ter 11 ou 14 dígitos.");
        }
    }

    function preencherEstrelas(mediaEstrelas) {
    var estrelas = document.querySelectorAll(".rating input");
    for (var i = 0; i < estrelas.length; i++) {
        if (i < Math.round(mediaEstrelas)) {
            estrelas[i].checked = true;
            estrelas[i].nextElementSibling.innerHTML = '<i class="fas fa-star"></i>';
        } else {
            estrelas[i].checked = false;
            estrelas[i].nextElementSibling.innerHTML = '<i class="far fa-star"></i>';
        }
    }
}




    function carregarFeedbacks() {
        var input = document.getElementById("cpf-cnpj");
        var valor = input.value.replace(/\D/g, ''); // Remove tudo que não for número

        // Envia a solicitação AJAX para carregar feedbacks e média de estrelas
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "carregar_feedbacks.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            console.log("ReadyState: " + xhr.readyState); // Adicione esta linha para depurar
        console.log("Status: " + xhr.status); // Adicione esta linha para depurar
        console.log("Textarea " + i + " existe: " + (textarea !== undefined)); // Adicione esta linha para depurar
        console.log("Elementos com a classe 'feedback-textarea':", document.getElementsByClassName("feedback-textarea"));
            if (xhr.readyState === 4 && xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                if (response.success) {
                    var feedbacks = response.feedback;
                    var mediaEstrelas = response.mediaEstrelas;

                    // Atualiza os textareas com feedbacks
                    for (var i = 0; i < feedbacks.length; i++) {
                        var textarea = document.getElementsByClassName("feedback-textarea")[i];
                        textarea.value = feedbacks[i];
                    }

                    // Atualiza a quantidade de estrelas
                    document.getElementById("quantidade-estrelas").textContent = mediaEstrelas.toFixed(0);

                    preencherEstrelas(mediaEstrelas);
                }
            }
        };
        xhr.send("cpfCnpj=" + valor);
    }
    
    // Usando jQuery para preencher as estrelas
    $(document).ready(function() {
        carregarFeedbacks(); // Carrega feedbacks e média de estrelas
    });
</script>

</body>
</html>
