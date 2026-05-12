@extends('adminlte::page')

@section('title', 'Crear {{ $tipo }}')

@section('content_header')
@stop

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card card-success shadow-lg">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-user-tie mr-2"></i>
                              <h4>Editar personal</h4>
                        </h3>
                    </div>
                    {{-- Para los errores del formulario --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('admin.personal.update', $personal->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="tipo" value="{{ $personal->tipo }}">
                        <div class="card-body">
                            
                            {{-- === SECCIÓN 1: DATOS PERSONALES === --}}
                            <h5 class="mb-4"><i class="fas fa-user text-primary mr-2"></i>Datos Personales</h5>
                            
                            <div class="row">
                                {{-- FOTO --}}
                                
                            {{-- FOTO --}}
<div class="col-md-3 mb-4">
    <div class="form-group">
        <label class="form-label">Fotografía</label>

        <!-- Foto actual (ya guardada) -->
        <div class="text-center mb-3">
            @if($personal->foto)
                <img src="{{ asset($personal->foto) }}"
                     id="fotoActual"
                     alt="Foto actual"
                     style="max-width: 120px; border-radius: 50%; object-fit: cover;">
            @else
                <span class="text-muted">Sin foto</span>
            @endif
        </div>

        <!-- Nuevo input file (opcional reemplazo) -->
        <div class="text-center p-3 border rounded bg-light">
            <i class="fas fa-upload fa-2x text-muted mb-2"></i>
            <input type="file" name="foto" class="form-control-file @error('foto') is-invalid @enderror"
                   accept="image/*" onchange="mostrarImagen(event)">
            <small class="text-muted d-block">JPG, PNG. Deja vacío para no cambiar la foto.</small>
        </div>

        <center>
            <img id="preview" src="" alt="Vista previa"
                 style="max-width: 200px; margin-top: 10px; display: none;">
        </center>

        @error('foto')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <script>
        const mostrarImagen = e => {
            const preview = document.getElementById('preview');
            const fotoActual = document.getElementById('fotoActual');

            if (e.target.files[0]) {
                preview.src = URL.createObjectURL(e.target.files[0]);
                preview.style.display = 'block';
                if (fotoActual) fotoActual.style.display = 'none';
            }
        };

        // Si hay foto, la dejamos visible al inicio
        document.addEventListener('DOMContentLoaded', function () {
            const fotoActual = document.getElementById('fotoActual');
            if (fotoActual && fotoActual.src) {
                fotoActual.style.display = 'block';
            }
        });
    </script>
</div>

                                {{-- CAMPOS PERSONALES --}}
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Rol <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                                    </div>
                                                    <select name="rol" class="form-control @error('rol') is-invalid @enderror" required>
                                                        <option value="">Seleccione rol...</option>
                                                        @foreach($roles as $rol)
                                                            <option value="{{ $rol->name }}" {{ $rol->name == $personal->usuario->roles->pluck('name')
                                                            ->implode(', ') ? 'selected' : '' }}>
                                                                {{ $rol->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('rol')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Nombres <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" name="nombres" class="form-control @error('nombres') is-invalid @enderror" 
                                                           value="{{ old('nombres', $personal->nombres) }}" placeholder="Juan Carlos" required>
                                                </div>
                                                @error('nombres')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-users"></i></span>
                                                    </div>
                                                    <input type="text" name="apellidos" class="form-control @error('apellidos') is-invalid @enderror" 
                                                           value="{{ old('apellidos', $personal->apellidos) }}" placeholder="Pérez Gómez" required>
                                                </div>
                                                @error('apellidos')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Cédula <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                                    </div>
                                                    <input type="text" name="cedula" class="form-control @error('cedula') is-invalid @enderror" 
                                                           value="{{ old('cedula', $personal->ci) }}" placeholder="V-12345678" required>
                                                </div>
                                                @error('cedula')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Fecha Nacimiento <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                    </div>
                                                    <input type="date" name="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                                                           value="{{ old('fecha_nacimiento', $personal->fecha_nacimiento) }}" required>
                                                </div>
                                                @error('fecha_nacimiento')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Profesión <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                                                    </div>
                                                    <input type="text" name="profesion" class="form-control @error('profesion') is-invalid @enderror" 
                                                           value="{{ old('profesion', $personal->profesion) }}" placeholder="Lic. Administración" required>
                                                </div>
                                                @error('profesion')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- === SECCIÓN CONTACTO === --}}
                            <h5 class="mt-5 mb-4"><i class="fas fa-address-book text-success mr-2"></i>Información de Contacto</h5>

                            {{-- EMAIL Y TELÉFONO ARRIBA - 6 COLUMNAS CADA UNO --}}
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="form-label">Email</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            </div>
                                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                                   value="{{ old('email', $personal->usuario->email) }}" placeholder="usuario@empresa.com">
                                        </div>
                                        @error('email')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="form-label">Teléfono</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            </div>
                                            <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror" 
                                                   value="{{ old('telefono', $personal->telefono) }}" placeholder="0412-1234567">
                                        </div>
                                        @error('telefono')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- DIRECCIÓN ABAJO - 12 COLUMNAS COMPLETAS --}}
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="form-group">
                                        <label class="form-label">Dirección</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                            </div>
                                            <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror" 
                                                   value="{{ old('direccion', $personal->direccion) }}" placeholder="Av. Principal #123, Sector La Florida, Caracas">
                                        </div>
                                        @error('direccion')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- BOTONES --}}
                            <div class="row mt-4">
                                <div class="col-12">
                                    <a href="{{ route('admin.personal.index', $tipo) }}" class="btn btn-secondary btn-lg mr-3">
                                        <i class="fas fa-arrow-left mr-2"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-save mr-2"></i> Editar personal
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
