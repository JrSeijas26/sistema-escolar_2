<?php

namespace App\Http\Controllers;

use App\Models\Grado;
use App\Models\Paralelo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Exception;

class ParaleloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

     $grados = Grado::with('paralelos')
        ->orderBy('nombre', 'asc')
        ->get();
        return view('admin.paralelos.index', compact('grados')); 

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $grados = Grado::orderBy('nombre', 'asc')->get();

        return view('admin.paralelos.create', compact('grados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'grado_id' => ['required', 'exists:grados,id'],
        'nombre'   => [
            'required',
            Rule::unique('paralelos')->where(function ($query) use ($request) {
                return $query->where('grado_id', $request->grado_id);
            }),
        ],
    ]);

    Paralelo::create([
        'grado_id' => $request->grado_id,
        'nombre'   => $request->nombre,
    ]);

    return redirect()
        ->route('admin.paralelos.index')
        ->with('swal', [
            'icon'  => 'success',
            'title' => 'Paralelo creado correctamente',
        ]);
        

        //$datos = $request->all();
        //return response()->json($datos);
        
}

    /**
     * Display the specified resource.
     */
    public function show(Paralelo $paralelo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $paralelo = Paralelo::findOrFail($id);  // ← BUSCA EL PARALELO POR ID
        $grados = Grado::orderBy('nombre', 'asc')->get();

        return view('admin.paralelos.edit', compact('paralelo', 'grados'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Paralelo $paralelos)  // ← $grados coincide con tu ruta {grados}
{
    // UNA SOLA VALIDACIÓN (eliminé la duplicada)
    $request->validate([
        'grado_id' => ['required', 'exists:grados,id'],
        'nombre'   => [
            'required',
            Rule::unique('paralelos')
                ->where(function ($query) use ($request) {
                    return $query->where('grado_id', $request->grado_id);
                })
                ->ignore($paralelos->id),  // ← IGNORA EL GRADO ACTUAL al validar unique
        ],
    ]);


    // ACTUALIZAR en lugar de crear
    $paralelos->update([
        'grado_id' => $request->grado_id,
        'nombre'   => $request->nombre,
    ]);


    return redirect()
        ->route('admin.paralelos.index')
        ->with('swal', [
            'icon'  => 'success',
            'title' => 'Paralelo actualizado correctamente',
        ]);
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $paralelo = Paralelo::find($id);

        $paralelo->delete();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Paralelo eliminado correctamente',
        ]);

        return redirect()->route('admin.paralelos.index');

    }
}
