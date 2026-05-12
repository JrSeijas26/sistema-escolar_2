@extends('adminlte::page')

@section('title', 'Crear formación')

@section('content_header')
    <h1><b>Registrar nueva formación</b></h1>
    <hr>
@stop

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card card-primary shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        Datos de la formación para: <strong>{{ $personal->nombres }} {{ $personal->apellidos }}</strong>
                    </h3>
                </div>

                <form action="{{ route('admin.formaciones.store', $personal->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- Campo oculto para asegurar que enviamos el ID del personal --}}
                    <input type="hidden" name="personal_id" value="{{ $personal->id }}">

                    <div class="card-body">
                        <div class="row">
                            
                            {{-- SECCIÓN DE IMAGEN (IZQUIERDA) --}}
                            <div class="col-md-3 mb-4 text-center">
                                <div id="contenedor-vista-previa" class="mb-3">
                                    {{-- Placeholder cuando no hay imagen seleccionada --}}
                                    <div id="placeholder" class="p-4 border d-flex align-items-center justify-content-center" 
                                         style="height: 180px; background: #f8f9fa; border-radius: 10px; border: 2px dashed #ddd;">
                                        <div class="text-muted">
                                            <i class="fas fa-image fa-3x d-block mb-2"></i>
                                            <small>Previsualización</small>
                                        </div>
                                    </div>
                                    {{-- Imagen que se mostrará al seleccionar archivo --}}
                                    <img id="preview" src="" style="width: 100%; max-height: 180px; border-radius: 10px; object-fit: cover; display: none; border: 2px solid #007bff;">
                                </div>
                                
                                <label class="btn btn-primary btn-sm btn-block">
                                    <i class="fas fa-search"></i> Seleccionar Archivo
                                    <input type="file" name="archivo" id="inputArchivo" class="d-none" accept="image/*" required>
                                </label>
                                @error('archivo')
                                    <small class="text-danger"><b>{{ $message }}</b></small>
                                @enderror
                            </div>

                            {{-- SECCIÓN DE CAMPOS (DERECHA) --}}
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Título <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-certificate"></i></span>
                                            </div>
                                            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" 
                                                   placeholder="Ej: Lic. en Educación" value="{{ old('titulo') }}" required>
                                        </div>
                                        @error('titulo') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Institución <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-university"></i></span>
                                            </div>
                                            <input type="text" name="institucion" class="form-control @error('institucion') is-invalid @enderror" 
                                                   placeholder="Nombre de la universidad" value="{{ old('institucion') }}" required>
                                        </div>
                                        @error('institucion') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nivel <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                            </div>
                                            <input type="text" name="nivel" class="form-control @error('nivel') is-invalid @enderror" 
                                                   placeholder="Ej: Pregrado, Postgrado" value="{{ old('nivel') }}" required>
                                        </div>
                                        @error('nivel') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Fecha de graduación <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            </div>
                                            <input type="date" name="fecha_graduacion" class="form-control @error('fecha_graduacion') is-invalid @enderror" 
                                                   value="{{ old('fecha_graduacion') }}" required>
                                        </div>
                                        @error('fecha_graduacion') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.personal.formaciones.index', $personal->id) }}" class="btn btn-secondary mr-2">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar Formación
                            </button>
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
    // Lógica para la vista previa de la imagen
    document.getElementById('inputArchivo').onchange = function (evt) {
        var tgt = evt.target || window.event.srcElement,
            files = tgt.files;

        if (FileReader && files && files.length) {
            var fr = new FileReader();
            fr.onload = function () {
                const preview = document.getElementById('preview');
                const placeholder = document.getElementById('placeholder');
                
                preview.src = fr.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
            fr.readAsDataURL(files[0]);
        }
    }
</script>
@stop