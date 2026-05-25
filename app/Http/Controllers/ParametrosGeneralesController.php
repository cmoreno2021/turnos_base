<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ParametrosGenerales;

class ParametrosGeneralesController extends Controller
{
    public function index(){
        $parametros = ParametrosGenerales::where('id_organismo', session('organismo'))->get();
        return view('parametros.index', ['parametros' => $parametros]);
    }

    public function edit($id){
        $parametro = ParametrosGenerales::where('id_organismo', session('organismo'))->findOrFail($id);
        return view('parametros.edit', ['parametro' => $parametro]);
    }

    public function store(Request $request, $id){
        $parametro = ParametrosGenerales::where('id_organismo', session('organismo'))->findOrFail($id);
        switch($parametro->slug){
            case 'turnos_semanales_dni':
                $request->validate([
                    'turnos_semanales_dni' => 'bail|required|integer|min:1',
                ]);
                $parametro->valor = $request->input('turnos_semanales_dni');
                if($parametro->isDirty())
                    $parametro->save();
            break;

            case 'mensajes':
                $mensajes = collect();
                if( $request->input('posicion') != null){
                    $cantidad_minima = count($request->input('posicion'));
                    $posiciones = config('globales.posiciones_mensajes');
                    $colores = array_keys(config('globales.alerts'));
                    $request->validate([
                        'posicion' => 'bail|required|array|min:'.$cantidad_minima,
                        'color' => 'bail|required|array|min:'.$cantidad_minima,
                        'mensaje' => 'bail|required|array|min:'.$cantidad_minima,
    
                        'posicion.*' => 'bail|required|in:'.implode(',', $posiciones),
                        'color.*' => 'bail|required|in:'.implode(',', $colores),
                        'mensaje.*' => 'bail|required',
                    ]);
                    foreach($request->input('posicion') as $key => $posicion){
                        $mensajes->push([
                            'posicion' => $request->input('posicion')[$key],
                            'color' => $request->input('color')[$key],
                            'mensaje' => $request->input('mensaje')[$key],
                        ]);
                    }
                }
                $parametro->valor = json_encode($mensajes->all());

                if($parametro->isDirty())
                    $parametro->save();
            break;
        }

        $request->session()->flash('mensaje-success', 'Se modificó el parametro correctamente');
        return redirect()->action('ParametrosGeneralesController@index');
    }
}
