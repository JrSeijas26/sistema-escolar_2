@extends('adminlte::page')

@section('title', 'Materia')

@section('content_header')
    <h1>Listado de materias</h1>
    <hr>
@stop

@section('content')
    <div class="card mt-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0">
                <i class="fas fa-graduation-cap mr-2"></i>Materias Registradas
            </h3>
            {{-- CORREGIDO: ruta de materia --}}
            <a href="{{ route('admin.materias.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i>Nueva materia
            </a>
        </div>

        <div class="table-responsive">
            <table id="materiasTable" class="table table-hover table-striped table-sm shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" width="80">#</th>
                        <th class="text-nowrap">Nombre</th>
                        <th class="text-center" width="150">Acciones</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @forelse($materias as $materia)
                        <tr class="align-middle periodo-fila">
                            <td class="text-center fw-bold text-primary">{{ $materia->id }}</td>
                            <td>
                                <span class="badge bg-light text-dark fs-6 px-3 py-2 shadow-sm">
                                    {{ $materia->nombre }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.materias.edit', $materia) }}" 
                                       class="btn btn-outline-success shadow-sm hover-glow btn-accion"
                                       title="Editar {{ $materia->nombre }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
    
                                    <form action="{{ route('admin.materias.destroy', $materia->id) }}" 
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-outline-success shadow-sm hover-glow btn-accion"
                                                onclick="return confirmarEliminar(event)"
                                                title="Eliminar {{ $materia->nombre }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                        
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-book-open fa-3x mb-3 opacity-50"></i>
                                    <h5 class="mb-1">No hay materias registradas</h5>
                                    <p class="mb-0">¡Crea la primera materia para comenzar!</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('css')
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

.hover-glow:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    transition: all 0.2s ease;
}

.table-hover tbody tr:hover {
    background-color: transparent;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    $('#materiasTable').DataTable({  {{-- CAMBIADO: materiasTable --}}
        pageLength: 25,
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json'
        },
        columnDefs: [
            { orderable: false, targets: [0, 2] },
            { className: 'text-center', targets: [0, 2] }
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