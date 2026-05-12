<?php

namespace App\Http\Controllers;

use App\Models\Periodo;
use App\Models\Gestion;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeriodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gestiones = Gestion::with('periodos')
        ->orderBy('nombre', 'asc')
        ->get();
        return view('admin.periodos.index', compact('gestiones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Periodo $periodo)
    {
        //$datos = $request->all(); 
        //return response()->json($datos);

        $request->validate([
        'gestion_id' => ['required', 'exists:gestions,id'],
        'nombre' => [
            'required',
            Rule::unique('periodos')
                ->where(function ($query) use ($request) {
                    // única dentro de la misma gestión
                    return $query->where('gestion_id', $request->gestion_id);
                })
                ->ignore($periodo->id), // ignora ESTE registro
        ],
    ]);

    $periodo->update([
        'gestion_id' => $request->gestion_id,
        'nombre'     => $request->nombre,
    ]);

        $periodo = Periodo::create($request->all());

        $periodo->nombre = $request->nombre;
        $periodo->gestion_id = $request->gestion_id;

        $periodo->save();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Periodo creado correctamente',
        ]);

        return redirect()->route('admin.periodos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Periodo $periodo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Periodo $periodo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $periodo = Periodo::findOrFail($id);

    $validate = Validator::make($request->all(), [
        'nombre' => [
            'required',
            'max:255',
            // ÚNICA DENTRO DE LA MISMA GESTIÓN, ignorando este periodo
            Rule::unique('periodos')
                ->where(function ($query) use ($request) {
                    return $query->where('gestion_id', $request->gestion_id);
                })
                ->ignore($periodo->id), // IGNORA ESTE REGISTRO
        ],
        'gestion_id' => 'required|exists:gestions,id', 
    ]);

    if ($validate->fails()) {
        return redirect()
            ->back()
            ->withErrors($validate)
            ->withInput()
            ->with('modal_id', $id);
    }

    // Actualiza nombre Y gestión (mueve el periodo)
    $periodo->nombre = $request->nombre;
    $periodo->gestion_id = $request->gestion_id;
    $periodo->save();

    $request->session()->flash('swal', [
        'icon' => 'success',
        'title' => 'Bien hecho',
        'text' => 'Periodo actualizado correctamente',
    ]);

    return redirect()->route('admin.periodos.index');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $periodo = Periodo::find($id);

        $periodo->delete();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Periodo eliminado correctamente',
        ]);

        return redirect()->route('admin.periodos.index');

    }
}
