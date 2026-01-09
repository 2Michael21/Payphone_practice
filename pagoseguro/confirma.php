<?php
// pagoseguro/confirma.php
// Esta página recibe la respuesta de PayPhone después del pago
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Pago</title>
</head>
<body>
    <h1>¡Pago recibido!</h1>
    <p>Gracias por tu pago. El proceso ha finalizado correctamente.</p>
    <p>Detalles de la transacción:</p>
    <pre>
<?php
// Muestra los parámetros recibidos por GET o POST
if (!empty($_GET)) {
    print_r($_GET);
} elseif (!empty($_POST)) {
    print_r($_POST);
} else {
    echo 'No se recibieron datos.';
}
?>
    </pre>
</body>
</html>
