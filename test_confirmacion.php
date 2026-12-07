
<?php

require_once __DIR__ . '/services/whatsapp_service.php';

$whatsapp = new WhatsAppService();

// Datos simulados de una reservación
$telefono = '526566433034';

$nombre = 'Miguel Angel';
$servicio = 'Corte de cabello';
$fecha = '07/12/2026';
$horario = '8:00 pm';
$deposito = '50 pesos';
$cuenta = '1234567891234567';

// Enviar confirmación
$resultado = $whatsapp->enviarConfirmacion(
    $telefono,
    $nombre,
    $servicio,
    $fecha,
    $horario,
    $deposito,
    $cuenta
);

echo '<pre>';
print_r($resultado);
echo '</pre>';

?>