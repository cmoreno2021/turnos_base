<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\FechasDeshabilitadas;

class FechasDeshabilitadasController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $fechasDeshabilitadas = FechasDeshabilitadas::where('id_organismo', session('organismo'))->get();
        return view('fechasDeshabilitadas/index', ['fechasDeshabilitadas' => $fechasDeshabilitadas]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('fechasDeshabilitadas/create');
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
            'fecha_hora' => 'bail|required|date',
            'descripcion' => 'bail|nullable|string|max:500'
        ]);
        FechasDeshabilitadas::create([
            'fechaHora' => date('Y-m-d H:i', strtotime($request->input('fecha_hora'))),
            'descripcion' => $request->input('descripcion'),
            'id_organismo' => session('organismo')
        ]);
        $request->session()->flash('mensaje-success', 'La fecha deshabilitada fue creado satisfactoriamente.');
        return redirect()->action('FechasDeshabilitadasController@index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {  
        $fechaDeshabilitada = FechasDeshabilitadas::where('id_organismo', session('organismo'))->findOrFail($id);
        return view('fechasDeshabilitadas/edit', ['fechaDeshabilitada' => $fechaDeshabilitada]);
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
            'fecha_hora' => 'bail|required|date',
            'descripcion' => 'bail|nullable|string|max:500',
            'id_organismo' => session('organismo')
        ]);

        $fechaDeshabilitada = FechasDeshabilitadas::where('id_organismo', session('organismo'))->findOrFail($id);

        $fechaDeshabilitada->fill([
            'fechaHora' => $request->input('fecha_hora'),
            'descripcion' => $request->input('descripcion')
        ]);
        if($fechaDeshabilitada->isdirty()){
            $fechaDeshabilitada->save();
        }

        $request->session()->flash('mensaje-success', 'La fecha deshabilitada fue actualizado satisfactoriamente.');
        return redirect()->action('FechasDeshabilitadasController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $fechaDeshabilitada = FechasDeshabilitadas::where('id_organismo', session('organismo'))->findOrFail($id);
        $fechaDeshabilitada->delete();
        $request->session()->flash('mensaje-success', 'La fecha deshabilitada fue eliminado satisfactoriamente.');
        return redirect()->action('FechasDeshabilitadasController@index');
    }

}
