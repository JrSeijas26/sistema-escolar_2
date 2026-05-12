@extends('adminlte::page')

@section('title', 'Turnos')

@section('content_header')
    <h1><b>Editar turnos educativos</b></h1>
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
                    <form action="{{ route('admin.turnos.update', $turno) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Nombre del turno</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('nombre', $turno->nombre) }}" 
                                                name="nombre" placeholder="Escribe aqui" required>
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
                                    <a href="{{ url('/admin/turnos') }}"><i class="fas fa-arrow-left"></i>Cancelar</a>
                                    <button type="submit" class="btn btn-success"><i class="fas fa-edit">Editar</i></button>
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