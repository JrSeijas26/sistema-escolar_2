<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materias = Materia::all();

        return view('admin.materias.index', compact('materias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.materias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
            'nombre' => 'required|max:255|min:3|unique:materias',
        ]);
        
    Materia::create([
        'nombre'   => $request->nombre,
    ]);

    return redirect()
        ->route('admin.materias.index')
        ->with('swal', [
            'icon'  => 'success',
            'title' => 'Materia creada correctamente',
        ]);
        
        

        //$datos = $request->all();
        //return response()->json($datos);
        
}

    /**
     * Display the specified resource.
     */
    public function show(Materia $materia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)  // ← Route Model Binding
{
    $materia = Materia::find($id);
    return view('admin.materias.edit', compact('materia'));  // ← UN SOLO modelo
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

    $request->validate([
            'nombre' => 'required|max:255|min:3|unique:materias',
        ]);
        $materia = Materia::find($id);

        $materia->nombre = $request->nombre;

        $materia->save();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Materia actualizada correctamente',
        ]);
        return redirect()->route('admin.materias.index');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $materia = Materia::find($id);

        $materia->delete();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Materia eliminada correctamente',
        ]);

        return redirect()->route('admin.materias.index');

    }
}
