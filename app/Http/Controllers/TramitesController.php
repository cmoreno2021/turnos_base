<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Tramites;

class TramitesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $tramites = Tramites::where('id_organismo', session('organismo'))->get();
        return view('tramites/index', ['tramites' => $tramites]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('tramites/create');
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
            'descripcion' => 'bail|nullable|string|max:500'
        ]);

        Tramites::create([
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'id_organismo' => session('organismo')
        ]);
        $request->session()->flash('mensaje-success', 'El tramite fue creado satisfactoriamente.');
        return redirect()->action('TramitesController@index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {  
        $tramite = Tramites::where('id_organismo', session('organismo'))->findOrFail($id);
        return view('tramites/edit', ['tramite' => $tramite]);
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
            'descripcion' => 'bail|nullable|string|max:500'
        ]);

        $tramite = Tramites::where('id_organismo', session('organismo'))->findOrFail($id);

        $tramite->fill([
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion')
        ]);
        if($tramite->isdirty()){
            $tramite->save();
        }

        $request->session()->flash('mensaje-success', 'El tramite fue actualizado satisfactoriamente.');
        return redirect()->action('TramitesController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $tramite = Tramites::where('id_organismo', session('organismo'))->findOrFail($id);
        $tramite->delete();
        $request->session()->flash('mensaje-success', 'El tramite fue eliminado satisfactoriamente.');
        return redirect()->action('TramitesController@index');
    }

}
