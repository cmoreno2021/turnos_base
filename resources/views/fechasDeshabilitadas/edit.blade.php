@extends('layouts.admin')    
@section('titulo','Editar Fecha Deshabilitada')

@push('styles')
<link rel="stylesheet" href="{{asset('plugins/datetimepicker/jquery.datetimepicker.css')}}">
@endpush

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Editar Fecha Deshabilitada</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')
            <form action="{{ URL::action('FechasDeshabilitadasController@update', $fechaDeshabilitada) }}" method="post">
                @csrf
                @method('PUT')
                <fieldset>
                    <div class="row">
                        <div class="col-md-4 col-md-offset-2 form-group">
                            <label for="fecha_hora">Fecha hora</label><br/>
                            <input type="text" id="datetimepicker" autocomplete="off" class="form-control" id="fecha_hora" name="fecha_hora" value="{{old('fecha_hora', $fechaDeshabilitada->fechaHora)}}" required/>
                        </div> 
                        <div class="col-md-4 form-group">
                            <label for="descripcion">Descripcion</label><br/>
                            <input type="text" class="form-control" id="descripcion" max="500" name="descripcion" value="{{old('descripcion', $fechaDeshabilitada->descripcion)}}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block">Editar Fecha Deshabilitada</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('FechasDeshabilitadasController@index') }}" class="btn btn-danger btn-lg btn-block">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>        
        </div>
    </div>
@endsection


@push('scripts')

<script src="{{asset('plugins/datetimepicker/jquery.datetimepicker.full.min.js')}}"></script>
<script>
    $("#datetimepicker").datetimepicker();
</script>
    
@endpush


