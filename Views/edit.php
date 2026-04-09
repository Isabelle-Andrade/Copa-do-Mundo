<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de time</title>
</head>
<body>
    <h1>Novo Time</h1>
    <form method="POST" action="index.php?acao=salvar">
        <p>
            <label>Nome da Seleção:</label><br>
            <input type="text" name="nome" required>
        </p>
        <p>
            <label>Grupo da Copa:</label><br>
            <input type="email" name="email" required>
        </p>
        <p>
            <label>Número de títulos mundiais:</label><br>
            <input type="text" name="matricula" required>
        </p>
        <p>
            <label>Criado em:</label><br>
            <input type="text" name="matricula" required>
        </p>

        <button type="submit">Salvar Time</button>
        <a href="index.php">Voltar para a lista</a>
    </form>
</body>
</html>