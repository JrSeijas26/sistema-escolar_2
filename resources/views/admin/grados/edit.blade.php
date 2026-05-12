@extends('adminlte::page')

@section('title', 'Editar Grado')

@section('content_header')
    <h1><b>Editar Grado</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Modifique los datos del grado.</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.grados.update', $grado->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="form-label font-weight-bold">Niveles <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                </div>
                                <select class="form-control @error('nivel_id') is-invalid @enderror" name="nivel_id" required>
                                    <option value="">Seleccione un nivel</option>
                                    @foreach($niveles as $nivel)
                                        <option value="{{ $nivel->id }}"
                                            {{ old('nivel_id', $grado->nivel_id ?? '') == $nivel->id ? 'selected' : '' }}>
                                            {{ $nivel->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('nivel_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nombre">Nombre del Grado</label><b class="text-danger">*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                            </div>
                                            <input type="text" 
                                                   class="form-control @error('nombre') is-invalid @enderror" 
                                                   name="nombre" 
                                                   value="{{ old('nombre', $grado->nombre ?? '') }}" 
                                                   placeholder="Escribe aqui..." 
                                                   required>
                                        </div>
                                        @error('nombre')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <a href="{{ route('admin.grados.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Cancelar
                                        </a>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-save"></i> Actualizar Grado
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
@stop

@section('js')
    <script> 
        console.log("Editando grado ID: {{ $grado->id ?? 'nuevo' }}"); 
    </script>
@stop
