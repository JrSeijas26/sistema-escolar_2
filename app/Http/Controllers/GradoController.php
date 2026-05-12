<?php

namespace App\Http\Controllers;

use App\Models\Grado;
use App\Models\Nivel;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Exception;

class GradoController extends Controller
{



public function index()
    {

     $niveles = Nivel::with('grados')
        ->orderBy('nombre', 'asc')
        ->get();
        return view('admin.grados.index', compact('niveles')); 

    }
    /**
     * Show the form for creating a new resource.
        */
    public function create()
{
    // Traer todos los niveles para el select
    $niveles = Nivel::orderBy('nombre', 'asc')->get();

    return view('admin.grados.create', compact('niveles'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'nivel_id' => ['required', 'exists:nivels,id'],
        'nombre'   => [
            'required',
            Rule::unique('grados')->where(function ($query) use ($request) {
                // único dentro del mismo nivel
                return $query->where('nivel_id', $request->nivel_id);
            }),
        ],
    ]);

    Grado::create([
        'nivel_id' => $request->nivel_id,
        'nombre'   => $request->nombre,
    ]);

    return redirect()
        ->route('admin.grados.index')
        ->with('swal', [
            'icon'  => 'success',
            'title' => 'Grado creado correctamente',
        ]);
}

    /**
     * Display the specified resource.
     */
    public function show(Grado $grado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)  // ← CAMBIA ESTO
{
    $grado = Grado::findOrFail($id);  // ← BUSCA EL GRADO POR ID
    $niveles = Nivel::orderBy('nombre', 'asc')->get();

    return view('admin.grados.edit', compact('grado', 'niveles'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Grado $grados)  // ← $grados coincide con tu ruta {grados}
{
    // UNA SOLA VALIDACIÓN (eliminé la duplicada)
    $request->validate([
        'nivel_id' => ['required', 'exists:nivels,id'],
        'nombre'   => [
            'required',
            Rule::unique('grados')
                ->where(function ($query) use ($request) {
                    return $query->where('nivel_id', $request->nivel_id);
                })
                ->ignore($grados->id),  // ← IGNORA EL GRADO ACTUAL al validar unique
        ],
    ]);

    // ACTUALIZAR en lugar de crear
    $grados->update([
        'nivel_id' => $request->nivel_id,
        'nombre'   => $request->nombre,
    ]);

    return redirect()
        ->route('admin.grados.index')
        ->with('swal', [
            'icon'  => 'success',
            'title' => 'Grado actualizado correctamente',
        ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $grado = Grado::find($id);

        $grado->delete();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Grado eliminado correctamente',
        ]);

        return redirect()->route('admin.grados.index');

    }
}
