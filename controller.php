<?php
    require_once('model.php');

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $nota1=$_POST['nota1'];
        $nota2=$_POST['nota2'];
        $nota3=$_POST['nota3'];

        $aluno     =$_POST['aluno'];
        $disciplina=$_POST['disciplina'];

        $media=CalculaMedia::calcula($nota1, $nota2, $nota3);

        include 'view.php';
    }
?>