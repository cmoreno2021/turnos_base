@extends('layouts.admin')

@section('titulo','Listado de fechas deshabilitadas')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de fechas deshabilitadas</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2" align="left">
            <a href="{{ URL::action('FechasDeshabilitadasController@create') }}" class="btn btn-sm btn-success btn-lg btn-block" title="Nueva fecha deshabilitada"><h4>Nueva fecha deshabilitada</h4></a>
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
                        @foreach ($fechasDeshabilitadas as $value)
                            <tr>
                                <td data-sort="{{ $value->fechaHora }}">{{ date('d-m-Y H:i', strtotime($value->fechaHora)) }}</td>
                                <td>{{ $value->descripcion }}</td>
                                <td>{{ $value->created_at }}</td>
                                <td align="center">
                                    <form method="POST" action="{{ URL::action('FechasDeshabilitadasController@destroy', $value) }}">
                                        @method('DELETE')
                                        @csrf
                                            <a class="btn btn-warning glyphicon glyphicon-pencil" href="{{URL::action('FechasDeshabilitadasController@edit',$value)}}" title="Editar"></a>
                                            <button class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar la fecha deshabilitada?');" title="Eliminar"></button>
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
