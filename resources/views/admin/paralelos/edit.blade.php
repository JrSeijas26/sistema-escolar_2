@extends('adminlte::page')

@section('title', 'Editar paralelo')

@section('content_header')
    <h1><b>Editar paralelo</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Modifique los datos del paralelo.</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.paralelos.update', $paralelo->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="form-label font-weight-bold">Grados <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                </div>
                                <select class="form-control @error('grado_id') is-invalid @enderror" name="grado_id" required>
                                    <option value="">Seleccione un grado</option>
                                    @foreach($grados as $grado)
                                        <option value="{{ $grado->id }}"
                                            {{ old('grado_id', $paralelo->grado_id ?? '') == $grado->id ? 'selected' : '' }}>
                                            {{ $grado->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('grado_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nombre">Nombre del paralelo</label><b class="text-danger">*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                            </div>
                                            <input type="text" 
                                                   class="form-control @error('nombre') is-invalid @enderror" 
                                                   name="nombre" 
                                                   value="{{ old('nombre', $paralelo->nombre ?? '') }}" 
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
                                        <a href="{{ route('admin.paralelos.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Cancelar
                                        </a>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-save"></i> Actualizar paralelo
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
