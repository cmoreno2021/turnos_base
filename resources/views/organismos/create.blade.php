@extends('layouts.admin')    
@section('titulo','Crear Organismo')

@section('contenido')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <legend>Crear Organismo</legend>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            @include('compartido.errores')
            <form action="{{ URL::action('OrganismosController@store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <fieldset>
                    <div class="row">
                        <div class="col-md-4 col-md-offset-2 form-group">
                            <label for="nombre">Nombre</label><br/>
                            <input type="text" class="form-control" id="nombre" max="250" name="nombre" value="{{old('nombre')}}" required/>
                        </div> 
                        <div class="col-md-4 form-group">
                            <label for="slug">Slug <small>Se utiliza para generar la url</small></label><br/>
                            <input type="text" class="form-control" id="slug" max="250" name="slug" value="{{old('slug')}}" required/>
                        </div> 
                        <div class="col-md-8 col-md-offset-2">
                            <label for="descripcion">Descripcion</label><br/>
                            <textarea class="form-control" id="descripcion" max="500" rows="5" name="descripcion">{{old('descripcion')}}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 col-md-offset-2 form-group">
                            <label for="logo">Logo</label><br/>
                            <input type="file" class="form-control" id="logo" name="logo" accept=".png"/>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2 form-group col-md-offset-4">
                            <button class="btn btn-success btn-lg btn-block">Crear Organismo</button>
                        </div>
                        <div class="col-md-2 form-group">
                            <a href="{{ URL::action('OrganismosController@index') }}" class="btn btn-danger btn-lg btn-block">Cancelar</a>
                        </div>
                    </div>
                </fieldset>
            </form>        
        </div>
    </div>
@endsection