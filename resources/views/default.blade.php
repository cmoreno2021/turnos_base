@extends('layouts.layout-nomenu')
@section('contenido')
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <legend>Sistema de turnos online Catamarca Capital - Seleccionar un organismo</legend>
    </div>
</div>

<div class="row equal">
    @foreach($organismos as $val)
    <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box">
            <span class="info-box-icon" style="background-size: cover; background-image: url({{ $val->logo ? asset('storage/'.$val->logo) : asset('images/turnos_online.svg') }})">
            </span>

            <div class="info-box-content">
                <h4>{{$val->nombre}}</h4>
                <a href="{{action('SolicitarTurnoController@index', $val->slug)}}" class="btn btn-primary btn-block">Solicitar turno</a>
            </div>
        </div>
    </div>
    @endforeach

    <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box">
            <span class="info-box-icon" style="background-size: cover; background-image: url({{ asset('img/cel.png') }})">
            </span>

            <div class="info-box-content">
                <h4>Centro de Emisión de Licencias</h4>
                <a href="https://turnos.catamarcacapital.gob.ar/cel/" class="btn btn-primary btn-block">Solicitar turno</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box">
            <span class="info-box-icon" style="background-size: cover; background-image: url({{ asset('img/cel.png') }})">
            </span>

            <div class="info-box-content">
                <h4>Cursos Manipulación de alimentos</h4>
                <a href="https://turnos.catamarcacapital.gob.ar/manipulacion-alimentos/" class="btn btn-primary btn-block">Inscribirse</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box">
            <span class="info-box-icon" style="background-size: cover; background-image: url({{ asset('img/cel.png') }})">
            </span>

            <div class="info-box-content">
                <h4>Caja Municipal de Crédito</h4>
                <a href="https://turnos.catamarcacapital.gob.ar/turnos_caja" class="btn btn-primary btn-block">Solicitar turno</a>
            </div>
        </div>
    </div>
</div>

@endsection