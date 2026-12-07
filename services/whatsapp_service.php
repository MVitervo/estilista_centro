<?php

class WhatsAppService
{
    private string $token;
    private string $phoneNumberId;
    private string $apiVersion;

    public function __construct()
    {
        $config = require __DIR__ . '/../config/whatsapp.php';

        $this->token = $config['token'];
        $this->phoneNumberId = $config['phone_number_id'];
        $this->apiVersion = $config['api_version'];
    }

    public function enviarPlantilla(
        string $destinatario,
        string $nombrePlantilla = 'hello_world',
        string $idioma = 'en_US'
    ): array {

        $url = "https://graph.facebook.com/{$this->apiVersion}/{$this->phoneNumberId}/messages";

        $datos = [
            'messaging_product' => 'whatsapp',
            'to' => $destinatario,
            'type' => 'template',
            'template' => [
                'name' => $nombrePlantilla,
                'language' => [
                    'code' => $idioma
                ]
            ]
        ];

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode($datos),
            CURLOPT_TIMEOUT => 30
        ]);

        $respuesta = curl_exec($ch);
        $errorCurl = curl_error($ch);
        $codigoHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($respuesta === false) {
            return [
                'success' => false,
                'error' => $errorCurl
            ];
        }

        $respuestaJson = json_decode($respuesta, true);

        return [
            'success' => $codigoHttp >= 200 && $codigoHttp < 300,
            'http_code' => $codigoHttp,
            'response' => $respuestaJson
        ];
    }


    public function enviarConfirmacion(
        string $telefono,
        string $nombre,
        string $servicio,
        string $fecha,
        string $horario,
        string $deposito,
        string $cuenta
    ): array {

        // Endpoint de WhatsApp Cloud API
        $url = "https://graph.facebook.com/{$this->apiVersion}/{$this->phoneNumberId}/messages";

        // Construir los parámetros de la plantilla
        $parametros = [
            $nombre,
            $servicio,
            $fecha,
            $horario,
            $deposito,
            $cuenta
        ];

        $bodyParameters = [];

        /*
        Aquí convertimos los seis valores PHP al formato que espera WhatsApp Cloud API.

        Después, Meta los relaciona por posición:
        - Primer parámetro → {{1}}.
        - Segundo parámetro → {{2}}.
        - Y así sucesivamente hasta {{6}}.
        */
        foreach ($parametros as $valor) {
            $bodyParameters[] = [
                'type' => 'text',
                'text' => $valor
            ];
        }

        // Construir el mensaje
        $datos = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $telefono,
            'type' => 'template',
            'template' => [
                'name' => 'confirmacion_de_reservacion',
                'language' => [
                    'code' => 'es_MX'
                ],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => $bodyParameters
                    ]
                ]
            ]
        ];

        // Ejecutar petición HTTP
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode(
                $datos,
                JSON_UNESCAPED_UNICODE
            ),
            CURLOPT_TIMEOUT => 30
        ]);

        $respuesta = curl_exec($ch);
        $errorCurl = curl_error($ch);
        $codigoHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($respuesta === false) {
            return [
                'success' => false,
                'error' => $errorCurl
            ];
        }

        $respuestaJson = json_decode($respuesta, true);

        return [
            'success' => $codigoHttp >= 200 && $codigoHttp < 300,
            'http_code' => $codigoHttp,
            'response' => $respuestaJson
        ];
    }
}
