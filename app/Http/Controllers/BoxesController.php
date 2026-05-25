<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Boxes;
use App\Usuarios;
use App\Tramites;

class BoxesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $boxes = Boxes::withTrashed()->with('tramites', 'usuarios')->where('id_organismo', session('organismo'))->get();
        return view('boxes/index', ['boxes' => $boxes]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $usuarios = Usuarios::where('id_organismo', session('organismo'))->get();
        $tramites = Tramites::where('id_organismo', session('organismo'))->get();
        return view('boxes/create', ['usuarios' => $usuarios, 'tramites' => $tramites]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'bail|required|string|max:250',
            'usuarios' => 'bail|array|min:1|required',
            'dias_atencion' => 'bail|required|array|min:1',
            'hora_inicio' => 'bail|required|date_format:H:i|before:hora_fin',
            'hora_fin' => 'bail|required|date_format:H:i|after:hora_inicio',
            'intervalo' => 'bail|required|integer|min:1',
            'dias_atencion.*' => 'bail|required|in:1,2,3,4,5,6,7',
            'tramites' => 'bail|array|min:0',
            'solicitar_hoy' => 'bail|required|in:0,1',
        ]);
        $usuarios = Usuarios::where('id_organismo', session('organismo'))->findMany($request->input('usuarios'))->pluck('id_usuario');

        if(!$usuarios){
            return back()->withErrors('Es obligatorio seleccionar al menos un usuario');
        }

        $tramites = Tramites::where('id_organismo', session('organismo'))->findMany($request->input('tramites'))->pluck('id_tramite');

        $box = Boxes::create([
            'nombre' => $request->input('nombre'),
            'id_organismo' => session('organismo'),
            'dias_atencion' => implode(',', $request->input('dias_atencion')),
            'hora_inicio' => date('H:i', strtotime($request->input('hora_inicio'))),
            'hora_fin' => date('H:i', strtotime($request->input('hora_fin'))),
            'intervalo' => $request->input('intervalo'),
            'solicitar_hoy' => $request->input('solicitar_hoy'),
        ]);

        if($tramites){
            $box->tramites()->sync($tramites);
        }

        $box->usuarios()->sync($usuarios);
        $request->session()->flash('mensaje-success', 'El box fue creado satisfactoriamente.');
        return redirect()->action('BoxesController@index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {  
        $box = Boxes::with('tramites', 'usuarios')->where('id_organismo', session('organismo'))->findOrFail($id);
        $usuarios = Usuarios::where('id_organismo', session('organismo'))->get();

        $tramites = Tramites::where('id_organismo', session('organismo'))->get();

        return view('boxes/edit', ['box' => $box, 'usuarios' => $usuarios, 'tramites' => $tramites]);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'bail|required|string|max:250',
            'usuarios' => 'bail|array|min:1|required',
            'dias_atencion' => 'bail|required|array|min:1',
            'hora_inicio' => 'bail|required|date_format:H:i|before:hora_fin',
            'hora_fin' => 'bail|required|date_format:H:i|after:hora_inicio',
            'intervalo' => 'bail|required|integer|min:1',
            'dias_atencion.*' => 'bail|required|in:1,2,3,4,5,6,7',
            'tramites' => 'bail|array|min:0',
            'solicitar_hoy' => 'bail|required|in:0,1',
        ]);

        $box = Boxes::where('id_organismo', session('organismo'))->findOrFail($id);
        $usuarios = Usuarios::where('id_organismo', session('organismo'))->findMany($request->input('usuarios'))->pluck('id_usuario');

        if(!$usuarios){
            return back()->withErrors('Es obligatorio seleccionar al menos un usuario');
        }

        $box->fill([
            'nombre' => $request->input('nombre'),
            'id_organismo' => session('organismo'),
            'dias_atencion' => implode(',', $request->input('dias_atencion')),
            'hora_inicio' => date('H:i', strtotime($request->input('hora_inicio'))),
            'hora_fin' => date('H:i', strtotime($request->input('hora_fin'))),
            'intervalo' => $request->input('intervalo'),
            'solicitar_hoy' => $request->input('solicitar_hoy'),
        ]);
        if($box->isdirty()){
            $box->save();
        }
        
        $tramites = Tramites::where('id_organismo', session('organismo'))->findMany($request->input('tramites'))->pluck('id_tramite');
        $box->tramites()->sync($tramites);
        $box->usuarios()->sync($usuarios);

        $request->session()->flash('mensaje-success', 'El box fue actualizado satisfactoriamente.');
        return redirect()->action('BoxesController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $box = Boxes::withTrashed()->where('id_organismo', session('organismo'))->findOrFail($id);

        if( $box->trashed() ){
            $box->restore();
            $mensaje = 'El box fue Activado correctamente';
        }
        else{
            $box->delete();
            $mensaje = 'El box fue Desactivado correctamente';
        }

        $request->session()->flash('mensaje-success', $mensaje);
        return redirect()->action('BoxesController@index');
    }

}
