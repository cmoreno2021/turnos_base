@extends('layouts.admin')
@section('titulo','Crear usuario')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Crear usuario</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')
            <form action="{{ URL::action('UsuariosController@store') }}" method="post">
                @csrf
                <fieldset><legend>Datos básicos</legend>
                    <div class="row">
                        <div class="col-md-4 form-group col-md-offset-2">
                            <label for="nombre">Nombre y apellido</label><br/>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{old('nombre')}}" required/>
                        </div>
                        <div class="col-md-4 form-group" id="div_usuario">
                            <label for="usuario">Usuario</label>
                            <br/>
                            <input type="text" class="form-control" id="usuario" name="usuario" value="{{old('usuario')}}" oninput="comprobarUser()" required/>
                            <span class="help-block" id="disponible" style="display: none">USUARIO NO DISPONIBLE</span>
                            <span class="help-block" id="noDisponible" style="display: none">USUARIO DISPONIBLE</span>
                            <br/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group col-md-offset-2">
                            <label for="organismo">Organismo</label><br/>
                            <select class="form-control" id="organismo" name="organismo" required>
                                @foreach ($organismos as $organismo)
                                    <option value=""></option>
                                    <option value="{{ $organismo->id_organismo }}" {{ (old('organismo') == $organismo->id_organismo) ? 'selected':'' }}>{{ $organismo->nombre }} / {{ $organismo->descripcion }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block" id="crear_usuario_boton">Crear usuario</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('UsuariosController@index') }}" class="btn btn-danger btn-lg btn-block">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function comprobarUser(){
        if($('#usuario').val()!= ""){
            $.ajax({
                type: "get",
                url: "/interno/usuarios/comprobarUsuario/"+$('#usuario').val(),
                success: function( respuesta ){
                  if(respuesta == 'false'){
                    $('#div_usuario').attr('class', 'col-md-4 form-group has-success');
                    $('#disponible').hide();
                    $('#noDisponible').show();
                    $("#crear_usuario_boton").prop( "disabled", false );
                    }
                  else{
                    $('#div_usuario').attr('class', 'col-md-4 form-group has-error');
                    $('#disponible').show();
                    $('#noDisponible').hide();
                    $("#crear_usuario_boton").prop( "disabled", true );
                    }
                }
            });
        }
        else{
            $('#div_usuario').attr('class', 'col-md-4 form-group');
            $('#disponible').hide();
            $('#noDisponible').hide();
            $("#crear_usuario_boton").prop( "disabled", false );
        }
    };


        $('#organismo').select2({
        placeholder: "Organismo"
        });
    </script>
@endpush
