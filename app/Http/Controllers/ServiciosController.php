<?php

namespace App\Http\Controllers;

use App\Models\servicios as Servicio;
use Illuminate\Http\Request;

class ServiciosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $servicios = Servicio::all();
        return view('servicios.index', compact('servicios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('servicios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'codigo'                => 'required|unique:servicios|max:20',
            'nombre'                => 'required|max:500',
            'estado'                => 'required|in:0,1',
            'requiere_autorizacion' => 'nullable|boolean',
            'tipo_servicio'         => 'required|in:Ambulatorio,Hospitalario,Urgencia,Domiciliario',
            'es_vacuna'             => 'nullable|boolean',
            'sexo_aplica'           => 'required|in:0,1,10',
        ]);

        Servicio::create([
            'codigo'                => $request->codigo,
            'nombre'                => $request->nombre,
            'estado'                => $request->estado,
            'requiere_autorizacion' => $request->boolean('requiere_autorizacion'),
            'tipo_servicio'         => $request->tipo_servicio,
            'es_vacuna'             => $request->boolean('es_vacuna'),
            'sexo_aplica'           => $request->sexo_aplica,
            'fecha_registro'        => now()->toDateString(),
        ]);

        return redirect()->route('servicios.index')->with('success', 'Servicio creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Servicio $servicio)
    {
        return view('servicios.show', compact('servicio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Servicio $servicio)
    {
        return view('servicios.edit', compact('servicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Servicio $servicio)
    {
        $request->validate([
            'codigo'                => 'required|max:20|unique:servicios,codigo,' . $servicio->id,
            'nombre'                => 'required|max:500',
            'estado'                => 'required|in:0,1',
            'requiere_autorizacion' => 'nullable|boolean',
            'tipo_servicio'         => 'required|in:Ambulatorio,Hospitalario,Urgencia,Domiciliario',
            'es_vacuna'             => 'nullable|boolean',
            'sexo_aplica'           => 'required|in:0,1,10',
        ]);

        $servicio->update([
            'codigo'                     => $request->codigo,
            'nombre'                     => $request->nombre,
            'estado'                     => $request->estado,
            'requiere_autorizacion'      => $request->boolean('requiere_autorizacion'),
            'tipo_servicio'              => $request->tipo_servicio,
            'es_vacuna'                  => $request->boolean('es_vacuna'),
            'sexo_aplica'                => $request->sexo_aplica,
            'fecha_ultima_actualizacion' => now()->toDateString(),
        ]);

        return redirect()->route('servicios.index')->with('success', 'Servicio actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Servicio $servicio)
    {
        $servicio->delete();
        return redirect()->route('servicios.index')->with('success', 'Servicio eliminado correctamente.');
    }

    public function inactivar(Servicio $servicio)
    {
        $servicio->update([
            'estado' => false
        ]);

        return redirect()->route('servicios.index')->with('success', 'Servicio inactivado.');
    }
}
