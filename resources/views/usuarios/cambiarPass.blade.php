@extends('layouts.admin')    
@section('titulo','Cambiar contraseña')

@section('contenido')
<div class="col-lg-12">
    <div class="row">
        @include('compartido.errores')
        @include('compartido.mensajes')
        <form action="{{ URL::action('UsuariosController@storeCambiarPass') }}" method="post">
                @csrf
                <fieldset><legend>Antigua</legend>
                    <div class="row">
                        <div class="col-md-6 form-group col-md-offset-3">
                            <label for="passOld">Contraseña</label><br/>
                            <input type="password" class="form-control" id="passOld" name="passOld" value="{{old('passOld')}}" required/>
                        </div> 
                    </div>
                    <legend>Nueva</legend>
                    <div class="row">
                        <div class="col-md-6 form-group col-md-offset-3">
                            <label for="pass">Nueva contraseña</label><br/>
                            <input type="password" oninput="comprobarPass()" class="form-control" id="pass" name="pass" value="{{old('pass')}}" required/>
                        </div> 
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group col-md-offset-3" id="div_usuario">
                            <label for="passRepeat">Repetir contraseña</label><br/>
                            <input type="password" oninput="comprobarPass()" class="form-control" id="passRepeat" name="passRepeat" value="{{old('passRepeat')}}" required/>
                            <span class="help-block" id="error" style="display: none">Contraseñas no coinciden</span>
                            <br/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group col-md-offset-3">
                            <button class="btn btn-success btn-lg btn-block" id="cambiar_pass_boton">Cambiar Contraseña</button>
                        </div>
                        <div class="col-md-3 form-group">
                            <a href="{{ route('login_home') }}" class="btn btn-danger btn-lg btn-block">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>            
    </div>
</div>
@endsection

@section('js')
<script> 
    function comprobarPass(){
        if($('#passRepeat').val()!= "" && $('#pass').val()!= ""){
            if($('#passRepeat').val() != $('#pass').val()){
                $('#div_usuario').attr('class', 'col-md-6 form-group col-md-offset-3 has-error');
                $('#error').show();
                $("#cambiar_pass_boton").prop( "disabled", true );
            }
            else{
                $('#div_usuario').attr('class', 'col-md-6 form-group col-md-offset-3');
                $('#error').hide();
                $("#cambiar_pass_boton").prop( "disabled", false );
            }
        }
        else{
            $('#div_usuario').attr('class', 'col-md-6 form-group col-md-offset-3');
            $('#error').hide();
            $("#cambiar_pass_boton").prop( "disabled", false );
        }
    };
    </script>
@endsection