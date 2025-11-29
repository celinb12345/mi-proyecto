<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;

class PagoFacilService
{
    protected Client $http;
    protected string $baseUrl;
    protected string $tokenService;
    protected string $tokenSecret;
    protected string $commerceId;

    public function __construct()
    {
        $this->http         = new Client();
        $this->baseUrl      = rtrim(config('services.pagofacil.base_url'), '/');
        $this->tokenService = config('services.pagofacil.token_service');
        $this->tokenSecret  = config('services.pagofacil.token_secret');
        $this->commerceId   = config('services.pagofacil.commerce_id');
    }

    /**
     * Autentica y devuelve el AccessToken (cacheado unos minutos).
     */
    public function getAccessToken(): string
    {
        return Cache::remember('pagofacil_access_token', 50 * 60, function () {
            $res = $this->http->post("{$this->baseUrl}/api/auth/login", [
                'headers' => ['Accept' => 'application/json'],
                'json'    => [
                    'TokenService' => $this->tokenService,
                    'TokenSecret'  => $this->tokenSecret,
                ],
            ]);

            $data = json_decode($res->getBody()->getContents(), true);

            if (($data['error'] ?? 1) !== 0) {
                throw new \RuntimeException('Error autenticando con PagoFácil: '.$data['message'] ?? '');
            }

            return $data['values']; // AccessToken
        });
    }

    /**
     * Genera un QR de pago.
     * $payload = datos del pago (nombre cliente, monto, etc.)
     */
    public function generarQr(array $payload): array
    {
        $accessToken = $this->getAccessToken();

        $body = array_merge($payload, [
            'tcCommerceID'          => $this->commerceId,
            'tcUrlCallBack'         => config('services.pagofacil.callback_url'),
            'tcUrlReturn'           => config('services.pagofacil.return_url'),
        ]);

        $res = $this->http->post("{$this->baseUrl}/api/servicio/pagoqr", [
            'headers' => [
                'Accept'        => 'application/json',
                'Authorization' => 'Bearer '.$accessToken,
            ],
            'json' => $body,
        ]);

        $data = json_decode($res->getBody()->getContents(), true);

        if (($data['error'] ?? 1) !== 0) {
            throw new \RuntimeException('Error generando QR: '.$data['message'] ?? '');
        }

        // values viene así: "1387171;{...json...}"
        [$transaccionPago, $jsonInfo] = explode(';', $data['values'], 2);
        $info = json_decode($jsonInfo, true);

        return [
            'transaccion' => $transaccionPago,
            'qrImage'     => $info['qrImage'] ?? null,       // base64
            'expira'      => $info['expirationDate'] ?? null,
        ];
    }

    /**
     * Consulta el estado de una transacción.
     */
    public function consultarTransaccion(string $transaccionDePago): array
    {
        $res = $this->http->post("{$this->baseUrl}/api/servicio/consultartransaccion", [
            'headers' => ['Accept' => 'application/json'],
            'json'    => ['TransaccionDePago' => $transaccionDePago],
        ]);

        $data = json_decode($res->getBody()->getContents(), true);

        if (($data['error'] ?? 1) !== 0) {
            throw new \RuntimeException('Error consultando transacción: '.$data['message'] ?? '');
        }

        return $data['values']; // { estadoPago, motivo, transaccionTigo, messageEstado }
    }
}
