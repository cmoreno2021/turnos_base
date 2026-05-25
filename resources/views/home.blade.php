@extends('layouts.admin')
@section('titulo','Inicio')

@section('contenido')
        <section class="panel default blue_title">
            @include('compartido.errores')
            @include('compartido.mensajes')
            <div class="panel-body position-relative">
                <img src="{{ asset('images/logo-muni-2020.png')}}" class="img-responsive center-block" align="center">
                <h1 class="text-center">Bienvenido al sistema</h1>
            </div>
        </section>
@endsection
