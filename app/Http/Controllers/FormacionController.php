<?php

namespace App\Http\Controllers;

use App\Models\Formacion;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class FormacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Personal $personal)  // ← Recibe $personal automáticamente
{
    $formaciones = $personal->formaciones()->latest()->get();
    return view('admin.formaciones.index', compact('personal', 'formaciones'));
}

    /**
     * Show the form for creating a new resource.
     */
     public function create(Personal $personal)
    {
        return view('admin.formaciones.create', compact('personal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Personal $personal)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'institucion' => 'required|string|max:255',
            'nivel' => 'required|string|max:100',
            'fecha_graduacion' => 'required|date',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $archivoPath = null;
        if ($request->hasFile('archivo')) {
            $archivoPath = $request->file('archivo')->store('formaciones/' . $personal->id, 'public');
        }

        Formacion::create([
            'personal_id' => $personal->id,
            'titulo' => $request->titulo,
            'institucion' => $request->institucion,
            'nivel' => $request->nivel,
            'fecha_graduacion' => $request->fecha_graduacion,
            'archivo' => $archivoPath
        ]);

        return redirect()->route('admin.personal.formaciones.index', $personal->id)
            ->with('swal', ['icon' => 'success', 'title' => 'Bien hecho!', 'text' => 'Formación creada correctamente']);
    }


    /**
     * Display the specified resource.
     */
    public function show(Formacion $formacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personal $personal, Formacion $formacion) 
    {
        return view('admin.formaciones.edit', compact('personal', 'formacion'));
    }

    /**
     * Update the specified resource in storage.
     */
    
public function update(Request $request, Personal $personal, Formacion $formacion)
{

    $request->validate([
        'titulo' => 'required',

    ]);

  
    if ($request->hasFile('archivo')) {
   
        
        $ruta = $request->file('archivo')->store('formaciones', 'public');
        $formacion->archivo = $ruta;
    }

    $formacion->update([
        'titulo' => $request->titulo,
        'institucion' => $request->institucion,
        'nivel' => $request->nivel,
        'fecha_graduacion' => $request->fecha_graduacion,
        'archivo' => $formacion->archivo // se mantiene o se actualiza
    ]);

    return redirect()->route('admin.personal.formaciones.index', $personal->id)
    ->with('swal', [
        'icon' => 'success',
        'title' => '¡Actualizado!',
        'text' => 'La formación se ha actualizado correctamente.'
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personal $personal, Formacion $formacion)
{
    try {
        // 1. Verificar si existe el archivo y eliminarlo del disco
        if ($formacion->archivo) {
         
            if (Storage::disk('public')->exists($formacion->archivo)) {
                Storage::disk('public')->delete($formacion->archivo);
            }
        }

        // 2. Eliminar el registro de la base de datos
        $formacion->delete();

        // 3. Redireccionar con el mensaje de éxito para SweetAlert
        return redirect()->route('admin.personal.formaciones.index', $personal->id)
            ->with('swal', [
                'icon' => 'success',
                'title' => '¡Eliminado!',
                'text' => 'La formación ha sido eliminado correctamente.',
            ]);

    } catch (\Exception $e) {
        // En caso de error, regresamos con un mensaje de alerta
        return redirect()->route('admin.personal.formaciones.index', $personal->id)
            ->with('swal', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'No se pudo eliminar la formación: ' . $e->getMessage(),
            ]);
    }
}
}