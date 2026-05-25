@extends('layouts.admin')    
@section('titulo','Editar Parametros')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Editar Parametros<legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')

            @if($parametro->slug == 'mensajes')
                <form action="#!" onsubmit="agregarMensaje()">
                    <div class="row">
                        <div class="col-md-4 col-md-offset-4 form-group">
                            <label for="{{$parametro->slug}}">{{$parametro->slug}} <i class="fa fa-info-circle" title="{{$parametro->descripcion}}"></i></label><br/>
                        </div>
                    </div>
                    <legend></legend>
                    <div class="row">
                        <div class="col-md-6 col-md-offset-3 form-group">
                            <label>Posicion</label>
                            <select class="form-control select2" name="posicion" id="posicion" required>
                                <option></option>
                                @foreach(config('globales.posiciones_mensajes') as $posicion)
                                <option value="{{$posicion}}">{{$posicion}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-md-offset-3 form-group">
                            <label>Color</label>
                            <select class="form-control select2" name="color" id="color" required>
                                <option></option>
                                @foreach(config('globales.alerts') as $key => $value)
                                <option value="{{$key}}">{{$value}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-md-offset-3 form-group">
                            <label for="mensaje">Mensaje</label><br/>
                            <textarea id="mensaje" name="mensaje" required></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-5">
                            <button class="btn btn-success btn-lg btn-block">Agregar</button>
                        </div>
                    </div>
                </form>
            @endif

            <form action="{{ URL::action('ParametrosGeneralesController@store', $parametro->id_parametro_general) }}" method="post">
                @csrf
                <fieldset>
                    @if($parametro->slug == 'turnos_semanales_dni')
                    <div class="row">
                        <div class="col-md-4 col-md-offset-4 form-group">
                            <label for="turnos_semanales_dni">turnos_semanales_dni <i class="fa fa-info-circle" title="{{$parametro->descripcion}}"></i></label><br/>
                            <input type="number" step="1" min="1" value="{{old('turnos_semanales_dni', $parametro->valor)}}" class="form-control" name="turnos_semanales_dni" required>
                        </div> 
                    </div>
                    @endif

                    @if($parametro->slug == 'mensajes')
                    <div class="row">
                        <div class="col-md-10 col-md-offset-1 form-group">
                            <div class="table-responsive">
                                <table id="tabla_mensajes" class="display table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Posicion</th>
                                                <th>Valor</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach (json_decode($parametro->valor) as $val)
                                            <tr>
                                                <input type="hidden" name="posicion[]" value="{{$val->posicion}}">
                                                <input type="hidden" name="color[]" value="{{$val->color}}">
                                                <input type="hidden" name="mensaje[]" value="{{$val->mensaje}}">
                                                <td>{{$val->posicion}}</td>
                                                <td>
                                                    <div class="alert {{$val->color}}">{!!$val->mensaje!!}</div>
                                                </td>
                                                <td><button type="button" class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar el elemento?') && quitar(this);" title="Eliminar"></button></td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block">Editar Parametro</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('ParametrosGeneralesController@index') }}" class="btn btn-danger btn-lg btn-block">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>        
        </div>
    </div>
@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>

$('.select2').select2({
placeholder: "Seleccionar"
});

function quitar(elemento){
   $(elemento).parent().parent().remove();
}

function agregarMensaje(){
    event.preventDefault();
    let posicion = $('#posicion').val();
    let color = $('#color').val();
    let mensaje = $('#mensaje').val();
    if( posicion && color && mensaje){
        let elemento_nuevo = `
            <tr>
                <input type="hidden" name="posicion[]" value="${posicion}">
                <input type="hidden" name="color[]" value="${color}">
                <input type="hidden" name="mensaje[]" value='${mensaje}'>
                <td>${posicion}</td>
                <td>
                    <div class="alert ${color}">${mensaje}</div>
                </td>
                <td><button type="button" class="btn btn-danger glyphicon glyphicon-remove" onclick="return confirm('¿Está seguro de eliminar el elemento?') && quitar(this);" title="Eliminar"></button></td>
            </tr>
        `
        $('#tabla_mensajes tbody').append(elemento_nuevo)
        $('#posicion').val('').change();
        $('#color').val('').change();
        $('#mensaje').summernote('reset');
    }
}

$('#mensaje').summernote({
    disableDragAndDrop:true,
    toolbar: [
        // [groupName, [list of button]]
        ['style', ['bold', 'italic', 'underline', 'clear']],
        ['font', ['strikethrough', 'superscript', 'subscript']],
        ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['height', ['height']],
        ['view', ['codeview']],
    ],
    height: 200
});

$("#mensaje").on('summernote.blur.codeview', function() {
    $("#mensaje").val($("#mensaje").summernote('code'));
});

</script>
@endpush