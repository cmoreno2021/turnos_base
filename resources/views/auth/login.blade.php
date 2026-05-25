@extends('layouts.layout-nomenu')
@section('contenido')
<div class="row">
    <div class="col-md-8 col-md-offset-2" align="center">
        <br>
        <img src="{{ asset('images/logo-muni-2020.png')}}" class="img-responsive img-icons center-block">
    </div>
</div>

<div class="row">
    <div class="col-md-8 col-md-offset-2" align="center">
        <h3 class="text-center">Programa de Asistencia Social</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-md-offset-4" align="center">
            <legend>Iniciar sesi&oacuten</legend>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <label for="usuario">Usuario</label>
                        <input id="usuario" type="text" class="form-control" name="usuario" value="{{ old('usuario') }}" required autofocus>
                        @if ($errors->has('usuario'))
                            <span class="text-danger">
                                <strong>{{ $errors->first('usuario') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="password">Contrase&ntilde;a</label>
                        <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password">

                        @if ($errors->has('password'))
                            <span class="text-danger">
                                <strong>{{ $errors->first('password') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-4 col-md-offset-4">
                        <button type="submit" class="btn btn-primary btn-lg btn-block">Acceder</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
