@extends('layouts.admin')

@section('titulo','Listado de feriados')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de feriados</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2" align="left">
            <a href="{{ URL::action('FeriadosController@create') }}" class="btn btn-sm btn-success btn-lg btn-block" title="Nuevo feriado"><h4>Nuevo feriado</h4></a>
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
                                <th>Fecha</th>
                                <th>Descripcion</th>
                                <th>Fecha Creacion</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($feriados as $value)
                            <tr>
                                <td data-sort="{{ $value->fecha }}">{{ date('d-m-Y', strtotime($value->fecha)) }}</td>
                                <td>{{ $value->descripcion }}</td>
                                <td>{{ $value->created_at }}</td>
                                <td align="center">
                                    <form method="POST" action="{{ URL::action('FeriadosController@destroy', $value) }}">
                                        @method('DELETE')
                                        @csrf
                                            <a class="btn btn-warning glyphicon glyphicon-pencil" href="{{URL::action('FeriadosController@edit',$value)}}" title="Editar"></a>
                                            <button class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar el feriado?');" title="Eliminar"></button>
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
