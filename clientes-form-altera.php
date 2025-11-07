<?php

    require_once("config.inc.php");

    $id = $_GET['id'];

    $sql = "SELECT * FROM produtos WHERE id = $id";
    $resultado = mysqli_query($conexao, $sql);

    if($dados = mysqli_fetch_array($resultado)){
        $id = $dados['id'];
        $produtos = $dados['produtos'];
        $quant = $dados['quant'];
        $val = $dados['val'];
    }

?>

<h1>Alteração de Cliente</h1>
<form action="?pg=produtos-altera" method="post">
    <input type="hidden" name="id" value="<?=$id?>">
    <label>Produtos</label>
    <input type="text" name="produtos" value="<?=$produtos?>"><br>
    <label>Quantidade</label>
    <input type="text" name="quant" value="<?=$quant?>"><br>
    <label>Validade</label>
    <input type="text" name="val" value="<?=$val?>"><br>

    <input type="submit" value="Alterar">
</form>