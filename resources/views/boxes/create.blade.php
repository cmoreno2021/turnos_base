@extends('layouts.admin')    
@section('titulo','Crear Box')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Crear Box</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')
            <form action="{{ URL::action('BoxesController@store') }}" method="post">
                @csrf
                <fieldset>
                    <div class="row">
                        <div class="col-md-4 form-group col-md-offset-2">
                            <label for="nombre">Nombre</label><br/>
                            <input type="text" class="form-control" id="nombre" max="250" name="nombre" value="{{old('nombre')}}" required/>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="usuario">Usuarios</label><br/>
                            <select class="form-control" multiple id="usuarios" name="usuarios[]" required>
                                @foreach ($usuarios as $usuario)
                                    <option value="{{ $usuario->id_usuario }}" {{ (collect(old('usuarios'))->contains($usuario->id_usuario) ) ? 'selected':'' }}>{{ $usuario->usuario }} / {{ $usuario->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-md-offset-2 form-group">
                            <label for="hora_inicio">hora_inicio</label><br/>
                            <input type="time" value="{{old('hora_inicio')}}" class="form-control" name="hora_inicio" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="hora_fin">hora_fin</label><br/>
                            <input type="time" value="{{old('hora_fin')}}" class="form-control" name="hora_fin" required>
                        </div> 
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-md-offset-2 form-group">
                            <label for="intervalo">intervalo</label><br/>
                            <input type="number" step="1" min="1" value="{{old('intervalo')}}" class="form-control" name="intervalo" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="dias_atencion">dias_atencion</label><br/>
                            <select multiple class="form-control select2" name="dias_atencion[]" id="dias_atencion" required>
                                <option></option>
                                @foreach(config('globales.array_dias') as $key => $dia)
                                <option value="{{$key}}" {{collect( old('dias_atencion') )->contains($key) ? 'selected' : ''}}>{{$dia}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-md-offset-2 form-group">
                            <label for="tramites">Tramites</label><br/>
                            <select multiple class="form-control select2" name="tramites[]" id="tramites">
                                <option></option>
                                @foreach($tramites as $tramite)
                                <option value="{{$tramite->id_tramite}}" {{collect( old('tramites') )->contains($tramite->id_tramite) ? 'selected' : ''}} title="{{$tramite->descripcion}}">{{$tramite->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="solicitar_hoy">Solicitar turno para hoy</label><br/>
                            <select class="form-control select2" name="solicitar_hoy" id="solicitar_hoy">
                                <option></option>
                                <option value="1" {{old('solicitar_hoy') == 1 ? 'selected' : ''}}>Si</option>
                                <option value="0" {{old('solicitar_hoy') == 0 ? 'selected' : ''}}>No</option>
                            </select>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block">Crear Box</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('BoxesController@index') }}" class="btn btn-danger btn-lg btn-block">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>        
        </div>
    </div>
@endsection

@push('scripts')
<script>

$('#usuarios').select2({
placeholder: "Usuarios"
});

$('#dias_atencion').select2({
placeholder: "Dias de atención"
});

$('#tramites').select2({
placeholder: "Trámites"
});

$('#solicitar_hoy').select2({
placeholder: "Seleccionar"
});

</script>
@endpush