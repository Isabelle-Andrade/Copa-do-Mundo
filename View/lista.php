<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Lista de Seleções - Copa do Mundo </title><style>
    
    </style>
</head>
<body>
    <h1>Seleções Cadastrados</h1>
    <p> <a href="index.php?action=novo"> + Cadastrar Nova Seleção</a></p>
    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Grupo</th>
                <th>Titulos</th>
                <th>Criado em</th>
            </tr>
        </thead> 
        <tbody>
            <?php foreach ($times as $time): ?>
            <tr>
                <td><?= htmlspecialchars($time['nome']) ?></td>
                <td><?= htmlspecialchars($time['grupo']) ?></td>
                <td><?= htmlspecialchars($time['titulos']) ?></td>
                <td><?= htmlspecialchars($time['criado_em']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
    
</body>
</html>