@extends('layouts.admin')

@section('titulo','Listado de roles')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de roles</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2" align="left">
            <a href="{{ URL::action('RolesController@create') }}" class="btn btn-sm btn-success btn-lg btn-block" title="Nuevo rol"><h4>Nuevo rol</h4></a>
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
                                <th>Nombre</th>
                                <th>Slug</th>
                                <th>Fecha Creacion</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($roles as $rol)
                            <tr>
                                <td>{{ $rol->name }}</td>
                                <td>{{ $rol->slug }}</td>
                                <td>{{ $rol->created_at }}</td>
                                <td align="center">
                                    <form method="POST" action="{{ URL::action('RolesController@destroy', $rol->id) }}">
                                        @method('DELETE')
                                        @csrf
                                            <a class="btn btn-warning glyphicon glyphicon-pencil" href="{{URL::action('RolesController@edit',$rol->id)}}" title="Editar"></a>
                                            <button class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar el rol?');" title="Eliminar"></button>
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
