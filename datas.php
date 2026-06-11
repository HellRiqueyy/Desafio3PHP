<?php

// Data e hora atuais
$agora = new DateTime();

// Uma data específica
$carnaval = new DateTime('2026-02-17');

$agora = new DateTime();

// Formato Brasileiro
echo $agora->format('d/m/Y H:i:s');
// Saída: 10/06/2026 15:30:45 (ou a hora atual)

// Formato de Banco de Dados (ISO 8601)
echo $agora->format('Y-m-d H:i:s');
// Saída: 2026-06-10 15:30:45

$hoje = new DateTime();
echo "Hoje é: " . $hoje->format('d/m/Y') . "\n";

// Adiciona 10 dias
$hoje->modify('+10 days');
echo "Daqui a 10 dias será: " . $hoje->format('d/m/Y') . "\n";

// Subtrai 1 mês
$hoje->modify('-1 month');
echo "Um mês atrás era: " . $hoje->format('d/m/Y') . "\n";

$data_nascimento = new DateTime('2000-03-08');
$hoje = new DateTime();

$intervalo = $hoje->diff($data_nascimento);

// O $intervalo é um objeto DateInterval
echo "Você tem " . $intervalo->y . " anos.";
// Saída: Você tem 26 anos.

// Você também pode ver a diferença total em dias
echo "Diferença total de dias: " . $intervalo->days;

$data_string = '20/03/2026';
$formato = 'd/m/Y'; // Informa ao PHP como a string está formatada

$data_obj = DateTime::createFromFormat($formato, $data_string);

echo "O ano é: " . $data_obj->format('Y');
// Saída: O ano é: 2026


?>