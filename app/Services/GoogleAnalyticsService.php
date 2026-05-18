<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Exception;

class GoogleAnalyticsService
{
    private string $propertyId;
    private string $baseUrl;
    private string $accessToken;

    public function __construct()
    {
        $id   = config('analytics.property_id');
        $cred = config('analytics.credentials_path');

        if (!$id || !$cred) {
            throw new Exception('GA4 no configurado. Define GA_PROPERTY_ID y GA_CREDENTIALS_PATH en .env');
        }
        if (!file_exists($cred)) {
            throw new Exception("Archivo de credenciales no encontrado: {$cred}");
        }

        $this->propertyId = $id;
        $this->baseUrl    = "https://analyticsdata.googleapis.com/v1beta/properties/{$id}";

        // Obtener access token con la cuenta de servicio
        $json  = json_decode(file_get_contents($cred), true);
        $scope = ['https://www.googleapis.com/auth/analytics.readonly'];
        $sa    = new ServiceAccountCredentials($scope, $json);
        $token = $sa->fetchAuthToken();

        if (empty($token['access_token'])) {
            throw new Exception('No se pudo obtener el token de acceso de Google.');
        }

        $this->accessToken = $token['access_token'];
    }

    // ── Helpers ─────────────────────────────────────────────────────────────────

    private function runReport(array $body): array
    {
        $resp = Http::withToken($this->accessToken)
            ->post("{$this->baseUrl}:runReport", $body);

        if ($resp->failed()) {
            $msg = $resp->json('error.message') ?? $resp->body();
            throw new Exception("GA4 API error: {$msg}");
        }

        return $resp->json();
    }

    /** Extraer filas como array simple [dim0, dim1, …, met0, met1, …] */
    private function rows(array $data): array
    {
        return array_map(function ($row) {
            $dims = array_map(fn($v) => $v['value'], $row['dimensionValues'] ?? []);
            $mets = array_map(fn($v) => $v['value'], $row['metricValues']    ?? []);
            return array_merge($dims, $mets);
        }, $data['rows'] ?? []);
    }

    // ── Métodos públicos ─────────────────────────────────────────────────────────

    /** Totales de los últimos N días vs. periodo anterior */
    public function getSummary(int $days = 30): array
    {
        $data = $this->runReport([
            'dateRanges' => [
                ['startDate' => "{$days}daysAgo", 'endDate' => 'today'],
                ['startDate' => (2 * $days) . 'daysAgo', 'endDate' => ($days + 1) . 'daysAgo'],
            ],
            'metrics' => [
                ['name' => 'sessions'],
                ['name' => 'activeUsers'],
                ['name' => 'screenPageViews'],
                ['name' => 'averageSessionDuration'],
            ],
        ]);

        // Con dos dateRanges la API devuelve filas con dimensión dateRange
        $current = array_fill(0, 4, 0);
        $prev    = array_fill(0, 4, 0);

        foreach ($data['rows'] ?? [] as $row) {
            $range = $row['dimensionValues'][0]['value'] ?? '';
            $vals  = array_map(fn($v) => (float)$v['value'], $row['metricValues']);
            if ($range === 'date_range_0') {
                $current = $vals;
            } else {
                $prev = $vals;
            }
        }

        $delta = fn($c, $p) => ($p > 0) ? round((($c - $p) / $p) * 100, 1) : null;

        return [
            'sessions'    => ['value' => (int)$current[0], 'delta' => $delta($current[0], $prev[0])],
            'users'       => ['value' => (int)$current[1], 'delta' => $delta($current[1], $prev[1])],
            'pageviews'   => ['value' => (int)$current[2], 'delta' => $delta($current[2], $prev[2])],
            'avg_session' => ['value' => (int)$current[3], 'delta' => $delta($current[3], $prev[3])],
        ];
    }

    /** Usuarios y sesiones por día (últimos N días) */
    public function getUsersPerDay(int $days = 30): array
    {
        $data = $this->runReport([
            'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
            'dimensions' => [['name' => 'date']],
            'metrics'    => [['name' => 'activeUsers'], ['name' => 'sessions']],
            'orderBys'   => [['dimension' => ['dimensionName' => 'date']]],
        ]);

        return array_map(function ($row) {
            $raw = $row['dimensionValues'][0]['value'];
            return [
                'date'     => substr($raw, 0, 4) . '-' . substr($raw, 4, 2) . '-' . substr($raw, 6, 2),
                'users'    => (int)$row['metricValues'][0]['value'],
                'sessions' => (int)$row['metricValues'][1]['value'],
            ];
        }, $data['rows'] ?? []);
    }

    /** Top N páginas por vistas */
    public function getTopPages(int $limit = 10): array
    {
        $data = $this->runReport([
            'dateRanges' => [['startDate' => '30daysAgo', 'endDate' => 'today']],
            'dimensions' => [['name' => 'pagePath'], ['name' => 'pageTitle']],
            'metrics'    => [['name' => 'screenPageViews'], ['name' => 'activeUsers']],
            'orderBys'   => [['metric' => ['metricName' => 'screenPageViews'], 'desc' => true]],
            'limit'      => $limit,
        ]);

        return array_map(fn($row) => [
            'path'  => $row['dimensionValues'][0]['value'],
            'title' => $row['dimensionValues'][1]['value'],
            'views' => (int)$row['metricValues'][0]['value'],
            'users' => (int)$row['metricValues'][1]['value'],
        ], $data['rows'] ?? []);
    }

    /** Canales de tráfico */
    public function getChannels(): array
    {
        $data = $this->runReport([
            'dateRanges' => [['startDate' => '30daysAgo', 'endDate' => 'today']],
            'dimensions' => [['name' => 'sessionDefaultChannelGroup']],
            'metrics'    => [['name' => 'sessions']],
            'orderBys'   => [['metric' => ['metricName' => 'sessions'], 'desc' => true]],
        ]);

        return array_map(fn($row) => [
            'channel'  => $row['dimensionValues'][0]['value'],
            'sessions' => (int)$row['metricValues'][0]['value'],
        ], $data['rows'] ?? []);
    }

    /** Países con más usuarios */
    public function getCountries(int $limit = 6): array
    {
        $data = $this->runReport([
            'dateRanges' => [['startDate' => '30daysAgo', 'endDate' => 'today']],
            'dimensions' => [['name' => 'country']],
            'metrics'    => [['name' => 'activeUsers']],
            'orderBys'   => [['metric' => ['metricName' => 'activeUsers'], 'desc' => true]],
            'limit'      => $limit,
        ]);

        return array_map(fn($row) => [
            'country' => $row['dimensionValues'][0]['value'],
            'users'   => (int)$row['metricValues'][0]['value'],
        ], $data['rows'] ?? []);
    }
}
