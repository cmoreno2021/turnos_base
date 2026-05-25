@extends('layouts.layout-nomenu')
@section('contenido')
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <legend>Solicitar turno para <b>{{$organismo->nombre}}</b></legend>
    </div>
</div>
<br>

@include('mensajes_form', ['posicion' => 'principio'])

<form action="{{action('SolicitarTurnoController@procesar', $organismo->slug)}}" autocomplete="off" method="POST">
    @csrf
    @include('compartido.errores')
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="form-group">
                <label for="dni"><span class="text-danger">*</span>Numero de documento</label>
                <input type="number" class="form-control" oninput="max_length(this, 8);" id="dni" name="dni" value="{{old('dni')}}" max="99999999" placeholder="Ingrese DNI (solo números)" required>
            </div>
        </div>
    </div>
    @include('mensajes_form', ['posicion' => 'dni'])

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="form-group">
                <label for="apellido"><span class="text-danger">*</span>Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido" value="{{old('apellido')}}" maxlength="250" placeholder="Ingrese Apellido" required>
            </div>
        </div>
    </div>
    @include('mensajes_form', ['posicion' => 'apellido'])

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="form-group">
                <label for="nombre"><span class="text-danger">*</span>Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="{{old('nombre')}}" maxlength="250" placeholder="Ingrese Nombre" required>
            </div>
        </div>
    </div>
    @include('mensajes_form', ['posicion' => 'nombre'])

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="form-group">
                <label for="mail"><span class="text-danger">*</span>Email</label>
                <input type="mail" class="form-control" id="mail" name="mail" value="{{old('mail')}}" placeholder="Ingrese Mail. ej: ejemplo@correo.com" required>
            </div>
        </div>
    </div>
    @include('mensajes_form', ['posicion' => 'email'])

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="form-group">
                <label for="mail2"><span class="text-danger">*</span>Telefono</label>
                <input type="number" class="form-control" oninput="max_length(this, 10);" id="telefono" name="telefono" value="{{old('telefono')}}" placeholder="Ingrese telefono sin 0 ni 15. Ej: 3834122334" required>
            </div>
        </div>
    </div>
    @include('mensajes_form', ['posicion' => 'telefono'])

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="form-group">
                <label><span class="text-danger">*</span>Tramite</label>
                <select class="form-control select2" name="tramite" id="tramite">
                    <option></option>
                    @foreach($tramites as $tramite)
                    <option value="{{$tramite->id_tramite}}">{{$tramite->nombre}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    @include('mensajes_form', ['posicion' => 'tramite'])

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <label><span class="text-danger">*</span>Fecha del turno </label><small> (Debes seleccionar primero un tramite)</small>
            <input type="hidden" id="fecha_turno" name="fecha">
        </div>
    </div>
    <div class="row">
        <div class="col-md-2 col-md-offset-5" style="border: 1px solid #C4C4C4;">
            <div id="fecha"></div>
        </div>
    </div>
    @include('mensajes_form', ['posicion' => 'fecha_turno'])

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="form-group">
                <label><span class="text-danger">*</span>Hora del turno </label><small> (Debes seleccionar antes una fecha)</small>
                <select class="form-control select2" name="hora" id="hora" required>
                    <option></option>
                </select>
            </div>
        </div>
    </div>
    @include('mensajes_form', ['posicion' => 'hora_turno'])

    @include('mensajes_form', ['posicion' => 'final'])

    <div class="row">
        <div class="col-md-2 col-md-offset-5">
            <button id="boton_finalizar" class="btn btn-primary btn-block">Confirmar</button>
        </div>
    </div>

    


</form>

@endsection

@push('scripts')
<script src="{{asset('plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{asset('plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js')}}"></script>
<script>

    function max_length(element, cantidad){
        if( $(element).val().length > cantidad ){
            $(element).val( $(element).val().substring(0,cantidad) )
        }
    }

    dias_atencion = [];
    turnos_mismo_dia_tramite = false;
    feriados = {!! $feriados->pluck('fecha') !!};
    $('.select2').select2({
        placeholder: "Seleccionar"
    });

    let _30dias = new Date().setDate(new Date().getDate()+30)

    $('#fecha').datepicker({
        language: "es",
        startDate: new Date(),
        endDate: new Date(_30dias),
        beforeShowDay: function(date){
            fecha = date.getFullYear()+"-"+(date.getMonth()+1+'').padStart(2,'0')+"-"+(date.getDate()+'').padStart(2,'0')
            let dia = date.getDay()+'';

            let m = date.getMonth();
            let d = date.getDate();
            let y = date.getFullYear();

            let hoy = new Date();

            if(dia == '0'){
                //Esto es porque para php el domingo es 7 pero para javascript es 0
                dia = '7'
            }
            if (feriados.includes(fecha)){
                return false
            }

            if(!turnos_mismo_dia_tramite && m == hoy.getMonth() && d == hoy.getDate() && y == hoy.getFullYear()){
                return false
            }

            if (dias_atencion.includes(dia)) {
                return true
            } else {
                return false
            }
        },
    });

    $('#tramite').on('select2:select', function(){
        dias_atencion = [];
        $('#fecha').datepicker('setDate', null);
        $("#hora").empty().append('<option></option>');
        let tramite = $('#tramite').val();
        if(tramite){
            $.ajax({
                type: "get",
                url: "{{url('json/dias')}}/"+tramite+'/{{encrypt($organismo->id_organismo)}}/',
                retries: 1,
                async: true,
                success: function( respuesta ){
                    if(respuesta) {
                        dias_atencion = respuesta['dias_atencion'];
                        turnos_mismo_dia_tramite = respuesta['mismo_dia']
                    }
                },
                error : function(xhr, textStatus, errorThrown ) {
                    if(this.retries > 0){
                        this.retries--;
                        setTimeout(() => {  $.ajax(this); }, 500)
                    }
                    return;
                },
            }).done(function(){
                $('#fecha').datepicker('setDate', null);
            })
        }
    })

    $('#fecha').datepicker().on('changeDate', function(){
        
        let fecha = $('#fecha').datepicker('getDate');
        let tramite = $('#tramite').val();
        if(fecha && tramite){
            fecha = fecha.getFullYear()+"-"+(fecha.getMonth()+1+'').padStart(2,'0')+"-"+(fecha.getDate()+'').padStart(2,'0')
            $('#fecha_turno').val(fecha)
            $("#hora").empty();

            $.ajax({
                type: "get",
                url: "{{url('json/horarios')}}/"+fecha+'/{{encrypt($organismo->id_organismo)}}/'+tramite,
                retries: 1,
                success: function( respuesta ){
                    if(respuesta) {
                        $("#hora").append('<option></option>');
                        respuesta.forEach((elemento)=>{
                            $("#hora").append('<option value="'+elemento+'">'+elemento+'</option>');
                        })
                        $('#hora').removeAttr('disabled');
                    }
                },
                error : function(xhr, textStatus, errorThrown ) {
                    if(this.retries > 0){
                        this.retries--;
                        setTimeout(() => {  $.ajax(this); }, 500)
                    }
                    return;
                }
            });
        }
    })
</script>
@endpush