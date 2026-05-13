<?php
// 1. Definir as 4 notas (podem vir de um formulário $_POST, por exemplo)
$nota1 = 8.5;
$nota2 = 7.0;
$nota3 = 9.0;
$nota4 = 6.5;

// 2. Calcular a média
// Soma-se as 4 notas e divide-se pelo total de notas (4)
$media = ($nota1 + $nota2 + $nota3 + $nota4) / 4;

// 3. Exibir o resultado
echo "Nota 1: $nota1 <br>";
echo "Nota 2: $nota2 <br>";
echo "Nota 3: $nota3 <br>";
echo "Nota 4: $nota4 <br>";
echo "-------------------<br>";
echo "Média Final: " . number_format($media, 2, ',', '.'); // Formata para 2 casas decimais

?>
