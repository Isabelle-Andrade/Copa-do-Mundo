<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Editar</title>
    
</head>
<body>
    <h2>Editar Time</h2>

    <form method="POST" action="index.php?action=atualizar"> 
        <input type="hidden" name="id" value="<?= $time['id']?>">
        <p>
            Nome: <input type="text" name="nome" value="<?= safe($time['nome'])?>" required>
        </p>  
        <p> 
            Grupo: <input type="text" name="grupo" value="<?= safe($time['grupo'])?>" required>
        </p>  
        <p>  
            Titulos: <input type="text" name="titulos" value="<?= safe($time['titulos'])?>" required>
        </p>
        <p>  
            Criado em: <input type="datetime-local" name="criado_em" value="<?= safe($time['criado_em'])?>" required>
        </p>
        <button type="submit"> Salvar Alterações </button>
    </form>
</body>
</html>