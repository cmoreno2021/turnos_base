@extends('layouts.admin')    
@section('titulo','Crear Tramite')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Crear Tramite</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')
            <form action="{{ URL::action('TramitesController@store') }}" method="post">
                @csrf
                <fieldset>
                    <div class="row">
                        <div class="col-md-4 col-md-offset-2 form-group">
                            <label for="nombre">Nombre</label><br/>
                            <input type="text" class="form-control" id="nombre" max="250" name="nombre" value="{{old('nombre')}}" required/>
                        </div> 
                        <div class="col-md-4 form-group">
                            <label for="descripcion">Descripcion</label><br/>
                            <input type="text" class="form-control" id="descripcion" max="500" name="descripcion" value="{{old('descripcion')}}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block">Crear Tramite</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('TramitesController@index') }}" class="btn btn-danger btn-lg btn-block">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>        
        </div>
    </div>
@endsection