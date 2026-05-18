<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PortadaController extends Controller
{
    public function dolar()
    {
        $data = Cache::remember('portada_dolar', 900, function () {
            try {
                $res = Http::timeout(8)->get('https://api.frankfurter.app/latest', [
                    'from' => 'USD',
                    'to'   => 'MXN',
                ]);
                if ($res->successful() && $res->json('rates.MXN')) {
                    return [
                        'rate' => round($res->json('rates.MXN'), 2),
                        'date' => $res->json('date'),
                    ];
                }
            } catch (\Exception $e) {
                // silently fail — frontend shows skeleton
            }
            return null;
        });

        return response()->json($data);
    }

    public function puentes()
    {
        $data = Cache::remember('portada_puentes', 300, function () {
            try {
                $res = Http::timeout(10)
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get('https://bwt.cbp.gov/api/bwtpublicmod');

                if (!$res->successful()) return [];

                $all = $res->json();
                if (!is_array($all)) return [];

                // Solo los 4 puentes Juárez–El Paso con nombre conocido
                $wanted = [
                    'Bridge of the Americas (BOTA)' => 'BOTA',
                    'Paso Del Norte (PDN)'           => 'Paso del Norte',
                    'Ysleta'                         => 'Ysleta',
                    'Stanton DCL'                    => 'Stanton',
                ];

                $result = [];
                foreach ($all as $p) {
                    $cross = $p['crossing_name'] ?? '';
                    if (!isset($wanted[$cross])) continue;

                    $pv  = $p['passenger_vehicle_lanes']['standard_lanes']['delay_minutes'] ?? null;
                    $ped = $p['pedestrian_lanes']['standard_lanes']['delay_minutes']        ?? null;

                    // Skip if both lanes are closed/N/A
                    $pvStatus  = $p['passenger_vehicle_lanes']['standard_lanes']['operational_status'] ?? '';
                    $pedStatus = $p['pedestrian_lanes']['standard_lanes']['operational_status']        ?? '';

                    $result[] = [
                        'nombre'    => $wanted[$cross],
                        'vehiculos' => is_numeric($pv)  ? (int) $pv  : null,
                        'peatones'  => is_numeric($ped) ? (int) $ped : null,
                        'pv_status' => $pvStatus,
                    ];
                }

                return $result;

            } catch (\Exception $e) {
                return [];
            }
        });

        return response()->json($data);
    }
}
