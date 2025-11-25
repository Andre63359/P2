<?php
require "../processamento/funcaoBD.php";
session_start();

if(isset($_POST['inputNome']) && isset($_POST['inputSemPromo']) && isset($_POST['inputPromo'])){


$nome = $_POST['inputNome'];
$sempromo = $_POST['inputSemPromo'];
$promo = $_POST['inputPromo'];

InserirJogo($nome,$sempromo,$promo);
header("Location:../view/index.php");
die();
}
?>