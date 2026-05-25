@extends('layouts.admin')    
@section('titulo','Editar usuario')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Editar rol</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')
            <form action="{{ URL::action('RolesController@update',$rol->id) }}" method="POST">
                @method('PUT')
                @csrf
                
                <fieldset>
                    <legend>Permisos y usuarios</legend>
                    <div class="row">
                        <div class="col-md-2 form-group">
                            <label for="todos">All-access</label><br/>
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <input type="checkbox" id="todos" name="todos" {{$rol->special==='all-access' ? 'checked' : ''}}>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-5 form-group">
                            <label for="permisos">Permisos</label><br/>
                            <select class="form-control" multiple="multiple" id="permisos" name="permisos[]" width="100%">
                                @foreach ($permisos as $permiso)
                                    <option title="{{$permiso->description}}" value="{{ $permiso->id }}"{{ (old('permisos')) ? ((collect(old('permisos'))->contains($permiso->id)) ? 'selected': '') : ($rol->permissions->contains($permiso->id) ? 'selected': '') }}>{{ $permiso->name }}</option>
                                @endforeach
                            </select>
                        </div> 
                        <div class="col-md-5 form-group">
                            <label for="permisos">Usuarios</label><br/>
                            <select class="form-control" multiple="multiple" id="usuarios" name="usuarios[]" width="100%">
                                @foreach ($usuarios as $usuario)
                                    <option value="{{ $usuario->id_usuario }}" {{ (old('usuarios')) ? ((collect(old('usuarios'))->contains($usuario->id_usuario)) ? 'selected': '') : ($rol->users->contains($usuario->id_usuario) ? 'selected': '') }}>{{ $usuario->usuario }} / {{ $usuario->nombre }}</option>
                                @endforeach
                            </select>
                        </div> 
                    </div>
                    <legend>Datos básicos</legend>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="nombre">Nombre</label><br/>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{old('nombre', $rol->name)}}" required/>
                        </div> 
                        <div class="col-md-4 form-group">
                            <label for="slug">Slug</label>
                            <br/>
                            <input type="text" class="form-control" id="usuarslugio" name="slug" value="{{old('slug', $rol->slug)}}" required/>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="descripcion">Descripcion</label><br/>
                            <input type="text" class="form-control" id="descripcion" name="descripcion" value="{{old('descripcion', $rol->description)}}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block" id="crear_usuario_boton" title="Actualizar datos de rol">Actualizar</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('RolesController@index') }}" class="btn btn-danger btn-lg btn-block" title="Cancelar">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $('#permisos').select2({
        placeholder: "Permisos"
        });
    
    $('#usuarios').select2({
    placeholder: "Usuarios"
    });
</script>
@endpush
