@extends('layouts.admin')

@section('titulo','Listado de boxes')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de boxes</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2" align="left">
            <a href="{{ URL::action('BoxesController@create') }}" class="btn btn-sm btn-success btn-lg btn-block" title="Nuevo box"><h4>Nuevo box</h4></a>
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
                                <th>Usuario</th>
                                <th>Tramites</th>
                                <th>Horario</th>
                                <th>Intervalo</th>
                                <th>Dias de atencion</th>
                                <th>Solicitar turno para hoy</th>
                                <th>Fecha Creacion</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($boxes as $value)
                            <tr>
                                <td>{{ $value->nombre }}</td>
                                <td>
                                    @foreach( $value->usuarios as $val )
                                        <li>{{ $val->usuario." ".$val->nombre }}</li>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach( $value->tramites as $val )
                                        <li title="{{ $val->descripcion }}">{{ $val->nombre }}</li>
                                    @endforeach
                                </td>
                                <td>{{ date('H:i', strtotime($value->hora_inicio)) }} - {{ date('H:i', strtotime($value->hora_fin)) }}</td>
                                <td>{{ $value->intervalo }}</td>
                                <td>
                                    @if($value->dias_atencion)
                                    <ul>
                                    @foreach( explode(',', $value->dias_atencion) as $val )
                                        <li>{{config('globales.array_dias')[$val]}}</li>
                                    @endforeach
                                    </ul>
                                    @endif
                                </td>
                                <td>{{ $value->solicitar_hoy ? 'Si' : 'No' }}</td>
                                <td>{{ $value->created_at }}</td>
                                <td align="center">
                                    <form method="POST" action="{{ URL::action('BoxesController@destroy', $value) }}">
                                        @method('DELETE')
                                        @csrf
                                        @if(!$value->deleted_at)
                                        <a class="btn btn-warning glyphicon glyphicon-pencil" href="{{URL::action('BoxesController@edit',$value)}}" title="Editar"></a>
                                            <button class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar el box?');" title="Eliminar"></button>
                                        @else
                                        <button class="btn btn-success" title="Activar" onclick="return confirm('¿Está seguro de activar el box?');"><i class="glyphicon glyphicon-ok"></i></button>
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
