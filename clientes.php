<?php

include "conexao.php";

$sql = "
SELECT
    ClienteID,
    Nome,
    Empresa,
    Email,
    Telefone,
    Cidade,
    Estado
FROM clientes
ORDER BY Empresa ASC
";

$resultado = mysqli_query($conexao, $sql);

?>