@extends('adminlte::page')

@section('title', 'Personal')

@section('css')
    {{-- DataTables + Buttons CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.2/css/buttons.dataTables.min.css">
    
    <style>
        /* Filas más compactas y elegantes */
        .periodo-fila {
            border-left: 4px solid #007bff;
            transition: all 0.2s ease;
        }

        .periodo-fila:hover {
            background-color: #f8f9fa !important;
            transform: scale(1.002);
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        /* Foto redondeada tipo perfil */
        .foto-perfil {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Botones de acción pequeños */
        .btn-accion {
            width: 30px !important;
            height: 30px !important;
            padding: 0 !important;
            border-radius: 4px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 12px !important;
        }

        /* Ajuste de los botones de exportación */
        .dt-buttons {
            margin-bottom: 15px;
            gap: 5px;
            flex-wrap: wrap;
        }
        
        .dt-button {
            padding: 6px 12px !important;
            font-size: 12px !important;
            border-radius: 6px !important;
            border: 1px solid #ddd !important;
            background: #fff !important;
            margin-right: 5px;
            margin-bottom: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .dt-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;
        }
    </style>
@stop

@section('content_header')
    <h1 class="m-0 text-dark">Formaciones del personal {{ $personal->nombres . " ". $personal->apellidos }}</h1>
@stop

@section('content')
    <div class="card shadow-sm border-0">
    <div class="card-header bg-gradient-primary text-white py-3">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="card-title mb-0">
                    <i class="fas fa-graduation-cap mr-3"><p class="mb-0 opacity-75">Formaciones registradas</p></i>
                    
                </h4>
                
            </div>
            <a href="{{ route('admin.formaciones.create', $personal->id) }}" class="btn btn-light">
                Crear formación
            </a>
        </div>
    </div>

        <div class="card-body p-3">
            <table id="formacionTable" class="table table-sm table-hover w-100">
                <thead class="thead-light">
                    <tr>
                        <th>Titulo</th>
                        <th>Institucion</th>
                        <th>Nivel</th>
                        <th>Fecha de graduacion</th>
                        <th>Archivo</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($formaciones as $formacion)
                        <tr class="periodo-fila">
                            <td class="align-middle">
                                <span class="text-dark font-weight-bold">{{ $formacion->titulo }}</span>
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-light border">{{ $formacion->institucion }}</span>
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-light border">{{ $formacion->nivel }}</span>
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-light border">{{ $formacion->fecha_graduacion }}</span>
                            </td>
                            <td class="text-center align-middle">
                                @if($formacion->archivo)
                                    <img src="{{ asset('storage/' . $formacion->archivo) }}" alt="archivo" class="foto-perfil">
                                @else
                                    <div class="foto-perfil bg-secondary d-flex align-items-center justify-content-center">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="btn-group">
                                    <a href="{{ route('admin.formaciones.edit', [$personal->id, $formacion->id]) }}"
                            class="btn btn-outline-success btn-accion mr-1" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                                    <form action="{{ route('admin.formaciones.destroy', [$personal->id, $formacion->id]) }}" 
                                        method="POST" 
                                        class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-accion delete-btn" title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-users fa-3x mb-3 opacity-75"></i>
                                <p>El personal no tiene formacion aun</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('js')
    {{-- Scripts en orden de dependencia CORRECTO --}}
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    
    {{-- DataTables Core --}}
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>
    
    {{-- Buttons + Dependencias --}}
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/dataTables.buttons.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.html5.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.print.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.colVis.js"></script>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // ✅ DataTable con 6 registros por página
            $('#formacionTable').DataTable({
                "pageLength": 6,
                "lengthMenu": [6, 10, 25, 50, 100],
                "responsive": true,
                "dom": '<"d-flex justify-content-between align-items-center mb-3"Bf>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
                "buttons": [
                    {
                        extend: 'copyHtml5',
                        text: '<i class="fas fa-copy text-primary"></i> Copiar',
                        className: 'btn btn-sm btn-primary shadow-sm',
                        exportOptions: { 
                            columns: [0, 1, 2, 3, 4],
                            modifier: { page: 'current' }
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: '<i class="fas fa-file-csv text-success"></i> CSV',
                        className: 'btn btn-sm btn-success shadow-sm',
                        exportOptions: { 
                            columns: [0, 1, 2, 3, 4],
                            modifier: { page: 'current' }
                        }
                    },
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fas fa-file-excel text-success"></i> Excel',
                        className: 'btn btn-sm btn-success shadow-sm',
                        exportOptions: { 
                            columns: [0, 1, 2, 3, 4],
                            modifier: { page: 'current' }
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fas fa-file-pdf text-danger"></i> PDF',
                        className: 'btn btn-sm btn-danger shadow-sm',
                        exportOptions: { 
                            columns: [0, 1, 2, 3, 4],
                            modifier: { page: 'current' }
                        },
                        orientation: 'landscape',
                        pageSize: 'A4'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fas fa-print text-info"></i> Imprimir',
                        className: 'btn btn-sm btn-info shadow-sm',
                        exportOptions: { 
                            columns: [0, 1, 2, 3, 4],
                            stripHtml: false
                        }
                    },
                    {
                        extend: 'colvis',
                        text: '<i class="fas fa-eye text-warning"></i> Columnas',
                        className: 'btn btn-sm btn-warning shadow-sm'
                    }
                ],
                "language": {
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "Mostrando 0 a 0 de 0 registros",
                    "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                    "loadingRecords": "Cargando...",
                    "zeroRecords": "No se encontraron resultados",
                    "emptyTable": "Ningún dato disponible en esta tabla",
                    "paginate": {
                        "first": "Primero",
                        "previous": "Anterior",
                        "next": "Siguiente",
                        "last": "Último"
                    }
                },
                "order": [[0, "desc"]],
                "columnDefs": [
                    { "orderable": false, "targets": 4 }
                ]
            });

            // ✅ CONFIRMACIÓN DE ELIMINACIÓN - Selector más específico
            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const button = $(this);
                const form = button.closest('.delete-form');
                const row = button.closest('tr');
                const nombre = row.find('td:nth-child(2)').text().trim();
                
                Swal.fire({
                    title: '¿Estás seguro?',
                    html: `Esta acción eliminará las formaciondes de <strong>{{ $personal->nombres. " ". $personal->apellidos }}  </strong> permanentemente.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Spinner y deshabilitar
                        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
                        form.submit();
                    }
                });
                return false;
            });
        });

        // ✅ MENSAJES DE ÉXITO/ERROR DESDE CONTROLADOR (swal array)
        @if (session('swal'))
                Swal.fire({
                    icon: '{{ session("swal.icon") }}',
                    title: '{{ session("swal.title") }}',
                    text: '{{ session("swal.text") }}',
                    timer: 3000, // Se cierra solo en 3 segundos
                    showConfirmButton: false,
                    timerProgressBar: true,
                });

                {{-- Forzamos a olvidar la sesión manualmente por si acaso --}}
                @php session()->forget('swal'); @endphp
            @endif
    </script>
@stop



        



