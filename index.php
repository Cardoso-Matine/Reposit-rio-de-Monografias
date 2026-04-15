<?php
// index.php - Página inicial: lista todas as monografias

include 'conexao.php';

// Buscar todas as monografias
$sql = "SELECT * FROM monografias ORDER BY ano DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Repositório de Monografias - Universidade Politécnica</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; color: blue; }
        .search { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Repositório de Monografias - Universidade Politécnica</h1>

    <div class="search">
        <form action="buscar.php" method="GET">
            <input type="text" name="titulo" placeholder="Pesquisar por título..." required>
            <button type="submit">Buscar</button>
        </form>
    </div>

    <a href="upload.php">Upload de Nova Monografia</a>

    <h2>Lista de Monografias</h2>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Curso</th>
                <th>Ano</th>
                <th>Ações</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['titulo']); ?></td>
                    <td><?php echo htmlspecialchars($row['autor']); ?></td>
                    <td><?php echo htmlspecialchars($row['curso']); ?></td>
                    <td><?php echo $row['ano']; ?></td>
                    <td><a href="detalhes.php?id=<?php echo $row['id']; ?>">Visualizar PDF</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Nenhuma monografia encontrada.</p>
    <?php endif; ?>

    <?php $conn->close(); ?>
</body>
</html>