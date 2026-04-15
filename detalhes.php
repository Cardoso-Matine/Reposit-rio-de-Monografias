<?php
// detalhes.php - Visualizar PDF da monografia

include 'conexao.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID inválido.");
}

$id = (int)$_GET['id'];

// Buscar monografia pelo ID
$sql = "SELECT * FROM monografias WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Monografia não encontrada.");
}

$row = $result->fetch_assoc();
$titulo = htmlspecialchars($row['titulo']);
$autor = htmlspecialchars($row['autor']);
$curso = htmlspecialchars($row['curso']);
$ano = $row['ano'];
$arquivo_pdf = $row['arquivo_pdf'];
$caminho_pdf = 'uploads/' . $arquivo_pdf;

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?> - Universidade Politécnica</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .info { margin-bottom: 20px; }
        iframe { width: 100%; height: 600px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1><?php echo $titulo; ?></h1>

    <div class="info">
        <p><strong>Autor:</strong> <?php echo $autor; ?></p>
        <p><strong>Curso:</strong> <?php echo $curso; ?></p>
        <p><strong>Ano:</strong> <?php echo $ano; ?></p>
        <p><a href="<?php echo $caminho_pdf; ?>" target="_blank">Abrir PDF em nova aba</a> | <a href="index.php">Voltar à lista</a></p>
    </div>

    <h2>Visualização do PDF</h2>
    <iframe src="<?php echo $caminho_pdf; ?>" type="application/pdf"></iframe>
</body>
</html>