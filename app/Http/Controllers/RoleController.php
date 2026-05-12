<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
            'name' => 'required|max:255|min:3|unique:roles',
        ]);
        
    Role::create([
        'name'   => $request->name,
        
    ]);

    return redirect()
        ->route('admin.roles.index')
        ->with('swal', [
            'icon'  => 'success',
            'title' => 'Rol creado correctamente',
        ]);
        
        

        //$datos = $request->all();
        //return response()->json($datos);
        
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $rol = Role::find($id);

        return view('admin.roles.edit', compact('rol'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

    $request->validate([
            'name' => 'required|max:255|min:3|unique:roles',
        ]);
        $rol = Role::find($id);

        $rol->name = $request->name;

        $rol->save();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Rol actualizado correctamente',
        ]);
        return redirect()->route('admin.roles.index');

        //$datos = $request->all();
        //return response()->json($datos);
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $rol = Role::find($id);

        $rol->delete();

        $request->session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Bien hecho',
            'text' => 'Rol eliminado correctamente',
        ]);

        return redirect()->route('admin.roles.index');

    }
}
