@extends('adminlte::page') 

@section('title', 'Periodos')

@section('content_header')
    <h1 class="text-center">Listado de Periodos</h1>
    <hr>
@stop

@section('content')
    <div class="card mt-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0">
                <i class="fas fa-calendar-alt mr-2"></i>Periodos Registrados
            </h3>
            <button type="button" class="btn btn-primary" onclick="abrirModalCreate()">
                <i class="fas fa-plus mr-1"></i>Nuevo Periodo
            </button>
        </div>

        {{-- Modal Crear --}}
        <div class="modal fade" id="ModalCreate" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-plus mr-2"></i>Nuevo Periodo
                        </h5>
                        <button type="button" class="close" onclick="cerrarModal('ModalCreate')">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ url('/admin/periodos/create') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Gestión <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-university"></i></span>
                                    </div>
                                    <select class="form-control" name="gestion_id" required>
                                        <option value="">Seleccione una gestión</option>
                                        @foreach($gestiones as $gestion)
                                            <option value="{{ $gestion->id }}">{{ $gestion->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('gestion_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Nombre <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="nombre" 
                                           value="{{ old('nombre') }}" placeholder="Ej: 1er Trimestre" required>
                                </div>
                                @error('nombre')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="text-right">
                                <button type="button" class="btn btn-secondary mr-2" onclick="cerrarModal('ModalCreate')">
                                    <i class="fas fa-times"></i> Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Guardar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="periodosTable" class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center py-3" style="width: 8%;">#</th>
                            <th class="text-center py-3" style="width: 25%;">Gestión</th>
                            <th class="py-3" style="width: 67%;">Periodos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gestiones as $gestion)
                            <tr class="align-middle">
                                <td class="text-center font-weight-bold">{{ $gestion->id }}</td>
                                <td class="text-center font-weight-bold text-primary">{{ $gestion->nombre }}</td>
                                <td>
                                    @forelse($gestion->periodos as $periodo)
                                        {{-- SOLO NOMBRE DEL PERIODO (sin gestión al lado) --}}
                                        <div class="periodo-fila d-flex align-items-center justify-content-between mb-2 p-2 bg-light rounded hover-bg-primary">
                                            <div class="periodo-info flex-grow-1">
                                                {{-- QUITADO: {{ $periodo->gestion->nombre }} --}}
                                                <span class="badge badge-info px-3 py-2 font-weight-bold">
                                                    {{ $periodo->nombre }}
                                                </span>
                                            </div>
                                            <div class="periodo-botones">
                                                {{-- Botón Editar --}}
                                                <button type="button" 
                                                        class="btn btn-sm btn-success btn-accion mr-1 shadow-sm"
                                                        onclick="abrirModalUpdate({{ $periodo->id }})"
                                                        title="Editar {{ $periodo->nombre }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                
                                                {{-- Botón Eliminar --}}
                                                <form action="{{ route('admin.periodos.destroy', $periodo->id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger btn-accion shadow-sm"
                                                            onclick="return confirmarEliminar(event)"
                                                            title="Eliminar {{ $periodo->nombre }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-4">
                                            <i class="fas fa-calendar-times fa-2x mb-2 opacity-50"></i>
                                            <div>Sin periodos registrados</div>
                                        </div>
                                    @endforelse
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modales de Edición CON CAMPO GESTIÓN --}}
    @foreach($gestiones as $gestion)
        @foreach($gestion->periodos as $periodo)
            <div class="modal fade" id="ModalUpdate{{ $periodo->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-edit mr-2"></i>Editar {{ $periodo->nombre }}
                            </h5>
                            <button type="button" class="close text-white" onclick="cerrarModal('ModalUpdate{{ $periodo->id }}')">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('/admin/periodos/' . $periodo->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                {{-- CAMPO GESTIÓN - PRESELECCIONADO --}}
                                <div class="form-group mb-3">
                                    <label class="form-label font-weight-bold">Gestión <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-university"></i></span>
                                        </div>
                                        <select class="form-control" name="gestion_id" required>
                                            <option value="">Seleccione una gestión</option>
                                            @foreach($gestiones as $gestion)
                                                <option value="{{ $gestion->id }}" 
                                                        {{ old('gestion_id', $periodo->gestion_id) == $gestion->id ? 'selected' : '' }}>
                                                    {{ $gestion->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('gestion_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- CAMPO NOMBRE --}}
                                <div class="form-group mb-3">
                                    <label class="form-label font-weight-bold">Nombre del Periodo <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="nombre" 
                                               value="{{ old('nombre', $periodo->nombre) }}" required>
                                    </div>
                                    @error('nombre')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="text-right">
                                    <button type="button" class="btn btn-secondary mr-2" onclick="cerrarModal('ModalUpdate{{ $periodo->id }}')">
                                        <i class="fas fa-times"></i> Cancelar
                                    </button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Actualizar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach
@stop

@section('css')

<link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.css">

<style>
.periodo-fila {
    border-left: 4px solid #007bff;
    transition: all 0.3s ease;
    min-height: 45px;
}

.periodo-fila:hover {
    background-color: #e3f2fd !important;
    border-left-color: #0056b3;
    transform: translateX(5px);
    box-shadow: 0 4px 8px rgba(0,123,255,0.15);
}

.btn-accion {
    width: 36px !important;
    height: 36px !important;
    padding: 0 !important;
    border-radius: 6px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 13px !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
}

.btn-accion:hover {
    transform: scale(1.05) !important;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
}

.table-hover tbody tr:hover {
    background-color: transparent;
}
</style>
@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>

<script>
    new DataTable('#periodosTable');
</script>

@stop

@section('js')

<script>
function abrirModalCreate() {
    $('#ModalCreate').modal('show');
}

function abrirModalUpdate(id) {
    $('#ModalUpdate' + id).modal('show');
}

function cerrarModal(id) {
    $('#' + id).modal('hide');
}

function confirmarEliminar(event) {
    event.preventDefault();
    const form = event.target.closest('form');

    Swal.fire({
        title: '¿Estás seguro?',
        text: '¡Esta acción no se puede revertir!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminarlo',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
    return false;
}

$(document).ready(function() {
    $('#periodosTable').DataTable({
        pageLength: 25,
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json'
        },
        columnDefs: [
            { orderable: false, targets: [0, 2] },
            { className: 'text-center', targets: [0, 1] }
        ],
        order: [[1, 'asc']]
    });

    @if ($errors->any())
        @if (session('modal_id'))
            $('#ModalUpdate{{ session('modal_id') }}').modal('show');
        @else
            $('#ModalCreate').modal('show');
        @endif
    @endif
});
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


