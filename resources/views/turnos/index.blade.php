@extends('layouts.admin')

@section('titulo','Listado de turnos del dia')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Listado de turnos del dia</legend>
        </div>
    </div>
  </br>

  <div class="row">
    <div class="col-md-12">
        <h4>Filtros</h4>
    </div>
  </div>
  <div class="row" id="filtros"></div>
  <br>

    <div class="row mt-3">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.mensajes')
            <div class="table-responsive">
                <table id="example" class="display table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Box</th>
                                <th>Tramite</th>
                                <th>Fecha y Hora</th>
                                <th>DNI</th>
                                <th>Apellido y nombre</th>
                                <th>E-mail</th>
                                <th>Telefono</th>
                                <th>Atendido</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $boxes_usuario = Auth::user()->boxes->pluck('id_box') @endphp
                        @foreach ($turnos as $value)
                            <tr>
                                <td>{{ $value->box->nombre }}</td>
                                <td>{{ $value->tramite->nombre }}</td>
                                <td data-sort="{{ $value->fechaHora }}">{{ date('d-m-Y H:i', strtotime($value->fechaHora)) }}</td>
                                <td>{{ $value->dni }}</td>
                                <td>{{ $value->apellido }}, {{ $value->nombre }}</td>
                                <td>{{ $value->email }}</td>
                                <td>{{ $value->telefono }}</td>
                                <td data-sort="{{$value->atendido}}">{{ $value->atendido ? date('d-m-Y H:i:s', strtotime($value->atendido)) : ''}}</td>
                                <td align="center">
                                    @if(!$value->atendido && $boxes_usuario->contains($value->id_box))
                                    <a class="btn btn-success glyphicon glyphicon-ok" onclick="return confirm('¿Está seguro de marcar como atendido el turno?');" href="{{URL::action('TurnosController@marcar_turno_atendido',$value)}}" title="Marcar turno como atendido"></a>
                                    @endif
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
        initComplete: function () {
            this.api()
                .columns()
                .every(function (index) {
                    var column = this;
                    if(index == 0 || index == 1){
                        var div = $('<div class="col-md-6"><label>'+column.header().innerHTML+'</label></div>')

                        var select = $('<select class="form-control"><option value=""></option></select>')
                            .appendTo(div)
                            .on('change', function () {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
     
                                column.search(val ? '^' + val + '$' : '', true, false).draw();
                            });

                        div.appendTo($('#filtros'))
     
                        column
                            .data()
                            .unique()
                            .sort()
                            .each(function (d, j) {
                                select.append('<option value="' + d + '">' + d + '</option>');
                            });
                    }
                });
        },
     });
</script>
@endpush
