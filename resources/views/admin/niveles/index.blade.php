@extends('adminlte::page')

@section('title', 'Nivel')

@section('content_header')
    <h1>Listado de niveles</h1>
    <hr>
@stop

@section('content')

    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">Niveles registrados</h3>
        <div class="card-tools ml-auto">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalCreate">
                Nuevo nivel
            </button>
        </div>
    </div>

    {{-- Modal de creación de nivel --}}
    <div class="modal fade" id="ModalCreate" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #007bff; color: white">
                    <h5 class="modal-title" id="exampleModalLabel">Registro de un nuevo nivel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('/admin/niveles/create') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Nombre del nivel</label> <b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="nombre" 
                                         placeholder="Escriba aqui..." required>
                                    </div>
                                    @error('nombre')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <table id="example" class="table table-bordered table-striped table-hover table-sm">
            <thead>
                <tr>
                    <th>Nro</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($niveles as $nivel)
                    <tr>
                        <td>{{ $nivel->id }}</td>
                        <td>{{ $nivel->nombre }}</td>
                        <td class="">
                            <div class="btn-group" role="group" aria-label="Acciones niveles">
                                {{-- Botón Editar --}}
                                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#ModalUpdate{{ $nivel->id }}">
                                    <i class="fas fa-edit"></i> Editar
                                </button>

                                {{-- Modal de edición --}}
                                <div class="modal fade" id="ModalUpdate{{ $nivel->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header" style="background-color: #22d65b; color: white">
                                                <h5 class="modal-title" id="exampleModalLabel">Editar nivel</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ url('/admin/niveles/'.$nivel->id) }}" method="post">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label for="">Editar nivel</label> <b>(*)</b>
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                                                    </div>
                                                                    <input type="text" class="form-control" name="nombre" value="{{ old('nombre', $nivel->nombre) }}"
                                                                     placeholder="Escriba aqui..." required>
                                                                </div>
                                                                @error('nombre')
                                                                    <small style="color: red">{{ $message }}</small>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <div class="row">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-success">Actualizar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Botón Eliminar --}}
                                <form action="{{ route('admin.niveles.destroy', $nivel->id) }}" method="POST" id="miFormulario{{ $nivel->id }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="preguntar({{ $nivel->id }}, event)">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </form>
                            </div>

                            {{-- SweetAlert para confirmar eliminación --}}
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
                                        denyButtonColor: '#270a0a',
                                        denyButtonText: 'Cancelar',
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            document.getElementById('miFormulario' + id).submit();
                                        }
                                    });
                                }
                            </script>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
@stop

@section('js')
    @if ($errors->any())
        <script>
            $(document).ready(function() {
                @if (session('modal_id'))
                    $('#ModalUpdate{{ session('modal_id') }}').modal('show');
                @else
                    $('#ModalCreate').modal('show');
                @endif
            });
        </script>
    @endif

    @if (session('swal'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
