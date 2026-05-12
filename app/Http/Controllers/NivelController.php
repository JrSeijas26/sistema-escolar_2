<?php

namespace App\Http\Controllers;

use App\Models\Nivel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NivelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $niveles = Nivel::all();
        return view('admin.niveles.index', compact('niveles'));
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
    public function store(Request $request)
    {
       // $datos = $request->all();
       // return response()->json($datos);

       $request->validate([
            'nombre' => 'required|max:255|unique:nivels',
        ]);

        $nivel = Nivel::create($request->all());

        $nivel->nombre = $request->nombre;

        $nivel->save();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Nivel creado correctamente',
        ]);

        return redirect()->route('admin.niveles.index');


    }

    /**
     * Display the specified resource.
     */
    public function show(Nivel $nivel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nivel $nivel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'nombre' =>'required|max:255|unique:nivels',
        ]);

        if($validate->fails()) {
            return redirect()
                  ->back()
                  ->withErrors($validate)
                  ->withInput()
                  ->with('modal_id', $id);
        }
        

        $nivel = Nivel::find($id);

        $nivel->nombre = $request->nombre;

        $nivel->save();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Nivel actualizado correctamente',
        ]);
        return redirect()->route('admin.niveles.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $nivel = Nivel::find($id);

        $nivel->delete();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Nivel eliminado correctamente',
        ]);
        return redirect()->route('admin.niveles.index');

    }
}
