@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1><b>Creacion de un nuevo grado</b></h1>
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
                    <form action="{{ route('admin.paralelos.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Grados <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-university"></i></span>
                                    </div>
                                    <select class="form-control" name="grado_id" required>
                                        <option value="">Seleccione un grado</option>
                                        @foreach($grados as $grado)
                                            <option value="{{ $grado->id }}">{{ $grado->nombre }}</option>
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
                                            <label for="">Nombre del paralelo</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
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
                                    <a href="{{ url('/admin/grados') }}"><i class="fas fa-arrow-left"></i>Cancelar</a>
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