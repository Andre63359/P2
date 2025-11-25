<?php
require_once "../processamento/funcaoBD.php";

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="../processamento/processamento.php">
        <label>Nome:
            <input type="text" name="inputNome"> 
        </label>
        <label>Preco sem Promoção:
            <input type="text" name="inputSemPromo">
        </label>
        <label>Preco Promocional:
            <input type="text" name="inputPromo">
        </label>
        <label>
            <button>cadastrar</button>
        </label>
    </form>

    <?php
    $listajogos = retornarJogos();
    while($jogo = mysqli_fetch_assoc($listajogos)){
        echo "<h2>" . $jogo['nome'] . "</h2>";
        echo "<p>" . $jogo['preco_sem_promo'] . "</p>";
        echo "<p>" . $jogo['preco_promo'] . "</p>";
    }
    ?>
</body>
</html>