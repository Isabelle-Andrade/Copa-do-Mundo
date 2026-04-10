<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro de Time</title>
    
</head>
<body>
    <h1>Nova Time</h1>
    <form method="POST" action="index.php?acao=salvar">
        <p>
            <label>Nome:</label><br>
            <input type="text" name="nome" required>
        </p>
        <p>
            <label>Grupo:</label><br>
            <input type="text" name="grupo" required>
        </p>
        <p>
            <label>Titulos:</label><br>
            <input type="text" name="titulos" required>
        </p>
        <p>
            <label>Criado em:</label><br>
            <input type="datetime-local" name="criado_em" required>
        </p>


        <button type="submit">Salvar Time</button>
        <a href="index.php">Voltar para a lista</a>
    </form>
</body>
</html>