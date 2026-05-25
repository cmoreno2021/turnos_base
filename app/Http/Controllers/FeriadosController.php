<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Feriados;

class FeriadosController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $feriados = Feriados::where('id_organismo', session('organismo'))->get();
        return view('feriados/index', ['feriados' => $feriados]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('feriados/create');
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
            'fecha' => 'bail|required|date',
            'descripcion' => 'bail|nullable|string|max:500'
        ]);

        Feriados::create([
            'fecha' => $request->input('fecha'),
            'descripcion' => $request->input('descripcion'),
            'id_organismo' => session('organismo')
        ]);
        $request->session()->flash('mensaje-success', 'El feriado fue creado satisfactoriamente.');
        return redirect()->action('FeriadosController@index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {  
        $feriado = Feriados::where('id_organismo', session('organismo'))->findOrFail($id);
        return view('feriados/edit', ['feriado' => $feriado]);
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
            'fecha' => 'bail|required|date',
            'descripcion' => 'bail|nullable|string|max:500'
        ]);

        $feriado = Feriados::where('id_organismo', session('organismo'))->findOrFail($id);

        $feriado->fill([
            'fecha' => $request->input('fecha'),
            'descripcion' => $request->input('descripcion')
        ]);
        if($feriado->isdirty()){
            $feriado->save();
        }

        $request->session()->flash('mensaje-success', 'El feriado fue actualizado satisfactoriamente.');
        return redirect()->action('FeriadosController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $feriado = Feriados::where('id_organismo', session('organismo'))->findOrFail($id);
        $feriado->delete();
        $request->session()->flash('mensaje-success', 'El feriado fue eliminado satisfactoriamente.');
        return redirect()->action('FeriadosController@index');
    }

}
