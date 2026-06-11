<?php

$preco = 3450.50;

// Formato brasileiro (2 casas, vírgula decimal, ponto milhar)
echo number_format($preco, 2, ',', '.');
// Saída: 3.450,50

// Formato simples (sem casas decimais)
echo number_format($preco);
// Saída: 3,451 (arredonda)

echo round(4.3);
// Saída: 4

echo round(4.7);
// Saída: 5

// Arredondando para 2 casas decimais
echo round(2.3456, 2);
// Saída: 2.35

echo ceil(4.3);
// Saída: 5

echo ceil(4.0);
// Saída: 4

echo floor(4.7);
// Saída: 4

echo floor(4.0);
// Saída: 4

$diferenca = 10 - 25; // -15
echo abs($diferenca);
// Saída: 15

// Gera um número aleatório entre 1 e 10
echo mt_rand(1, 100);
// Saída: (um número aleatório, ex: 45)

echo max(15, 25, 12, 18);
// Saída: 25

$notas = [8.5, 9.5, 7.8];
echo max($notas);
// Saída: 9.5

echo min(15, 25, 12, 18);
// Saída: 12

$precos = [29.99, 25.50, 32.00];
echo min($precos);
// Saída: 25.50

// 2 elevado à potência 3 (2 * 2 * 2)
echo pow(3, 4);
// Saída: 81

echo sqrt(9);
// Saída: 3

echo sqrt(100);
// Saída: 10

var_dump(is_numeric(123));     // Saída: bool(true)
var_dump(is_numeric("123.45")); // Saída: bool(true)
var_dump(is_numeric("Olá"));   // Saída: bool(false)

var_dump(is_int(123));     // Saída: bool(true)
var_dump(is_int(123.45));  // Saída: bool(false)
var_dump(is_int("123"));   // Saída: bool(false) - É uma string!

var_dump(is_float(123.45)); // Saída: bool(true)
var_dump(is_float(123));    // Saída: bool(false)



?>