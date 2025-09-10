<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividades</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST" action="controller.php">
        <h1>Calcular Média</h1>

        <label for="aluno">Nome do Aluno:</label>
        <input type="text" name="aluno"></br> 

        <label for="disciplina">Nome da Disciplina:</label>
        <input type="text" name="disciplina"></br>

        <label for="nota1">Digite a nota da primeira avaliação:</label>
        <input type="text" name="nota1"></br> 
         
        <label for="nota2">Digite a nota da segunda avaliação:</label>
        <input type="text" name="nota2"></br>

        <label for="nota3">Digite a nota da terceira avaliação:</label>
        <input type="text" name="nota3"></br></br>

        <input type="submit" value="calcular" class="btn">


    </form>
</body>
</html>

<?php
    if(isset($media)){
        echo "Nome do Aluno: ". $aluno ;
        echo "</br>Nome da Disciplina: ". $disciplina ;

        echo "</br>Média do aluno: ". number_format($media, 2, ',', ' ');

    }
?>