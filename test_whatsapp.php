<?php

require_once __DIR__ . '/services/whatsapp_service.php';

$whatsapp = new WhatsAppService();

// Sustituye por tu número autorizado en Meta.
// Incluye el código de país, sin + ni espacios.
$destinatario = '526566433034';

$resultado = $whatsapp->enviarPlantilla($destinatario);

echo '<pre>';
print_r($resultado);
echo '</pre>';
?>