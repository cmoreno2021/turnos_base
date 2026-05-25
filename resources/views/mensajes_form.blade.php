@foreach($mensajes->where('posicion', $posicion) as $mensaje)
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="alert {{$mensaje->color}}">
            {!!$mensaje->mensaje!!}
        </div>
    </div>
</div>
<br>
@endforeach