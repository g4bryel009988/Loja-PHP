<?php

include "conexao.php";

$id = 0;

if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
}

$sql = "
SELECT
    produtos.ProdutoID,
    produtos.Nome AS Produto,
    produtos.Preco,
    produtos.Referencia,
    produtos.Descricao,
    produtos.Peso,
    categorias.Nome AS Categoria
FROM produtos
INNER JOIN categorias
ON produtos.CategoriaID = categorias.CategoriaID
WHERE produtos.ProdutoID = $id
";

$resultado = mysqli_query($conexao, $sql);

$produto = mysqli_fetch_assoc($resultado);

?>