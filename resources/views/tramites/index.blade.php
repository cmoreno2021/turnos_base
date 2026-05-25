@extends('layouts.admin')

@section('titulo','Listado de tramites')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de tramites</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2" align="left">
            <a href="{{ URL::action('TramitesController@create') }}" class="btn btn-sm btn-success btn-lg btn-block" title="Nuevo tramite"><h4>Nuevo tramite</h4></a>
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
                                <th>Descripcion</th>
                                <th>Fecha Creacion</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($tramites as $value)
                            <tr>
                                <td>{{ $value->nombre }}</td>
                                <td>{{ $value->descripcion }}</td>
                                <td>{{ $value->created_at }}</td>
                                <td align="center">
                                    <form method="POST" action="{{ URL::action('TramitesController@destroy', $value) }}">
                                        @method('DELETE')
                                        @csrf
                                            <a class="btn btn-warning glyphicon glyphicon-pencil" href="{{URL::action('TramitesController@edit',$value)}}" title="Editar"></a>
                                            <button class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar el tramite?');" title="Eliminar"></button>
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
