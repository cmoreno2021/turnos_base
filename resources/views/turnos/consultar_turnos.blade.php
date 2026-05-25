@extends('layouts.admin')

@section('titulo','Listado de turnos')

@section('contenido')
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <legend>Listado de turnos</legend>
    </div>
</div>
</br>
<form>
    <div class="row">
        <div class="col-md-3">
            <label>Fecha Desde</label>
            <input type="date" class="form-control" id="fecha_desde" required>
        </div>
        <div class="col-md-3">
            <label>Fecha Hasta</label>
            <input type="date" class="form-control" id="fecha_hasta">
        </div>
        <div class="col-md-2">
            <br>
            <button class="btn btn-primary btn-block">Buscar</button>
        </div>
    </div>
</form>
    <br>

    <div class="row">
        <div class="col-md-12">
            <h4>Filtros</h4>
        </div>
      </div>
      <div class="row" id="filtros"></div>
    <br>

    <div class="row">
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
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection


@push('scripts')
<script>
    var tabla = $('#example').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
     });


     $('form').on('submit',function(e){
        e.preventDefault();
        $('#div_cargando').show();
        $('#div_tabla').hide();
        $('#alert_resumen').empty();
        let fecha_desde = $('#fecha_desde').val()
        let fecha_hasta = $('#fecha_hasta').val()
        if(fecha_desde){
            $.ajax({
                type: "GET",
                url: "{{url('interno/json/turno/consultar_turnos/')}}/"+fecha_desde+"/"+fecha_hasta,
                retries: 2,
                success : function(resultado) {
                    console.log(resultado)
                    tabla.destroy();
                    tabla = $('#example').DataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: [ 0, 1, 2, 3, 4, 5, 6, 7 ]
                                }
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: [ 0, 1, 2, 3, 4, 5, 6, 7 ]
                                }
                            },
                        ],
                        data: resultado,
                        columns: [
                            {"data" : "box.nombre" },
                            {"data" : "tramite.nombre" },
                            {"data" : "fechaHora" },
                            {"data" : "dni" },
                            {"data" : function (data, type, dataToSet){
                                    return data.apellido+', '+data.nombre;
                                }
                            },
                            {"data" : "email" },
                            {"data" : "telefono" },
                            {"data" : function (data, type, dataToSet){
                                    if(!data.atendido)
                                        return ''
                                    return data.atendido
                                }
                            },
                        ],

                        initComplete: function () {
                            $('#filtros').empty();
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
                },
                error : function(xhr, textStatus, errorThrown ) {
                    if(this.retries > 0){
                        this.retries--;
                        setTimeout(() => {  $.ajax(this); }, 500)
                    }
                    else{
                        $('#div_cargando').hide();
                        alert('Ha ocurrido un error al mostar los datos. Por favor contactar con el administrador')
                    }
                },
            })
        }
    })
</script>
@endpush
