<?php

namespace App\Http\Controllers;

use App\Boxes;
use Illuminate\Http\Request;
use App\ParametrosGenerales;
use App\Feriados;
use App\Tramites;
use App\Turnos;

class TurnosController extends Controller
{
    public function index(Request $request){
        $turnos = Turnos::with('tramite')->whereDate('fechaHora', date('Y-m-d'))->where('id_organismo', session('organismo'));

        if(!$request->user()->can('consultar_turnos')){
            $boxes_usuario = $request->user()->boxes->pluck('id_box');
            $turnos->whereIn('id_box', $boxes_usuario);
        }

        $turnos = $turnos->get();
        return view('turnos.index', ['turnos' => $turnos]);
    }

    public function marcar_turno_atendido(Request $request, $id_turno){
        $turno = Turnos::with('tramite','box')->whereIn('id_box', $request->user()->boxes->pluck('id_box'))->whereDate('fechaHora', date('Y-m-d'))->whereNull('atendido')->where('id_organismo', session('organismo'))->findOrFail($id_turno);
        $turno->atendido = date('Y-m-d H:i:s');
        $turno->save();
        $request->session()->flash('mensaje-success', 'El turno fue marcado como atendido correctamente');
        return redirect()->action('TurnosController@index');
    }

    public function consultar_turnos(){
        return view('turnos.consultar_turnos');
    }

    public function API_consultar_turnos(Request $request, $fecha_desde, $fecha_hasta = null){
        $turnos = Turnos::with('tramite','box')->whereDate('fechaHora','>=',date('Y-m-d', strtotime($fecha_desde)));
        if($fecha_hasta){
            $turnos->whereDate('fechaHora','<=',date('Y-m-d', strtotime($fecha_hasta)));
        }
        $turnos = $turnos->where('id_organismo', session('organismo'))->get();
        return $turnos;
    }
}
