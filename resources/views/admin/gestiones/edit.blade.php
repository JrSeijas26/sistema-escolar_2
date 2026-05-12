@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1><b>Editar gestión educativa</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Llene los datos del formulario.</h3>
                </div>

                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{ route('admin.gestiones.update', $gestion->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="col-md-12">
                            <!-- Campo: Nombre de la gestión -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Nombre de la gestión</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-home"></i></span>
                                            </div>
                                            <input type="number"
                                                   class="form-control"
                                                   value="{{ old('nombre', $gestion->nombre) }}"
                                                   name="nombre"
                                                   placeholder="Escribe aquí"
                                                   required>
                                        </div>
                                        @error('nombre')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Botones: Cancelar y Editar -->
                            <div class="row mt-3">
                                <div class="col-md-12 d-flex justify-content-between">
                                    <a href="{{ url('/admin/gestiones') }}" class="btn btn-default">
                                        <i class="fas fa-arrow-left mr-1"></i>
                                        Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-edit mr-1"></i>
                                        Editar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script>
        console.log("Hi, I'm using the Laravel-AdminLTE package!");
    </script>
@stop