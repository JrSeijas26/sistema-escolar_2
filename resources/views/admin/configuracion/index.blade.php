@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Datos del sistema</h1>
    <hr>
@stop

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



@section('content')






    <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                  <div class="card-header">
                    <h3 class="card-title">Bienvenido a la sesion de configuracion del sistema.</h3>
                  </div>

                  <!-- /.card-header -->
                  <div class="card-body">
                    <form action="{{ route('admin.configuracion.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Logo de la institucion</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                                </div>
                                                <input type="file" class="form-control" value="{{ old('logotipo', $configuracion->logotipo ?? '') }}" 
                                                name="logotipo" placeholder="Escribe aqui" onchange="mostrarImagen(event)" accept="image/*">
                                                <br>

                                                <center>
                                                    <img src="{{ url($configuracion->logotipo) }}"  alt="" id="preview" style="max-width: 200px;
                                                             margin-top: 10px; border-radius: 50%; width: 200px; height: 200px; object-fit: cover">
                                                </center>

                                            </div>
                                            @error('logotipo')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <script>
                                            const mostrarImagen = e =>
                                                document.getElementById('preview').src = URL.createObjectURL(e.target.files[0]);
                                        </script>
                                    </div>
                            </div>


                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Nombre</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('nombre', $configuracion->nombre ?? '') }}" 
                                                name="nombre" placeholder="Escribe aqui" required>
                                            </div>
                                            @error('nombre')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                     <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="">Descripcion</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-description"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('descripcion', $configuracion->descripcion ?? '') }}" 
                                                name="descripcion" placeholder="Escribe aqui" required>
                                            </div>
                                            @error('descripcion')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                 <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="">Direccion</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('direccion', $configuracion->direccion ?? '') }}" 
                                                name="direccion" placeholder="Escribe aqui" required>
                                            </div>
                                            @error('direccion')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Telefono</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone-square"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('telefono', $configuracion->telefono ?? '') }}" 
                                                name="telefono" placeholder="Escribe aqui" required>
                                            </div>
                                            @error('telefono')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                  {{--<div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Divisa</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                                </div>

                                                <select name="divisa" id="" class="form-control" required>
                                                    <option value="">Seleccione una opcion</option>

                                                    @foreach ($divisas as $divisa)
                                                        <option value="{{ $divisa['symbol'] }}"
                                                         {{ old('divisa', $configuracion->divisa ?? '') == $divisa['symbol'] ? 'selected' : '' }}>
                                                            {{ $divisa['name']." (".$divisa['symbol'].")" }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('divisa')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>  
                                    --}}  

                                    <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Correo electronico</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <input type="email" class="form-control" value="{{ old('correo_electronico', $configuracion->correo_electronico ?? '') }}" 
                                                name="correo_electronico" placeholder="Escribe aqui" required>
                                            </div>
                                            @error('correo_electronico')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Sitio web</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('web', $configuracion->web ?? '') }}" 
                                                name="web" placeholder="Escribe aqui">
                                            </div>
                                            @error('web')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div> 
                            </div>
                         </div>
                      </div>
                         <hr>
                         <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin') }}"><i class="fas fa-arrow-left"></i>Cancelar</a>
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

            @if (session('swal'))
                <script>
                    Swal.fire({
                        toast: true,
                        position: 'top-end', // Para arriba a la derecha, usa 'bottom-end' si lo quieres abajo a la derecha
                        showConfirmButton: false,
                        timer: 4000,
                        timerProgressBar: true,
                        ...@json(session('swal'))
                    });
                </script>
            @endif

    
@stop


@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop