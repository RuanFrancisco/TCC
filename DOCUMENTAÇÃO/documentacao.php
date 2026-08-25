<?php
require("conexao.php");
$pasta="upload/";



if(isset($_POST['cnpj'])){
$cnpj = $_POST['cnpj'];
}

if (isset($_FILES['curriculo'])) {
    $curriculo = $_FILES['curriculo'];
    $NomeDoCurriculo = $curriculo['name'];
    $novoNomeDoCurriculo = uniqid();
    $extensaoCurriculo = strtolower(pathinfo($NomeDoCurriculo, PATHINFO_EXTENSION));
    $pathDoCurriculo = $pasta . $novoNomeDoCurriculo . "." . $extensaoCurriculo;
    $moverCurriculo = move_uploaded_file($curriculo["tmp_name"], $pathDoCurriculo);
}

if (isset($_FILES['carta'])) {
    $carta = $_FILES['carta'];
    $NomeDaCarta = $carta['name'];
    $novoNomeDaCarta = uniqid();
    $extensaoCarta = strtolower(pathinfo($NomeDaCarta, PATHINFO_EXTENSION));
    $pathDaCarta = $pasta . $novoNomeDaCarta . "." . $extensaoCarta;
    $moverCarta = move_uploaded_file($carta["tmp_name"], $pathDaCarta);
}

if (isset($_FILES['identificacao'])) {
    $identificacao = $_FILES['identificacao'];
    $NomeDaIdentificacao = $identificacao['name'];
    $novoNomeDaIdentificacao = uniqid();
    $extensaoIdentificacao = strtolower(pathinfo($NomeDaIdentificacao, PATHINFO_EXTENSION));
    $pathDaIdentificacao = $pasta . $novoNomeDaIdentificacao . "." . $extensaoIdentificacao;
    $moverIdentificacao = move_uploaded_file($identificacao["tmp_name"], $pathDaIdentificacao);
}

if (isset($_FILES['cpf'])) {
    $cpf = $_FILES['cpf'];
    $NomeDoCPF = $cpf['name'];
    $novoNomeDoCPF = uniqid();
    $extensaoCPF = strtolower(pathinfo($NomeDoCPF, PATHINFO_EXTENSION));
    $pathDoCPF = $pasta . $novoNomeDoCPF . "." . $extensaoCPF;
    $moverCPF = move_uploaded_file($cpf["tmp_name"], $pathDoCPF);   
}

if (isset($_FILES['registro'])) {
    $registro = $_FILES['registro'];
    $NomeDoRegistro = $registro['name'];
    $novoNomeDoRegistro = uniqid();
    $extensaoRegistro = strtolower(pathinfo($NomeDoRegistro, PATHINFO_EXTENSION));
    $pathDoRegistro = $pasta . $novoNomeDoRegistro . "." . $extensaoRegistro;
    $moverRegistro = move_uploaded_file($registro["tmp_name"], $pathDoRegistro);
}

if (isset($_FILES['certificados'])) {
    $certificados = $_FILES['certificados'];
    $NomeDosCertificados = $certificados['name'];
    $novoNomeDosCertificados = uniqid();
    $extensaoCertificados = strtolower(pathinfo($NomeDosCertificados, PATHINFO_EXTENSION));
    $pathDosCertificados = $pasta . $novoNomeDosCertificados . "." . $extensaoCertificados;
    $moverCertificados = move_uploaded_file($certificados["tmp_name"], $pathDosCertificados);
}

if (isset($_FILES['contrato'])) {
    $contrato = $_FILES['contrato'];
    $NomeDoContrato = $contrato['name'];
    $novoNomeDoContrato = uniqid();
    $extensaoContrato = strtolower(pathinfo($NomeDoContrato, PATHINFO_EXTENSION));
    $pathDoContrato = $pasta . $novoNomeDoContrato . "." . $extensaoContrato;
    $moverContrato = move_uploaded_file($contrato["tmp_name"], $pathDoContrato);
}

if (isset($_FILES['antecedentes'])) {
    $antecedentes = $_FILES['antecedentes'];
    $NomeDosAntecedentes = $antecedentes['name'];
    $novoNomeDosAntecedentes = uniqid();
    $extensaoAntecedentes = strtolower(pathinfo($NomeDosAntecedentes, PATHINFO_EXTENSION));
    $pathDosAntecedentes = $pasta . $novoNomeDosAntecedentes . "." . $extensaoAntecedentes;
    $moverAntecedentes = move_uploaded_file($antecedentes["tmp_name"], $pathDosAntecedentes);
}


