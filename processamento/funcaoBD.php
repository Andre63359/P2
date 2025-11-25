<?php

function conectarBD(){
    $conexao = mysqli_connect("localhost","root","","blackfriday");
    return($conexao);
}

function InserirJogo($nome,$sempromo,$promo){
    $conexao = conectarBD();
    $consulta = "INSERT INTO jogo (nome,precoOriginal,precoPromocional)
                    VALUES ('$nome','$sempromo','$promo')";
    
    mysqli_query($conexao,$consulta);
}

function retornarJogos(){
    $conexao = conectarBD();
    $consulta = "SELECT * FROM jogo";
    $listajogo = mysqli_query($conexao,$consulta);
}

?>