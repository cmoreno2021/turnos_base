@extends('layouts.admin')
@section('titulo','Editar usuario')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Editar usuario {{ $usuarios->id_usuario }}</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')

            <form action="{{ URL::action('UsuariosController@update',$usuarios->id_usuario) }}" method="POST">
                @method('PUT')
                @csrf

                <fieldset><legend>Datos básicos</legend>
                    <div class="row">
                        <div class="col-md-4 form-group col-md-offset-2">
                            <label for="nombre">Nombre y apellido</label><br/>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{old('nombre',$usuarios->nombre)}}"/>
                        </div>
                        <div class="col-md-4 form-group" id="div_usuario">
                            <label for="usuario">Usuario</label>
                            <br/>
                            <input type="text" class="form-control" id="usuario" name="usuario" value="{{ $usuarios->usuario }}" readonly/>
                            <br/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group col-md-offset-2">
                            <label for="organismo">Organismo</label><br/>
                            <select class="form-control" id="organismo" name="organismo" required>
                                @foreach ($organismos as $organismo)
                                    <option value=""></option>
                                    <option value="{{ $organismo->id_organismo }}" {{ (old('organismo', $usuarios->id_organismo) == $organismo->id_organismo) ? 'selected':'' }}>{{ $organismo->nombre }} / {{ $organismo->descripcion }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block" id="crear_usuario_boton" title="Actualizar datos de usuario">Actualizar</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('UsuariosController@index') }}" class="btn btn-danger btn-lg btn-block" title="Cancelar">Cancelar</a>
                        </div>

                    </div>
                </fieldset>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$('#organismo').select2({
    placeholder: "Organismo"
    });
</script>
@endpush
