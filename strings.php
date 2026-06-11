<?php
$texto = "programacao";
echo strlen($texto);
//saida 11

// Parâmetros: (o_que_procurar, pelo_que_substituir, onde_procurar)
$frase = "Eu gosto de pizza.";
$nova_frase = str_replace("pizza", "hamburguer", $frase);
echo $nova_frase;
// Saída: Eu gosto de hamburguer.

// Parâmetros: (string, inicio, [comprimento])
$email = "suporte@empresa.com";
$dominio = substr($email, 8); // Pega tudo a partir do índice 8
echo $dominio;
// Saída: empresa.com

$usuario = substr($email, 0, 7); // Pega 7 caracteres a partir do índice 0
echo $usuario;
// Saída: suporte

$texto = "Isso É Um EXEMPLO";
echo strtolower($texto);
// Saída: isso é um exemplo

$nome = "carlos";
echo ucfirst($nome);
// Saída: Carlos

$entrada = "   olá   ";
$limpo = trim($entrada);
echo $limpo;
// Saída: olá

$data = "15-07-2026";
$partes = explode("-", $data);
// $partes agora é um array: ["15", "07", "2026"]
echo $partes[0]; // Dia
// Saída: 15


$array = ["Maçã", "Pera", "Uva"];
$lista_compras = implode(", ", $array);
echo $lista_compras;
// Saída: Maçã, Pera, Uva

$frase = "O cachorro correu no parque.";
$posicao = strpos($frase, "cachorro");

if ($posicao !== false) {
    echo "A palavra 'cachorro' foi encontrada na posição: " . $posicao;
} else {
    echo "A palavra 'cachorro' não foi encontrada.";
}
// Saída: A palavra 'cachorro' foi encontrada na posição: 2

$nome = "Ana";
$idade = 28;
$texto = sprintf("O nome dela é %s e ela tem %d anos.", $nome, $idade);
echo $texto;
// Saída: O nome dela é Ana e ela tem 28 anos.
?>