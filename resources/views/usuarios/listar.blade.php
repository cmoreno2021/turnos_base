@extends('layouts.admin')

@section('titulo','Listado de usuarios')

@section('contenido')

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de usuarios</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2" align="left">
            <a href="{{ URL::action('UsuariosController@create') }}" class="btn btn-sm btn-success  btn-lg btn-block" title="Nuevo usuario"><h4>Nuevo usuario</h4></a>
        </div>
    </div>
  </br>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.mensajes')
            <div class="table-responsive">
                <table id="example" class="display table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Nombre</th>
                                <th>Fecha_alta</th>
                                <th>Roles</th>
                                <th>Organismo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->usuario }}</td>
                                <td>{{ $usuario->nombre }}</td>
                                <td>{{ $usuario->created_at }}</td>
                                <td>
                                    @foreach($usuario->roles as $rol)
                                    <a href="{{URL::action('RolesController@edit', $rol->id)}}">[{{$rol->name}}]</a>
                                    <br>
                                    @endforeach
                                </td>
                                <td>{{ $usuario->organismo->nombre }}</td>
                                <td align="center" style="vertical-align:middle">
                                    @if(empty($usuario->deleted_at))
                                    <span style="font-size: 1em;" class="label label-info">Activo</span>
                                    @else
                                    <span style="font-size: 1em;" class="label label-warning">Inactivo</span>
                                    @endif
                                </td>
                                <td align="center">
                                    <form method="POST" action="{{ URL::action('UsuariosController@destroy', $usuario->id_usuario) }}">
                                        @method('DELETE')
                                        @csrf
                                    @if(empty($usuario->deleted_at))
                                        <a class="btn btn-warning glyphicon glyphicon-pencil" href="{{URL::action('UsuariosController@edit',$usuario->id_usuario)}}" title="Editar"></a>
                                        <button class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar el usuario?');" title="Eliminar"></button>
                                        <a class="btn btn-danger glyphicon glyphicon-refresh" onclick="return confirm('¿Está seguro de resetear la contraseña del usuario?');" href="{{URL::action('UsuariosController@resetPass',$usuario->id_usuario)}}" title="Resetear contraseña"></a>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-success glyphicon glyphicon-refresh" onclick="return confirm('¿Está seguro de activar el usuario?');" title="Activar"></button>
                                    @endif
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
<script>
$('#example').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
     });
</script>
@endpush
