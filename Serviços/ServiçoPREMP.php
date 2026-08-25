<!DOCTYPE html>
  <html lang="pt-br">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Descubra os serviços !</title>

      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
    <!-- Icons -->
    <script src="https://kit.fontawesome.com/9f3d446de6.js" crossorigin="anonymous" defer></script>

      <link rel="stylesheet" href="Serviços.css">

  </head>
  <body>

     <?php
// Verifique se o parâmetro "id" está presente na URL
if (isset($_GET['id'])) {
    
    $id = $_GET['id'];

   
} else {
  
    echo"<script> 
    alert ('Após o cadastro realize o Login para verificarmos sua autenticidade e liberar todas as funções do site !!! ');
    alert ('Fazemos isso para sua segurança !!');
    </script>
    ";
}
?>
      
      <header>

          <h2 class="Titulo-Header">DOB</h2>

          <div class="Links-Header">

              <a href="/TELAS%20TCC/Home/TelaHomePREMP.html" class="Paginas-Header">Home</a>
              <a href="/TELAS%20TCC/Login/Login.php" class="Paginas-Header">Login</a>
              <a href="/TELAS%20TCC/TelaDarFeedback/TelaDarFeedBack.php" class="Paginas-Header" target="_blank">Dar uma opinião</a>
              <a href="/TELAS%20TCC/TelaVerFeedBack/TelaVerFeedBack copy.php" class="Paginas-Header" target="_blank">Avaliações</a>
              <a href="/TELAS%20TCC/PERFIL%20SE%20PRECISAR/PerfilDOPremp.php?id=<?php echo $id; ?>" class="Paginas-Header" onclick="verificarId()" >Perfil</a>
              <a href="http://localhost/TELAS%20TCC/AdicionarServicos/adicionar.php" class="Paginas-Header">Adicionar Serviços</a>
              <a href="/TELAS%20TCC/Sobre/SobrePREMP.html" class="Paginas-Header3" target="_blank">Sobre Nós</a>

              <a href="https://github.com" class="Icone-Header"><i class="fa-brands fa-github"></i></a>
              <a href="https://twitter.com" class="Icone-Header"><i class="fa-brands fa-twitter"></i></a>
              <a href="https://web.whatsapp.com" class="Icone-Header"><i class="fa-brands fa-whatsapp"></i></a>
              <a href="https://www.instagram.com" class="Icone-Header"><i class="fa-brands fa-instagram"></i></a>
          </div>
          

      </header>


      <main>

      <h2>Serviços Domésticos</h2>

      <div class="servicos">
          <div class="servico">
            <img class="imgproduto" src="limpeza.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Limpeza Residencial</h2>
              <p class="poverlay1">Serviços de limpeza em residências</p>
    
              <button class="prestador" id="prestador"> <a href="/TELAS%20TCC/Prestador/prestador.php?id=1" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="/TELAS%20TCC/Empresa/empresa.php?id=1" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="piscina.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Limpeza de Piscina</h2>
              <p class="poverlay1">Serviços de limpezas de piscinas</p>
    
              <button class="prestador" id="prestador"> <a href="/TELAS%20TCC/Prestador/prestador.php?id=2" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="/TELAS%20TCC/Empresa/empresa.php?id=2" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="lavanderia.jpg" alt="Produto 2">
            <div class="overlay">
              <h2 class="h2overlay">Lavanderia</h2>
              <p class="poverlay1">Serviços de limpeza e higienização de roupas</p>
    
              <button class="prestador" id="prestador"><a href="/TELAS%20TCC/Prestador/prestador.php?id=3" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="/TELAS%20TCC/Empresa/empresa.php?id=3" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="Jardinagem.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Jardinagem</h2>
              <p class="poverlay1">Serviços de cuidados com plantas</p>
    
              <button class="prestador" id="prestador"> <a href="/TELAS%20TCC/Prestador/prestador.php?id=4" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="/TELAS%20TCC/Empresa/empresa.php?id=5" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="pesada.jpg" alt="Produto 3">
            <div class="overlay">
              <h2 class="h2overlay">Limpeza Pesada</h2>
              <p class="poverlay1">Serviços de limpeza pós-obra</p>
              <button class="prestador" id="prestador"><a href="/TELAS%20TCC/Prestador/prestador.php?id=5" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="/TELAS%20TCC/Empresa/empresa.php?id=5" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
        </div>

  <!-- fim primeira fileira -->

    <h2>Reformas e Construção</h2>

  <div class="servicos">
  
      <div class="servico">
        <img class="imgproduto" src="construcao.jpg" alt="Produto 1">
        <div class="overlay">
          <h2 class="h2overlay">Construção</h2>
          <p class="poverlay1">Serviços relacionados a obras</p>
          <button class="prestador" id="prestador"> <a href="Prestadores.html"  target="_blank" class="link-prestador">Ver Prestadores</a> </button>
          <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
        </div>
      </div>
      <div class="servico">
        <img class="imgproduto" src="reforma.jpg" alt="Produto 1">
        <div class="overlay">
          <h2 class="h2overlay">Reforma Residencial</h2>
          <p class="poverlay1">Serviços de reparo de residências</p>
          <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
          <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
        </div>
      </div>
      <div class="servico">
        <img class="imgproduto" src="pintura.jpg" alt="Produto 1">
        <div class="overlay">
          <h2 class="h2overlay">Pintura</h2>
          <p class="poverlay1">Serviços de pinturas artísticas e acabamentos em residências</p>
          <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
          <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
        </div>
      </div>
      <div class="servico">
        <img class="imgproduto" src="encanamento.jpg" alt="Produto 2">
        <div class="overlay">
          <h2 class="h2overlay">Encanamento</h2>
          <p class="poverlay1">Serviços de reparo de canos</p>
          <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
          <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
        </div>
      </div>
      <div class="servico">
        <img class="imgproduto" src="eletricista.jpg" alt="Produto 3">
        <div class="overlay">
          <h2 class="h2overlay">Eletricidade</h2>
          <p class="poverlay1">Serviços de reparo em sistemas elétricos</p>
          <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador">Ver Prestadores</a></button>
          <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
        </div>
      </div>
    </div>

    <h2>Cuidados Pessoais</h2>

    <div class="servicos">
    
        <div class="servico">
          <img class="imgproduto" src="manicure.jpg" alt="Produto 1">
          <div class="overlay">
            <h2 class="h2overlay" >Manicure </h2>
            <p class="poverlay1">Serviços de cuidados com as unhas</p>

            <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
            <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
          </div>
        </div>
        <div class="servico">
          <img class="imgproduto" src="designer.jpg" alt="Produto 1">
          <div class="overlay">
            <h2 class="h2overlay">Sobrancelhas</h2>
            <p class="poverlay1">Serviços de embelezamento de sobrancelhas</p>

            <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
            <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
          </div>
        </div>
        <div class="servico">
          <img class="imgproduto" src="massagem.jpg" alt="Produto 1">
          <div class="overlay">
            <h2 class="h2overlay">Massagem Terapêutica</h2>
            <p class="poverlay1">Serviços de técnicas para relaxamento</p>

            <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
            <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
          </div>
        </div>
        <div class="servico">
          <img class="imgproduto" src="facial.jpg" alt="Produto 2">
          <div class="overlay">
            <h2 class="h2overlay" >Estética Facial</h2>
            <p class="poverlay1">Serviços de cuidados com o rosto</p>

            <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
            <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
          </div>
        </div>
        <div class="servico">
          <img class="imgproduto" src="corporal.jpg" alt="Produto 3">
          <div class="overlay">
            <h2 class="h2overlay">Estética Corporal</h2>
            <p class="poverlay1">Serviços de cuidados com o corpo</p>
            <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
            <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
          </div>
        </div>
      </div>
      <div class="servicos">
      
          <div class="servico">
            <img class="imgproduto" src="capilar.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay" >Tratamento Capilar</h2>
              <p class="poverlay1">Serviços de embelezar os cabelos</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="depilacao.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Depilação</h2>
              <p class="poverlay1">Serviços de retirar os pelos do corpo</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="spa.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Serviços de Spa</h2>
              <p class="poverlay1">Serviços de relaxamento corpóreo</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="make.jpg" alt="Produto 2">
            <div class="overlay">
              <h2 class="h2overlay" >Maquiagem</h2>
              <p class="poverlay1">Serviços de embelezamento com o uso de maquiagem</p>
    
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="podologia.jpg" alt="Produto 3">
            <div class="overlay">
              <h2 class="h2overlay">Pedicure</h2>
              <p class="poverlay1">Serviços de tratamento de condições dos pés</p>
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank"class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
        </div>
      

      <h2>Entrega e Transporte</h2>

      <div class="servicos">
      
          <div class="servico">
            <img class="imgproduto" src="alimentos.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay" >Entrega de Alimentos</h2>
              <p class="poverlay1">Serviços de entrega de alimentos em residências</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="mercadoria.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Transporte de Produto</h2>
              <p class="poverlay1">Serviços de entrega de produtos</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="mudanca.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Mudanças Residenciais</h2>
              <p class="poverlay1">Serviços de transporte de móveis</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="passageiro.jpg" alt="Produto 2">
            <div class="overlay">
              <h2 class="h2overlay" >Transporte de Pessoas</h2>
              <p class="poverlay1">Deslocamento de pessoas</p>
    
              <button class="prestador" id="prestador"><a href="selecionar.html"target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="animais.jpg" alt="Produto 3">
            <div class="overlay">
              <h2 class="h2overlay">Transporte de Animais</h2>
              <p class="poverlay1">Deslocamento de animais</p>
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
        </div>

        <h2>Educação e Tutoria</h2>

      <div class="servicos">
      
          <div class="servico">
            <img class="imgproduto" src="particular.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay" >Aulas Particulares</h2>
              <p class="poverlay1">Serviços de aulas e suporte residencial</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="tutoria.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Tutoria Acadêmica</h2>
              <p class="poverlay1">Serviços de acompanhar o aluno</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="profissional.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Treinamentos Profissionais</h2>
              <p class="poverlay1">Serviços de conteúdo profissional</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="cursos.jpg" alt="Produto 2">
            <div class="overlay">
              <h2 class="h2overlay" >Cursos</h2>
              <p class="poverlay1">Serviços de ensinamentos em determinadas áreas</p>
    
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="on.jpg" alt="Produto 3">
            <div class="overlay">
              <h2 class="h2overlay">Cursos Online</h2>
              <p class="poverlay1">Serviços de conteúdos online</p>
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador">Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
        </div>

        <h2>Serviços de Consultorias</h2>

      <div class="servicos">
      
          <div class="servico">
            <img class="imgproduto" src="financeira.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay" >Financeira</h2>
              <p class="poverlay1">Serviços de gerenciamento e orientação sobre finanças</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="marketing.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Marketing</h2>
              <p class="poverlay1">Serviços de gestão de marcas</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="empresa.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Empresarial</h2>
              <p class="poverlay1">Serviços de análise de mercado e planejamento</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="juri.jpg" alt="Produto 2">
            <div class="overlay">
              <h2 class="h2overlay" >Jurídica</h2>
              <p class="poverlay1">Serviços de orientação em processos jurídicos</p>
    
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="rh.jpg" alt="Produto 3">
            <div class="overlay">
              <h2 class="h2overlay">Recursos Humanos</h2>
              <p class="poverlay1">Serviços de ajuda de funcionários</p>
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
        </div>

        <h2>Saúde e Bem-Estar</h2>

      <div class="servicos">
      
          <div class="servico">
            <img class="imgproduto" src="terapia.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay" >Terapia</h2>
              <p class="poverlay1">Serviços de tratamento emocional</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="nutri.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Nutrição</h2>
              <p class="poverlay1">Serviços de melhoria da saúde com alimentação</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="coach.jpg" alt="Produto 1">
            <div class="overlay">
              <h2 class="h2overlay">Coaching Pessoal</h2>
              <p class="poverlay1">Serviços de ensinamentos pessoais</p>
    
              <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="yoga.jpg" alt="Produto 2">
            <div class="overlay">
              <h2 class="h2overlay" >Yoga</h2>
              <p class="poverlay1">Serviços de poses que trabalham o corpo e a mente</p>
    
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
          <div class="servico">
            <img class="imgproduto" src="atvdd.jpg" alt="Produto 3">
            <div class="overlay">
              <h2 class="h2overlay">Atividades Físicas</h2>
              <p class="poverlay1">Serviços de exercícios que trabalham o corpo</p>
              <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
              <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
            </div>
          </div>
        </div>

        <!-- <h2>Tecnologia</h2>

        <div class="servicos">
        
            <div class="servico">
              <img class="imgproduto" src="assist.jpg" alt="Produto 1">
              <div class="overlay">
                <h2 class="h2overlay">Assistencia Técnica</h2>
                <p class="poverlay1">Serviços de conserto de dispositivos</p>
      
                <button class="prestador" id="prestador"> <a href="Prestadores.html"  target="_blank">Ver Prestadores</a> </button>
                <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
              </div>
            </div>
            <div class="servico">
              <img class="imgproduto" src="dev.jpg" alt="Produto 1">
              <div class="overlay">
                <h2 class="h2overlay">Dev. de Sites</h2>
                <p class="poverlay1">Serviços de criação e ajustes de sites</p>
      
                <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
                <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
              </div>
            </div>
            <div class="servico">
              <img class="imgproduto" src="redes.jpg" alt="Produto 1">
              <div class="overlay">
                <h2 class="h2overlay">Configurar Redes</h2>
                <p class="poverlay1">Serviços de configuração de rede</p>
      
                <button class="prestador" id="prestador"> <a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a> </button>
                <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
              </div>
            </div>
            <div class="servico">
              <img class="imgproduto" src="tecnico.jpg" alt="Produto 2">
              <div class="overlay">
                <h2 class="h2overlay">Suporte Técnico</h2>
                <p class="poverlay1">Serviços de solucionar dúvidas específicas</p>
      
                <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
                <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
              </div>
            </div>
            <div class="servico">
              <img class="imgproduto" src="grafico.jpg" alt="Produto 3">
              <div class="overlay">
                <h2 class="h2overlay">Design Gráfico</h2>
                <p class="poverlay1">Criação de parte visual e semelhantes</p>

                <button class="prestador" id="prestador"><a href="Prestadores.html" target="_blank" class="link-prestador" >Ver Prestadores</a></button>
                <button class="empresa" id="empresa"> <a href="Empresas.html" target="_blank" class="link-empresa" >Ver Empresas</a> </button>
              </div>
            </div>
          </div>       -->



  </main>


  <footer>

    <h4 class="texto-footer">© Directed Opus Brasil, 2023 - Todos os direitos reservados</h4>

  </footer>

  <script>
  // Função para verificar se o parâmetro "id" está presente na URL
  function verificarId() {
    // Obtém a URL atual
    var url = window.location.href;

    // Verifica se a URL contém o parâmetro "id"
    if (url.indexOf('id=') === -1) {
      // "id" não encontrado na URL, exibe um alerta
      alert('Faça seu Login primeiro');
      // Impede o redirecionamento
      event.preventDefault();
    }
  }

</script>


  </body>
  </html>