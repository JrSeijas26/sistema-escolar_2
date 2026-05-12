@extends('adminlte::page')

@section('title', 'Editar formación')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card card-success shadow-lg">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Editar formación de <b>{{ $personal->nombres }} {{ $personal->apellidos }}</b></h3>
                </div>

                {{-- Cambié la ruta a update y agregué @method('PUT') que es lo estándar en edición --}}
                <form action="{{ route('admin.formaciones.update', [$personal->id, $formacion->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="row">
                            {{-- SECCIÓN DE IMAGEN --}}
                            <div class="col-md-3 mb-4 text-center">
                                <div id="contenedor-vista-previa" class="mb-3">
                                    {{-- USAMOS LA MISMA RUTA QUE TE FUNCIONA EN EL INDEX --}}
                                    @if($formacion->archivo)
                                        <img src="{{ asset('storage/' . $formacion->archivo) }}" 
                                             id="preview" 
                                             style="width: 150px; height: 150px; border-radius: 10px; object-fit: cover; border: 2px solid #ddd;">
                                    @else
                                        <div id="sinFoto" class="p-4 border d-flex align-items-center justify-content-center" style="height: 150px; background: #f8f9fa; border-radius: 10px;">
                                            <span class="text-muted">Sin archivo</span>
                                        </div>
                                        <img id="preview" src="" style="width: 150px; height: 150px; border-radius: 10px; object-fit: cover; display: none; border: 2px solid #ddd;">
                                    @endif
                                </div>
                                
                                <label class="btn btn-outline-primary btn-sm btn-block">
                                    <i class="fas fa-upload"></i> Cambiar Archivo
                                    <input type="file" name="archivo" id="inputArchivo" class="d-none" accept="image/*">
                                </label>
                            </div>

                            {{-- CAMPOS --}}
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Título</label>
                                        <input type="text" name="titulo" class="form-control" value="{{ $formacion->titulo }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Institución</label>
                                        <input type="text" name="institucion" class="form-control" value="{{ $formacion->institucion }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Nivel</label>
                                        <input type="text" name="nivel" class="form-control" value="{{ $formacion->nivel }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Fecha de graduación</label>
                                        <input type="date" name="fecha_graduacion" class="form-control" value="{{ $formacion->fecha_graduacion }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Actualizar</button>
                            <a href="{{ route('admin.personal.formaciones.index', $personal->id) }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    // Script para que la imagen cambie en pantalla apenas selecciones una nueva
    document.getElementById('inputArchivo').onchange = function (evt) {
        var tgt = evt.target || window.event.srcElement,
            files = tgt.files;

        if (FileReader && files && files.length) {
            var fr = new FileReader();
            fr.onload = function () {
                document.getElementById('preview').src = fr.result;
                document.getElementById('preview').style.display = 'inline-block';
                if(document.getElementById('sinFoto')) {
                    document.getElementById('sinFoto').style.display = 'none';
                }
            }
            fr.readAsDataURL(files[0]);
        }
    }
</script>
@stop