@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1><b>Listado de gestiones escolares</b></h1>
    <hr>
    <br>
    <a href="{{ url('/admin/gestiones/create') }}" class="btn btn-primary">
        Crear nueva gestión
    </a>
@stop

@section('content')
    <div class="row">
        @foreach ($gestiones as $gestion)
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box bg-light shadow rounded">
                    <img src="{{ asset('img/gestiones.gif') }}" width="70px" alt="Gestión educativa" class="mt-2 mr-2">
                    <div class="info-box-content">
                        <span class="info-box-text"><b>Gestiones educativas</b></span>
                        <span class="info-box-number text-primary" style="font-size: 16pt;">
                            {{ $gestion->nombre }}
                        </span>

                        <div class="mt-2 d-flex justify-content-between">
                            <a href="{{ route('admin.gestiones.edit', $gestion) }}"
                               class="btn btn-outline-success btn-sm">
                                <i class="fas fa-edit mr-1"></i>Editar
                            </a>

                            <form action="{{ route('admin.gestiones.destroy', $gestion->id) }}"
                                  method="POST"
                                  id="miFormulario{{ $gestion->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="preguntar({{ $gestion->id }}, event)">
                                    <i class="fas fa-trash mr-1"></i>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function preguntar(id, event) {
            event.preventDefault();
            Swal.fire({
                title: '¿Desea eliminar este registro?',
                icon: 'question',
                showDenyButton: true,
                confirmButtonText: 'Eliminar',
                confirmButtonColor: '#a5161d',
                denyButtonText: 'Cancelar',
                denyButtonColor: '#270a0a',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('miFormulario' + id).submit();
                }
            });
        }
    </script>

    @if (session('swal'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                ...@json(session('swal'))
            });
        </script>
    @endif
@stop

@section('css')
    {{-- Estilos adicionales si los necesitas --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script>
        console.log("Hi, I'm using the Laravel-AdminLTE package!");
    </script>
@stop