<?php
// 1. Conexão com o banco de dados no XAMPP
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "meu primeiro banco de dados"; // <-- COLOQUE O NOME DO SEU BANCO AQUI

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// 2. Verifica se o formulário foi enviado
if (isset($_POST['submit'])) {
    $nome            = $_POST['nome'];
    $email           = $_POST['email'];
    $telefone        = $_POST['telefone'];
    $sexo            = $_POST['genero'];
    $data_nascimento = $_POST['data_nascimento'];
    $cidade          = $_POST['cidade'];
    $estado          = $_POST['estado'];
    $endereco        = $_POST['endereco'];

    // 3. Insere os 8 campos no banco (ajuste o nome da tabela e das colunas se necessário)
        $sql = "INSERT INTO `formulário de clientes` (`nome.completo`, `email`, `telefone`, `sexo`, `data.nascimento`, `cidade`, `estado`, `endereco`) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $nome, $email, $telefone, $sexo, $data_nascimento, $cidade, $estado, $endereco);

    if ($stmt->execute()) {
        echo "Cliente cadastrado com sucesso! <br><a href='javascript:history.back()'>Voltar ao formulário</a>";
    } else {
        echo "Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
