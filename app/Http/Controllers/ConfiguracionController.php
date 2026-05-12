<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller



{
    public function index() {

       /* $jsonData = file_get_contents('https://api.hilariweb.com/divisas');
        $divisas = json_decode($jsonData, true); */

        $configuracion = Configuracion::first();
        return view('admin.configuracion.index', compact('configuracion'));
    }

    public function store(Request $request) 
    {
       // $datos = $request->all();
       // return response()->json($datos);

       $request->validate([
        'nombre' => 'required',
        'descripcion' => 'required',
        'direccion' => 'required',
        'telefono' => 'required',
        'divisa' => 'required',
        'correo_electronico' => 'required|email',
        'logotipo' => 'required|image|mimes:jpeg, png, jpg, PNG'
       ]);

       $configuracion = Configuracion::first();

       if($configuracion){
        $configuracion->nombre = $request->nombre;
        $configuracion->descripcion = $request->descripcion;
        $configuracion->direccion = $request->direccion;
        $configuracion->telefono = $request->telefono;
        $configuracion->divisa = $request->divisa;
        $configuracion->web = $request->web;
        $configuracion->correo_electronico = $request->correo_electronico;

        if($request->hasFile('logotipo')){
            if($configuracion->logotipo) {
                unlink(public_path($configuracion->logotipo));
            }

            //guardar nuevo logo
            $logo_path = $request->file('logotipo');
            $nombreArchivo = time() . '_' . $logo_path->getClientOriginalName();
            $rutaDestino = public_path('uploads/logos');
            $logo_path->move($rutaDestino, $nombreArchivo);
            $configuracion->logotipo = 'uploads/logos/' . $nombreArchivo;
       }
       $configuracion->save();

       $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Configuracion actualizada correctamente',
        ]);

       return redirect()->route('admin.configuracion.index');
      }
       else {
        $configuracion = new Configuracion();
        $configuracion->nombre = $request->nombre;
        $configuracion->descripcion = $request->descripcion;
        $configuracion->direccion = $request->direccion;
        $configuracion->telefono = $request->telefono;
        $configuracion->divisa = $request->divisa;
        $configuracion->web = $request->web;
        $configuracion->correo_electronico = $request->correo_electronico;
       }
    if($request->hasFile('logotipo')){ 
        $logo_path = $request->file('logotipo');
        $nombreArchivo = time() . '_' . $logo_path->getClientOriginalName();
        $rutaDestino = public_path('uploads/logos');
        $logo_path->move($rutaDestino, $nombreArchivo);
        $configuracion->logotipo = 'uploads/logos/' . $nombreArchivo;
        }

        $configuracion->save();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Gestion creada correctamente',
        ]);

       return redirect()->route('admin.configuracion.index');
}
}
