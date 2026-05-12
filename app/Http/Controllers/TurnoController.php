<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use Illuminate\Http\Request;

class TurnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $turnos = Turno::all();
        return view("admin.turnos.index", compact("turnos")); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.turnos.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = $request->all();
        //return response()->json($datos);

        $request->validate([
            'nombre' => 'required|max:255|unique:gestions',
        ]);

        $turnos = Turno::create($request->all());

        $turnos->nombre = $request->nombre;

        $turnos->save();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Turno creado correctamente',
        ]);

        return redirect()->route('admin.turnos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Turno $turno)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    $turno = Turno::find($id);

    return view('admin.turnos.edit', compact('turno'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $turno = Turno::find($id);

        $turno->nombre = $request->nombre;

        $turno->save();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Turno actualizado correctamente',
        ]);
        return redirect()->route('admin.turnos.index');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $turno = Turno::find($id);

        $turno->delete();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Turno eliminado correctamente',
        ]);
        return redirect()->route('admin.turnos.index');
    }
}
