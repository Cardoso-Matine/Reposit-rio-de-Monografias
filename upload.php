<?php
// upload.php - Formulário de upload de monografias

include 'conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Receber dados do formulário
    $titulo = escape_string($_POST['titulo']);
    $autor = escape_string($_POST['autor']);
    $curso = escape_string($_POST['curso']);
    $ano = (int)$_POST['ano'];

    // Verificar se arquivo foi enviado
    if (isset($_FILES['arquivo_pdf']) && $_FILES['arquivo_pdf']['error'] == 0) {
        $arquivo = $_FILES['arquivo_pdf'];

        // Verificar se é PDF
        $tipo = $arquivo['type'];
        if ($tipo != 'application/pdf') {
            $mensagem = 'Erro: Apenas arquivos PDF são permitidos.';
        } else {
            // Gerar nome único para o arquivo
            $nome_arquivo = uniqid() . '.pdf';
            $caminho = 'uploads/' . $nome_arquivo;

            // Mover arquivo para pasta uploads
            if (move_uploaded_file($arquivo['tmp_name'], $caminho)) {
                // Inserir no banco de dados
                $sql = "INSERT INTO monografias (titulo, autor, curso, ano, arquivo_pdf) VALUES ('$titulo', '$autor', '$curso', $ano, '$nome_arquivo')";

                if ($conn->query($sql) === TRUE) {
                    $mensagem = 'Monografia enviada com sucesso!';
                } else {
                    $mensagem = 'Erro ao salvar no banco: ' . $conn->error;
                    // Remover arquivo se erro no banco
                    unlink($caminho);
                }
            } else {
                $mensagem = 'Erro ao fazer upload do arquivo.';
            }
        }
    } else {
        $mensagem = 'Erro: Nenhum arquivo enviado.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Upload de Monografia - Universidade Politécnica</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 20px; padding: 10px; background: blue; color: white; border: none; cursor: pointer; }
        .mensagem { margin-top: 20px; padding: 10px; border: 1px solid #ddd; }
        .sucesso { background: lightgreen; }
        .erro { background: lightcoral; }
    </style>
</head>
<body>
    <h1>Upload de Monografia - Universidade Politécnica</h1>

    <a href="index.php">Voltar à lista</a>

    <?php if ($mensagem): ?>
        <div class="mensagem <?php echo strpos($mensagem, 'Erro') === 0 ? 'erro' : 'sucesso'; ?>">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>

    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" required>

        <label for="autor">Autor:</label>
        <input type="text" id="autor" name="autor" required>

        <label for="curso">Curso:</label>
        <input type="text" id="curso" name="curso" required>

        <label for="ano">Ano:</label>
        <input type="number" id="ano" name="ano" min="1900" max="2100" required>

        <label for="arquivo_pdf">Arquivo PDF:</label>
        <input type="file" id="arquivo_pdf" name="arquivo_pdf" accept=".pdf" required>

        <button type="submit">Enviar Monografia</button>
    </form>

    <?php $conn->close(); ?>
</body>
</html>