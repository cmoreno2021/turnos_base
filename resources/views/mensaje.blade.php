@extends('layouts.layout-nomenu')

@push('styles')
<style>
    @media print {
        .no_print {
            display: none;
        }
    }
</style>
@endpush

@section('contenido')
@php
    Session::reflash();
@endphp
<br>
<div class="row">
    <div class="col-md-4 col-md-offset-4">
        <div class="box" style="border: 3px solid #d2d6de">
            <div class="box-header">
                <h3 align="center">Datos del turno solicitado</h3>
            </div>
            <legend></legend>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>Organismo:</b> {{Session::get('turno')->organismo->nombre}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>Box:</b> {{Session::get('turno')->box->nombre}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>Trámite:</b> {{Session::get('turno')->tramite->nombre}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>Horario:</b> {{date('d/m/Y H:i', strtotime(Session::get('turno')->fechaHora))}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>DNI:</b> {{Session::get('turno')->dni}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>Apellido:</b> {{Session::get('turno')->apellido}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>Nombre:</b> {{Session::get('turno')->nombre}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>Email:</b> {{Session::get('turno')->email}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4><b>Telefono:</b> {{Session::get('turno')->telefono}}</h4>
                    </div>
                </div>

                @include('mensajes_form', ['posicion' => 'turno_confirmado'])
            </div>
        </div>
    </div>
</div>
<div class="row no_print">
    <div class="col-md-2 col-md-offset-4">
        <a href="{{action('SolicitarTurnoController@index', Session::get('slug'))}}" class="btn btn-primary btn-block">Solicitar otro turno</a>
    </div>
    <div class="col-md-2">
        <a onclick="window.print()" href="#!" class="btn btn-default btn-block">Imprimir pantalla</a>
    </div>
</div>
@endsection
