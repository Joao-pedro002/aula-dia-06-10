<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1. Envio de Imagem</title>
</head>
<body>
    <h2>Envio de Imagem</h2>

    <form action="salva_imagem.php" method="post" enctype="multipart/form-data">
        <label for="figura">Selecione Imagem:</label>
        <input type="file" name="figura" id="figura" required><br>
        <input type="submit" value="Enviar">
    </form>
    
    <hr>
    
    <h3><a href="galeria.php">Ver Galeria</a></h3>
</body>
</html>