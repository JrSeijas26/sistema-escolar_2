@extends('adminlte::page')
@section('title', 'Ver personal')
@section('content_header')
    <h1> <b>Ver personal:  {{ $personal->nombres }} {{ $personal->apellidos }}</h1>
@stop
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    @if($personal->foto)
                        <img src="{{ asset($personal->foto) }}" class="img-thumbnail" style="max-width: 150px;">
                    @endif
                </div>
                <div class="col-md-9">
                    <p><strong>Nombre completo:</strong> {{ $personal->nombres }} {{ $personal->apellidos }}</p>
                    <p><strong>Cédula:</strong> {{ $personal->ci }}</p>
                    <p><strong>Teléfono:</strong> {{ $personal->telefono }}</p>
                    <p><strong>Email:</strong> {{ $personal->usuario->email }}</p>
                    <p><strong>Fecha de nacimiento:</strong> {{ $personal->fecha_nacimiento }}</p>
                    <p><strong>Profesion:</strong> {{ $personal->profesion }}</p>
                    <p><strong>Rol:</strong> {{ $personal->usuario->getRoleNames()->implode(', ') }}</p>
                    <p><strong>Direccion:</strong> {{ $personal->direccion }}</p>
                </div>

                <div>
                    <div class="btn-group">
                        <a href="{{ route('admin.personal.edit', $personal) }}"
                            class="btn btn-outline-success btn-accion mr-1" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>

                        <a href="{{ route('admin.personal.formaciones.index', $personal->id) }}"
                            class="btn btn-outline-success btn-formacion mr-1" title="Formaciones">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-mortarboard-fill" viewBox="0 0 16 16">
                            <path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917z"/>
                            <path d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466z"/>
                            </svg>
                        </a>
                
                    <form action="{{ route('admin.personal.destroy', $personal) }}" method="POST" class="d-inline delete-form">
                        @csrf
                           @method('DELETE')
                             <button type="submit" class="btn btn-outline-danger btn-accion delete-btn" 
                                title="Eliminar">
                                  <i class="fas fa-trash-alt"></i>
                            </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop