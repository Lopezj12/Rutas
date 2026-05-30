<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\RutaInterface;

class RutaController extends Controller
{
    protected $rutaInterface;
    
    public function __construct(RutaInterface $rutaInterface)
    {
        $this->rutaInterface = $rutaInterface;
    }

    public function index()
    {
        $rutas = $this->rutaInterface->getRutas();
        return response()->json($rutas);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ruta = $this->rutaInterface->getRutaById($id);
        return response()->json($ruta);
    }

    public function calcular(Request $request)
    {
        try {
            $data = $request->validate([
                'origen' => 'required|string',
                'destino' => 'required|string',
                'latitud_origen' => 'required|numeric',
                'longitud_origen' => 'required|numeric',
                'latitud_destino' => 'required|numeric',
                'longitud_destino' => 'required|numeric',
            ]);
    
            $ruta = $this->rutaInterface->calcular($data);
            return response()->json([
                'message' => 'Ruta calculada exitosamente',
                'ruta' => $ruta
            ], 201);
        }catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al calcular la ruta',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
