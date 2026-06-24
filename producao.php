<?php

include "conexao.php";

$sql = "
SELECT
    producao.ProducaoID,
    produtos.Nome AS Produto,
    funcionarios.Nome AS Funcionario,
    clientes.Empresa AS Cliente,
    producao.DataProducao,
    producao.DataEntrega
FROM producao
INNER JOIN produtos
ON producao.ProdutoID = produtos.ProdutoID
INNER JOIN funcionarios
ON producao.FuncionarioID = funcionarios.FuncionarioID
INNER JOIN clientes
ON producao.ClienteID = clientes.ClienteID
ORDER BY producao.DataProducao DESC
";

$resultado = mysqli_query($conexao, $sql);

?>

<?php

if ($item["DataEntrega"] == null) {
    echo "Em aberto";
} else {
    echo date("d/m/Y", strtotime($item["DataEntrega"]));
}

?>