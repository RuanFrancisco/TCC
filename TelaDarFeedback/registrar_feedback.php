    <?php
    // Verifica se o método de requisição é POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Recupera os dados do formulário
        $cpfCnpj = $_POST["cpfCnpj"];
        $feedbackText = $_POST["feedbackText"];
        $stars = $_POST["stars"];
        
        // Outros campos, como a classificação de estrelas, podem ser adicionados aqui
        echo "Valor de estrelas: " . $stars;
        // Valide os dados, se necessário

        // Conecte-se ao banco de dados (substitua com suas configurações)
        $host = "127.0.0.1";
        $user = "root";
        $password = "";
        $dbname = "TCC";
        
        // Conexão com o banco de dados
        $con = new mysqli($host, $user, $password, $dbname) or die ('Não foi possível fazer conexão com o banco' . mysqli_connect_error());

        // Prepare a consulta SQL para inserir o feedback na tabela FEEDBACK
        $sql = "INSERT INTO FEEDBACK (cpf_cnpj, feedback_text, estrelas) VALUES (?, ?, ?)";

        // Prepara a declaração SQL
        $stmt = $con->prepare($sql);

        // Vincula os parâmetros
        $stmt->bind_param("ssi", $cpfCnpj, $feedbackText, $stars);

        // Executa a consulta
        if ($stmt->execute()) {
            // Feedback registrado com sucesso
            echo "SUCESSO";
        } else {
            // Erro ao registrar o feedback
            echo "ERRO: " . $stmt->error;
        }

        // Fecha a declaração e a conexão com o banco de dados
        $stmt->close();
        $con->close();
    } else {
        // Requisição não é do tipo POST, retorne um erro
        echo "Método de requisição inválido.";
    }
    ?>
