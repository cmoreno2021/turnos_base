@extends('layouts.admin')

@section('titulo','Listado de parametros generales')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de parametros generales</legend>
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
                                <th>Parametro</th>
                                <th>Descripción</th>
                                <th>Valor</th>
                                <th>Ultima edicion</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($parametros as $value)
                            <tr>
                                <td>{{ $value->slug }}</td>
                                <td>{{ $value->descripcion }}</td>
                                <td>
                                    @switch($value->slug)
    
                                    @case('mensajes')
                                        @if(count(json_decode($value->valor)))
                                        Hay mensajes cargados
                                        @else
                                        Sin mensajes
                                        @endif
                                    @break

    
                                    @default
                                    {{$value->valor}}
                                    @endswitch
                                </td>
                                <td>{{ $value->updated_at }}</td>
                                <td><a class="btn btn-warning glyphicon glyphicon-pencil" href="{{URL::action('ParametrosGeneralesController@edit',$value->id_parametro_general )}}" title="Editar"></a></td>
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
