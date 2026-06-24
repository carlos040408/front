<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MedicoController extends Controller
{
    protected $apiUrl;

    public function __construct() {
        $this->apiUrl = env('API_URL');
    }

    // --- CATÁLOGO DE SERVICIOS ---

    public function index() {
        try {
            $response = Http::withoutVerifying()->get("{$this->apiUrl}/Servicios");
            $servicios = $response->json() ?? [];
        } catch (\Exception $e) {
            $servicios = [];
        }
        return view('servicios.index', compact('servicios'));
    }

    public function storeServicio(Request $request) {
        $url = "{$this->apiUrl}/Servicios";
        
        $datos = [
            "codigo"               => (string)$request->codigo,
            "nombre"               => (string)$request->nombre,
            "precio"               => (float)$request->precio,
            "estado"               => true,
            "requiereAutorizacion" => $request->has('requiereAutorizacion') ? true : false,
        ];

        $response = Http::withoutVerifying()->post($url, $datos);

        if ($response->successful()) {
            return back()->with('success', 'Servicio guardado');
        }

        // Si falla, mostramos el error real de la API
        return dd([
            "Código de Error" => $response->status(),
            "Mensaje de la API" => $response->body(),
            "Datos que enviaste" => $datos
        ]);
    }

    public function destroyServicio($id) {
        Http::withoutVerifying()->delete("{$this->apiUrl}/Servicios/{$id}");
        return back()->with('success', 'Servicio eliminado');
    }


    // --- PANEL DE AUTORIZACIONES ---

    public function autorizaciones() {
        try {
            $resSol = Http::withoutVerifying()->get("{$this->apiUrl}/Autorizaciones");
            $solicitudes = $resSol->json() ?? [];

            $resSer = Http::withoutVerifying()->get("{$this->apiUrl}/Servicios");
            $servicios = $resSer->json() ?? [];
        } catch (\Exception $e) {
            $solicitudes = [];
            $servicios = [];
        }
        return view('servicios.autorizaciones', compact('solicitudes', 'servicios'));
    }

   public function solicitar(Request $request) {
    $url = "{$this->apiUrl}/Autorizaciones";

    $datos = [
        'paciente'    => (string)$request->paciente,
        'servicio_id' => (int)$request->servicio_id // Aseguramos que sea un número entero
    ];

    $response = Http::withoutVerifying()->post($url, $datos);

    if ($response->successful()) {
        return back()->with('success', 'Solicitud enviada correctamente');
    } else {
        // Si falla, esto te dirá por qué la API rechazó la selección
        dd("Error al solicitar:", $response->json(), "Datos enviados:", $datos);
    }
}

    public function aprobar($id) {
        Http::withoutVerifying()->patch("{$this->apiUrl}/Autorizaciones/aprobar/{$id}");
        return back();
    }

    public function eliminarAutorizacion($id) {
        Http::withoutVerifying()->delete("{$this->apiUrl}/Autorizaciones/{$id}");
        return back();
    }
}