if (isset($cnpj) && isset($novoNomeDoCurriculo) && isset($pathDoCurriculo) && isset($novoNomeDaCarta) && isset($pathDaCarta) && isset($novoNomeDaIdentificacao) && isset($pathDaIdentificacao) && isset($novoNomeDoCPF) && isset($pathDoCPF) && isset($novoNomeDoRegistro) && isset($pathDoRegistro) && isset($novoNomeDosCertificados) && isset($pathDosCertificados) && isset($novoNomeDoContrato) && isset($pathDoContrato) && isset($novoNomeDosAntecedentes) && isset($pathDosAntecedentes)) {
   
    $sql = "INSERT INTO DOCUMENTOS (cnpj, curriculo, path_curriculo, carta_apresentacao, path_apresentacao, identificacao, path_identificacao, cpf, path_cpf, registro, path_registro, certificados, path_certificados, contrato, path_contrato, antecedentes, path_antecedentes) 
    VALUES ('$cnpj', '$novoNomeDoCurriculo', '$pathDoCurriculo', '$novoNomeDaCarta', '$pathDaCarta', '$novoNomeDaIdentificacao', '$pathDaIdentificacao', '$novoNomeDoCPF', '$pathDoCPF', '$novoNomeDoRegistro', '$pathDoRegistro', '$novoNomeDosCertificados', '$pathDosCertificados', '$novoNomeDoContrato', '$pathDoContrato', '$novoNomeDosAntecedentes', '$pathDosAntecedentes')";

if ($conn->query($sql) === TRUE) {
    echo '<script>alert("Documentos enviados com sucesso!");</script>';
} else {
    echo '<script>alert("Erro ao enviar documentos: ' . $con->error . '");</script>';
}

}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/9f3d446de6.js" crossorigin="anonymous" defer></script>
    <link rel="stylesheet" href="documentacao.css">

    <title>Insira seus Documentos !!!</title>
</head>
<body>
    <div class="container">
        <div class="div1">
            <h1 class="titulo-div1">Confirme seu CNPJ !!!</h1>
            <div class="input-container">

            <form method="post" enctype="multipart/form-data" action="">

        <label for="cnpj" class="cnpj-label"  >Confirme seu CNPJ:</label>
        <input type="text" id="cnpj" name="cnpj"  class="cnpj-input" placeholder="Seu CNPJ" onblur="validateCNPJ(this)">
        </div>
            <input type="button" name="consultar" value="Consultar" class="consultar-btn" onclick="consultarCNPJ()">
        </div>

        <div class="div2">
              
            <label for="curriculo" class="labeldv2">Currículo ou Portfólio:</label>
            <input type="file" id="curriculo" name="curriculo"><br>

            <label for="carta" class="labeldv2">Carta de Apresentação:</label>
            <input type="file" id="carta" name="carta"><br>

            <label for="identificacao" class="labeldv2">Documentação de Identificação:</label>
            <input type="file" id="identificacao" name="identificacao"><br>

            <label for="cpf" class="labeldv2">Número de Segurança Social ou CPF:</label>
            <input type="file" id="cpf" name="cpf"><br>

            <label for="registro" class="labeldv2">Registro de Empresa Individual ou MEI:</label>
            <input type="file" id="registro" name="registro"><br>

            <label for="certificados" class="labeldv2">Certificados de Qualificação Profissional:</label>
            <input type="file" id="certificados" name="certificados"><br>

            <label for="contrato" class="labeldv2">Contrato de Prestação de Serviços:</label>
            <input type="file" id="contrato" name="contrato"><br>

            <label for="antecedentes" class="labeldv2">Declaração de Antecedentes Criminais:</label>
            <input type="file" id="antecedentes" name="antecedentes"><br>

            <br>
            <br>
             <!-- Botões Enviar e Apagar -->
             <input type="submit" name="enviar" value="Enviar" class="enviar-btn">
            
             </form>

            <input type="button" id="apagar" class="botao-apagar" value="Apagar Tudo" onclick="apagarDocumentos()"></button>

        </div>
    </div>

<script>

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

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function consultarCNPJ() {
  var cnpj = $("#cnpj").val();
  
  $.ajax({
    type: "POST",
    url: "consulta.php", // O arquivo PHP que fará a consulta
    data: { cnpj: cnpj },
    success: function(response) {
      if (response === "encontrado") {
        alert("CNPJ foi encontrado no Banco de Dados.");
        // Se o CNPJ foi encontrado, você pode prosseguir para o envio dos documentos aqui
        enviarDocumentos();
      } else {
        alert("CNPJ não foi encontrado no Banco de Dados.");
      }
    }
  });
}


function apagarDocumentos() {
    // Limpe os campos de arquivo após o envio bem-sucedido
    document.getElementById('curriculo').value = "";
    document.getElementById('carta').value = "";
    document.getElementById('identificacao').value = "";
    document.getElementById('cpf').value = "";
    document.getElementById('registro').value = "";
    document.getElementById('certificados').value = "";
    document.getElementById('contrato').value = "";
    document.getElementById('antecedentes').value = "";
}

</script>

</body>
</html>