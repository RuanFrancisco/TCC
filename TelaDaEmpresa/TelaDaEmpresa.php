<?php
require("conexao.php");

// Verifica se o parâmetro 'id' está presente na URL
if (isset($_GET['id'])) {
    // Pega o valor do parâmetro 'id' e atribui à variável $id
    $id = $_GET['id'];

    // Agora você pode usar o valor de $id conforme necessário no restante do seu código
    // Por exemplo, pode ser usado em uma consulta SQL
    echo "O ID da URL é: " . $id;
} else {
    // Trate o caso em que 'id' não está presente na URL
    echo "ID não fornecido na URL.";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mais Informações</title>

<link rel="stylesheet" href="TelaDaEmpresa1.css">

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

            <a href="/TELAS%20TCC/Home/TelaHome.html" class="Paginas-Header">Home</a>
            <a href="/TELAS%20TCC/Login/Login.php" class="Paginas-Header">Login</a>
            <a href="/TELAS%20TCC/TelaDarFeedback/TelaDarFeedBack.php" class="Paginas-Header" target="_blank">Dar uma opinião</a>
            <a href="/TELAS%20TCC/TelaVerFeedBack/TelaVerFeedBack copy.php" class="Paginas-Header" target="_blank">Avaliações</a>
            <a href="/TELAS%20TCC/Perfil temporario/Perfil eu/PerfilCliente.php?id=<?php echo $id; ?>" class="Paginas-Header" onclick="verificarId()" >Perfil</a>
            <a href="/TELAS%20TCC/Sobre/Sobre.html" class="Paginas-Header3" target="_blank">Sobre Nós</a>

            <a href="" class="Icone-Header"><i class="fa-brands fa-github"></i></a>
            <a href="" class="Icone-Header"><i class="fa-brands fa-twitter"></i></a>
            <a href="" class="Icone-Header"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="" class="Icone-Header"><i class="fa-brands fa-instagram"></i></a>
        </div>
        

    </header>

   
    <main>
        <div class="box" >
            <img src="limpidus.jpeg" alt="Imagem" class="box-image">
                <div class="labels">
                    <div class="info">
                        <strong>Nome:</strong> <span>Limpidus</span>
                    </div>
                    <div class="info">
                        <strong>Email:</strong> <span>Limpidus@gmail.com</span>
                    </div>
                    <div class="info">
                        <strong>Telefone:</strong> <span>15 987877443</span>
                    </div>
                </div>

                <div class="rating">
                    <input type="radio" name="stars" id="star5"><label for="star5"><i class="far fa-star"></i></label>
                          <input type="radio" name="stars" id="star4"><label for="star4"><i class="far fa-star"></i></label>
                          <input type="radio" name="stars" id="star3"><label for="star3"><i class="far fa-star"></i></label>
                          <input type="radio" name="stars" id="star2"><label for="star2"><i class="far fa-star"></i></label>
                          <input type="radio" name="stars" id="star1"><label for="star1"><i class="far fa-star"></i></label>
                </div>
        
        </div> <!-- primeiradiv -->

        <div class="box" >
            <h2 class="titulo-detalhes">Detalhes</h2>
                <div class="labels2">
                    <label class="nomes">Limpeza sem cândida</label>
                    <label class="nomes">Limpeza com cândida</label>
                    <label class="nomes">Limpeza com Vap</label>
                    <label class="label4">Descrição:</label>
                    <label class="label5">ENTRE EM CONTATO:</label>
                </div>
        </div><!-- segundadiv -->
        <div class="box">
            <h2 class="titulo-duracao">Duração</h2>
                <div class="labels3">
                    <label class="tempos">01:30h</label>
                    <label class="tempos">01:30h</label>
                    <label class="tempos">00:40h</label>
                    <label class="texto-util">Limparemos a sua residência ou qualquer outro local como 
                        ninguém jamais a limpou, temos mais 25 anos de experiência nesse mercado mantendo sempre o profissionalismo e perfeição!!</label>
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
                <label class="precos">R$ 150,00</label>
                <label class="precos">R$ 170,00</label>
                <label class="precos">R$ 130,00</label>
            </div>

        </div><!-- quartadiv -->
    </main>





    <footer>
        <!-- Código do rodapé -->
        <h4 class="texto-footer">© Directed Opus Brasil, 2023 - Todos os direitos reservados</h4>
    </footer>




    <script>
        const stars = document.querySelectorAll('input[name="stars"]');
        const labels = document.querySelectorAll('.rating label');
        const quantidadeEstrelas = document.getElementById('quantidade-estrelas');

        for (let i = 0; i < stars.length; i++) {
            stars[i].addEventListener('click', () => {
                for (let j = 0; j <= i; j++) {
                    labels[j].classList.add('filled');
                }
                for (let k = i + 1; k < labels.length; k++) {
                    labels[k].classList.remove('filled');
                }
                quantidadeEstrelas.textContent = (i + 1).toString();
            });
        }
    </script>
</body>
</html>