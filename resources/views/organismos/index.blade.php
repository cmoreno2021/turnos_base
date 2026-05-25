@extends('layouts.admin')

@section('titulo','Listado de organismos')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de organismos</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2" align="left">
            <a href="{{ URL::action('OrganismosController@create') }}" class="btn btn-sm btn-success btn-lg btn-block" title="Nuevo organismo"><h4>Nuevo organismo</h4></a>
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
                                <th>Descripcion</th>
                                <th>URL</th>
                                <th>Logo</th>
                                <th>Fecha Creacion</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($organismos as $value)
                            <tr>
                                <td>{{ $value->nombre }}</td>
                                <td>{{ $value->slug }}</td>
                                <td>{{ $value->descripcion }}</td>
                                <td>{{ action('SolicitarTurnoController@index', $value->slug) }}</td>
                                <td>@if($value->logo) <a target="_blank" class="btn btn-info" href="{{asset('storage/'.$value->logo)}}">Logo</a> @endif</td>
                                <td>{{ $value->created_at }}</td>
                                <td align="center">
                                    <form method="POST" action="{{ URL::action('OrganismosController@destroy', $value) }}">
                                        @method('DELETE')
                                        @csrf

                                        @if(!$value->deleted_at)
                                        <a class="btn btn-warning glyphicon glyphicon-pencil" href="{{URL::action('OrganismosController@edit',$value)}}" title="Editar"></a>
                                        <button class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar el organismo?');" title="Eliminar"></button>
                                        @else
                                        <button class="btn btn-success" title="Activar" onclick="return confirm('¿Está seguro de activar el organismo?');"><i class="glyphicon glyphicon-ok"></i></button>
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
