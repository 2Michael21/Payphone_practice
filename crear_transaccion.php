<?php
// crear_transaccion.php
header('Content-Type: application/json');

// Configuración de PayPhone
$apiUrl = 'https://pay.payphonetodo.com/api/button/Prepare';
$token = 'TU_TOKEN_AQUI'; // Reemplaza con tu token de PayPhone
$phoneNumber = $_POST['phoneNumber'] ?? '';
$amount = $_POST['amount'] ?? 0;
$clientTransactionId = uniqid('pp_', true);

// Datos para la transacción
$data = [
    'amount' => intval($amount) * 100, // PayPhone usa centavos
    'amountWithoutTax' => intval($amount) * 100, // Ajusta según tu lógica de impuestos
    'tax' => 0,
    'service' => 0,
    'tip' => 0,
    'clientTransactionId' => $clientTransactionId,
    'phoneNumber' => $phoneNumber,
    'responseUrl' => 'http://localhost/pagoseguro/confirma.php',
    'cancellationUrl' => 'http://localhost',
    'storeId' => null // Opcional, si tienes varios comercios
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    echo $response;
} else {
    echo json_encode(['error' => 'No se pudo crear la transacción', 'details' => $response]);
}
?>
