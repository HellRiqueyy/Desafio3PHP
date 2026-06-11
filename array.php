<?php

$frutas = ["Uva", "Melancia", "Morango"];
echo count($frutas);
// Saída: 3

$lista = ["Pão", "Leite"];
array_push($lista, "Queijo", "Manteiga");
// $lista agora é: ["Pão", "Leite", "Queijo", "Manteiga"]
print_r($lista);

$lista = ["Café", "Açúcar", "Sal"];
$ultimo_item = array_pop($lista);

echo $ultimo_item;
// Saída: Sal
// $lista agora é: ["Café", "Açúcar"]

$lista = ["Café", "Açúcar", "Sal"];
$primeiro_item = array_shift($lista);

echo $primeiro_item;
// Saída: Café
// $lista agora é: ["Açúcar", "Sal"]

$config = [
    'usuario' => 'gerente',
    'senha'   => '456'
];

if (array_key_exists('usuario', $config)) {
    echo "A chave 'usuario' existe.";
}
// Saída: A chave 'usuario' existe.

$permissoes = ['criar', 'editar', 'deletar'];

if (in_array('editar', $permissoes)) {
    echo "O usuário pode editar.";
}
// Saída: O usuário pode editar.

$array1 = ["x", "y"];
$array2 = ["z", "w"];
$resultado = array_merge($array1, $array2);
// $resultado é: ["x", "y", "z", "w"]
print_r($resultado);

$capitais = [
    'França'  => 'Paris',
    'Itália' => 'Roma'
];
$paises = array_keys($capitais);
// $paises é: ["França", "Itália"]
print_r($paises);

$capitais = [
    'França'  => 'Paris',
    'Itália' => 'Roma'
];
$cidades = array_values($capitais);
// $cidades é: ["Paris", "Roma"]
print_r($cidades);



?>