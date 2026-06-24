<?php

include "conexao.php";

$sql = "
SELECT
    funcionarios.Nome AS Funcionario,
    funcionarios.Email,
    funcionarios.Ramal,
    funcionarios.Salario,
    cargos.Nome AS Cargo,
    setor.Nome AS Setor
FROM funcionarios
INNER JOIN cargos
ON funcionarios.CargoID = cargos.CargoID
INNER JOIN setor
ON funcionarios.SetorID = setor.SetorID
ORDER BY funcionarios.Nome ASC
";

$resultado = mysqli_query($conexao, $sql);

?>