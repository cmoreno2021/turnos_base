@extends('layouts.admin')    
@section('titulo','Editar Feriado')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Editar Feriado</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')
            <form action="{{ URL::action('FeriadosController@update', $feriado) }}" method="post">
                @csrf
                @method('PUT')
                <fieldset>
                    <div class="row">
                        <div class="col-md-4 col-md-offset-2 form-group">
                            <label for="fecha">Fecha</label><br/>
                            <input type="date" class="form-control" id="fecha" name="fecha" value="{{old('fecha', $feriado->fecha)}}" required/>
                        </div> 
                        <div class="col-md-4 form-group">
                            <label for="descripcion">Descripcion</label><br/>
                            <input type="text" class="form-control" id="descripcion" max="500" name="descripcion" value="{{old('descripcion', $feriado->descripcion)}}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block">Editar Feriado</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('FeriadosController@index') }}" class="btn btn-danger btn-lg btn-block">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>        
        </div>
    </div>
@endsection