<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PersonalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($tipo)
    {

        //echo $tipo;

        $personals = Personal::where('tipo', $tipo)->get();
        return view('admin.personal.index', compact('personals', 'tipo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($tipo)
    {
        $roles = Role::all();
        return view('admin.personal.create', compact('tipo', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // DEBUG: Quita después
        Log::info('Datos recibidos:', $request->all());
        // dd($request->all()); // Descomenta para ver en navegador

        // Validación corregida (cedula, no ci; agrega faltantes)
        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'rol' => 'required|exists:roles,name',
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'cedula' => 'required|unique:personals,ci', // ¡Era 'ci', ahora 'cedula'!
            'fecha_nacimiento' => 'required|date',
            'telefono' => 'required|string',
            'profesion' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'direccion' => 'required|string',
            'tipo' => 'required', // Del hidden input
        ]);

        try {
            // Crea usuario
            $usuario = User::create([
                'name' => $request->apellidos . ', ' . $request->nombres,
                'email' => $request->email,
                'password' => Hash::make($request->cedula), // Usa cedula como temp password
            ]);
            $usuario->assignRole($request->rol);

            // Datos personal
            $personalData = [
                'usuario_id' => $usuario->id,
                'tipo' => $request->tipo,
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'ci' => $request->cedula, // Campo DB es 'ci'
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'direccion' => $request->direccion,
                'telefono' => $request->telefono,
                'profesion' => $request->profesion,
            ];

            // Foto
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto');
                $nombreArchivo = time() . '_' . $fotoPath->getClientOriginalName();
                $ruta = public_path('uploads/fotos');
                $fotoPath->move($ruta, $nombreArchivo);
                $personalData['foto'] = 'uploads/fotos/' . $nombreArchivo;
            }

            Personal::create($personalData);

            return redirect()->route('admin.personal.index', ['tipo' => $request->tipo])
                ->with('swal', [  // ← swal en ARRAY para SweetAlert
                    'icon' => 'success',
                    'title' => '¡Bien hecho!',
                    'text' => 'El personal '.$request->tipo.' se ha creado correctamente'
                ]);

        } catch (\Exception $e) {
            Log::error('Error creando personal: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }

    }


    /**
     * Display the specified resource.
     */
    public function show(Personal $personal)
{
    return view('admin.personal.show', compact('personal'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $personal = Personal::findOrFail($id);
        $roles = Role::all();
        $tipo = $personal->tipo;

        return view('admin.personal.edit', compact('personal', 'roles', 'tipo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    // DEBUG: quita después
    Log::info('Datos recibidos:', $request->all());
    // dd($request->all());

    $personal = Personal::findOrFail($id);

    $request->validate([
        'foto'              => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'rol'               => 'required|exists:roles,name',
        'nombres'           => 'required|string|max:255',
        'apellidos'         => 'required|string|max:255',
        'cedula'            => [
            'required',
            Rule::unique('personals', 'ci')->ignore($personal->id),
        ],
        'fecha_nacimiento'  => 'required|date',
        'telefono'          => 'required|string',
        'profesion'         => 'required|string|max:255',
        'email'             => [
            'required',
            'email',
            Rule::unique('users', 'email')->ignore($personal->usuario_id),
        ],
        'direccion'         => 'required|string',
        'tipo'              => 'required',
    ]);

    try {
        $usuario = $personal->usuario; // relación usuario() en el modelo Personal

        // Actualiza el usuario
        $usuario->update([
            'name'  => $request->apellidos . ', ' . $request->nombres,
            'email' => $request->email,
            // no se cambia contraseña por ahora; solo se usa en create
        ]);
        $usuario->syncRoles([$request->rol]);

        // Datos del personal
        $personalData = [
            'tipo'               => $request->tipo,
            'nombres'            => $request->nombres,
            'apellidos'          => $request->apellidos,
            'ci'                 => $request->cedula,
            'fecha_nacimiento'   => $request->fecha_nacimiento,
            'direccion'          => $request->direccion,
            'telefono'           => $request->telefono,
            'profesion'          => $request->profesion,
        ];

        // Si se sube nueva foto
        if ($request->hasFile('foto')) {
            // Borrado de la foto anterior (opcional)
            if ($personal->foto && file_exists(public_path($personal->foto))) {
                unlink(public_path($personal->foto));
            }

            $fotoPath      = $request->file('foto');
            $nombreArchivo = time() . '_' . $fotoPath->getClientOriginalName();
            $ruta          = public_path('uploads/fotos');
            $fotoPath->move($ruta, $nombreArchivo);

            $personalData['foto'] = 'uploads/fotos/' . $nombreArchivo;
        }

        // Actualiza el registro
        $personal->update($personalData);

        return redirect()
            ->route('admin.personal.index', ['tipo' => $request->tipo])
            ->with('swal', [
                'icon'  => 'success',
                'title' => '¡Bien hecho!',
                'text'  => 'El personal '.$request->tipo.' se ha actualizado correctamente'
            ]);

    } catch (\Exception $e) {
        Log::error('Error actualizando personal: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $personal = Personal::findOrFail($id);

        $tipo = $personal->tipo;

        $personal->delete();

        return redirect()
        ->route('admin.personal.index', ['tipo' => $tipo])
        ->with('swal', [
            'icon'  => 'success',
            'title' => '¡Eliminado!',
            'text'  => 'El personal se ha eliminado correctamente',
        ]);

    }
}
