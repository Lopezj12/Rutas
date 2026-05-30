<?php

namespace App\Services;
use App\Interfaces\RutaInterface;
use App\Models\Ruta;
use App\Models\Tramo;
use Illuminate\Support\Facades\Http;

class RutaService implements RutaInterface
{
    protected $ruta;
    protected $tramo;

    public function __construct(Ruta $ruta, Tramo $tramo)
    {
        $this->ruta = $ruta;
        $this->tramo = $tramo;
    }

    public function calcular($data)
    {
        try {
            $origen          = $data['origen'];
            $destino         = $data['destino'];
            $latitudOrigen   = $data['latitud_origen'];
            $longitudOrigen  = $data['longitud_origen'];
            $latitudDestino  = $data['latitud_destino'];
            $longitudDestino = $data['longitud_destino'];
    
            $response = Http::get('https://router.project-osrm.org/route/v1/driving/' .
                $longitudOrigen . ',' . $latitudOrigen . ';' .
                $longitudDestino . ',' . $latitudDestino, [
                'overview'    => 'full',
                'steps'       => 'true',
                'annotations' => 'true',
            ]);
    
            $osrm     = $response->json();
            $rutaData = $osrm['routes'][0];
    
            // Guardar ruta
            $ruta = $this->ruta->create([
                'origen'               => $origen,
                'destino'              => $destino,
                'cordenada_origen_lat' => $latitudOrigen,
                'cordenada_origen_lng' => $longitudOrigen,
                'cordenada_destino_lat'=> $latitudDestino,
                'cordenada_destino_lng'=> $longitudDestino,
                'distancia_total'      => $rutaData['distance'] / 1000,
                'duracion_total'       => $rutaData['duration'] / 60,
            ]);
    
            // Guardar tramos
            $pasos = $rutaData['legs'][0]['steps'];
            foreach ($pasos as $index => $paso) {
                $this->tramo->create([
                    'ruta_id'             => $ruta->id,
                    'orden'               => $index + 1,
                    'inicio'              => $paso['name'] ?? 'Tramo ' . ($index + 1),
                    'fin'                 => $pasos[$index + 1]['name'] ?? $destino,
                    'distancia'           => $paso['distance'] / 1000,
                    'duracion'            => $paso['duration'] / 60,
                    'cordenada_inicio_lat'=> $paso['maneuver']['location'][1],
                    'cordenada_inicio_lng'=> $paso['maneuver']['location'][0],
                    'cordenada_fin_lat'   => $pasos[$index + 1]['maneuver']['location'][1] ?? $latitudDestino,
                    'cordenada_fin_lng'   => $pasos[$index + 1]['maneuver']['location'][0] ?? $longitudDestino,
                ]);
            }
    
            return [
                'tramos'          => $ruta->tramos,
                'distancia_total' => $ruta->distancia_total . ' km',
                'duracion_total'  => round($ruta->duracion_total) . ' minutos',
            ];
        }catch (\Exception $e) {
            throw new \Exception('Error al calcular la ruta: ' . $e->getMessage());
        }
    }

    public function getRutas()
    {
        $rutas = $this->ruta->with('tramos')->get();
        return $rutas;
    }

    public function getRutaById($id)
    {
        $ruta = $this->ruta->with('tramos')->findOrFail($id);
        return $ruta;
    }
}