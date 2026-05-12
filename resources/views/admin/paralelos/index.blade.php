@extends('adminlte::page')

@section('title', 'Paralelo')

@section('content_header')
    <h1>Listado de paralelos</h1>
    <hr>
@stop

@section('content')
    <div class="card mt-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0">
                <i class="fas fa-graduation-cap mr-2"></i>Paralelos Registrados
            </h3>
            <a href="{{ route('admin.paralelos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i>Nuevo paralelo
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="gradosTable" class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center" style="width: 8%;">#</th>
                            <th>Nombre</th>
                            <th style="width: 20%;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grados as $grado)
                            {{-- Fila de cabecera del grado --}}
                            <tr class="table-primary">
                                <td colspan="3" class="font-weight-bold">
                                    <i class="fas fa-layer-group mr-1"></i>
                                    {{ $grado->nombre }}
                                </td>
                            </tr>

                            {{-- Paralelos de este Grado --}}
                            @forelse($grado->paralelos as $paralelo)
                                <tr>
                                    <td class="text-center font-weight-bold">{{ $paralelo->id }}</td>
                                    <td>{{ $paralelo->nombre }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.paralelos.edit', $paralelo) }}" 
                                               class="btn btn-success btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.paralelos.destroy', $paralelo->id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger btn-accion shadow-sm"
                                                            onclick="return confirmarEliminar(event)"
                                                            title="Eliminar {{ $paralelo->nombre }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        No hay paralelos registrados para este grado
                                    </td>
                                </tr>
                            @endforelse
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 opacity-50"></i>
                                    <div>No hay grados registrados</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
