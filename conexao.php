<?php
// conexao.php - Conexão com o banco de dados MySQL

$host = 'localhost';
$user = 'root';
$password = ''; // Senha padrão do XAMPP
$dbname = 'repositorio';

// Conectar ao MySQL
$conn = new mysqli($host, $user, $password);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Criar banco de dados se não existir
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql_create_db) === TRUE) {
    echo "Banco de dados criado com sucesso.<br>";
} else {
    echo "Erro ao criar banco de dados: " . $conn->error . "<br>";
}

// Selecionar o banco de dados
$conn->select_db($dbname);

// Criar tabela monografias se não existir
$sql_create_table = "CREATE TABLE IF NOT EXISTS monografias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    curso VARCHAR(100) NOT NULL,
    ano INT NOT NULL,
    arquivo_pdf VARCHAR(255) NOT NULL
)";

if ($conn->query($sql_create_table) === TRUE) {
    echo "Tabela criada com sucesso.<br>";
} else {
    echo "Erro ao criar tabela: " . $conn->error . "<br>";
}

// Fechar conexão temporária
$conn->close();

// Agora conectar novamente ao banco específico
$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erro na conexão com o banco: " . $conn->connect_error);
}

// Função para escapar strings (segurança)
function escape_string($string) {
    global $conn;
    return $conn->real_escape_string($string);
}
?>