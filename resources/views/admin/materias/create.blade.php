@extends('adminlte::page')

@section('title', 'Crear materia')

@section('content_header')
    <h1><b>Creacion de una nueva materia</b></h1>
    <hr>
@stop



@section('content')






    <div class="row">
            <div class="col-md-4">
                <div class="card card-primary">
                  <div class="card-header">
                    <h3 class="card-title">Llene los datos del formulario.</h3>
                  </div>

                  <!-- /.card-header -->
                  <div class="card-body">
                    <form action="{{ route('admin.materias.store') }}" method="POST">
                        @csrf
                        
                        <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Nombre de la materia</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('nombre') }}" 
                                                     name="nombre" placeholder="Escribe aqui..." required>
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
                                    <a href="{{ url('/admin/materias') }}"><i class="fas fa-arrow-left"></i>Cancelar</a>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save">Guardar</i></button>
                                </div>
                            </div>
                         </div>
                     </div>
                </div>
            </form>
          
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
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop