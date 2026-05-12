@extends('adminlte::page')

@section('title', 'Inicio')

@section('content_header')
    <h1><b>Bienvenid@: </b>{{ Auth::user()->name }}</h1>
@stop

@section('content')
<div class="row">
    {{-- FILA 1: 4 columnas --}}
    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="info-box bg-gradient-orange">
            <span class="info-box-icon"><img src="{{'/img/gestiones.gif'}}" width="70px" alt=""></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><b>Gestiones registradas</b></span>
                <span class="info-box-number">{{ $total_gestiones }} gestiones</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="info-box bg-success">
            <span class="info-box-icon"><img src="{{'/img/periodos.gif'}}" width="70px" alt=""></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><b>Periodos registrados</b></span>
                <span class="info-box-number">{{ $total_periodos }} periodos</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="info-box bg-warning">
            <span class="info-box-icon"><img src="{{'/img/niveles.gif'}}" width="70px" alt=""></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><b>Niveles registrados</b></span>
                <span class="info-box-number">{{ $total_niveles }} niveles</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="info-box bg-gradient-pink">
            <span class="info-box-icon"><img src="{{'/img/grados.gif'}}" width="70px" alt=""></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><b>Grados registrados</b></span>
                <span class="info-box-number">{{ $total_grados }} grados</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="info-box bg-gradient-blue">
            <span class="info-box-icon"><img src="{{'/img/paralelos.gif'}}" width="70px" alt=""></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><b>Paralelos registrados</b></span>
                <span class="info-box-number">{{ $total_paralelos }} paralelos</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="info-box bg-gradient-pink">
            <span class="info-box-icon"><img src="{{'/img/turnos.gif'}}" width="70px" alt=""></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><b>Turnos registrados</b></span>
                <span class="info-box-number">{{ $total_turnos }} turnos</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="info-box bg-gradient-purple">
            <span class="info-box-icon"><img src="{{'/img/materias.gif'}}" width="70px" alt=""></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><b>Materias registradas</b></span>
                <span class="info-box-number">{{ $total_materias }} materias</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="info-box bg-gradient-orange">
            <span class="info-box-icon"><img src="{{'/img/roles.gif'}}" width="70px" alt=""></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><b>Roles registrados</b></span>
                <span class="info-box-number">{{ $total_roles }} roles</span>
            </div>
        </div>
    </div>
   


@stop

