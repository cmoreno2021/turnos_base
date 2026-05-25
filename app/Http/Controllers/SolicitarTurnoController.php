<?php

namespace App\Http\Controllers;

use App\Boxes;
use App\FechasDeshabilitadas;
use Illuminate\Http\Request;
use App\ParametrosGenerales;
use App\Feriados;
use App\Tramites;
use App\Turnos;
use App\Organismos;
use Illuminate\Support\Facades\DB;

class SolicitarTurnoController extends Controller
{
    public function default(){
        $organismos = Organismos::get();
        return view('default', ['organismos' => $organismos]);
    }

    public function index(Request $request, $slug){
        $organismo = Organismos::where('slug', $slug)->firstOrFail();
        $id_organismo = $organismo->id_organismo;
        $dias_atencion = ParametrosGenerales::where('id_organismo', $id_organismo)->where('slug', 'dias_atencion')->first();

        $mensajes = collect(json_decode(ParametrosGenerales::where('id_organismo', $id_organismo)->where('slug', 'mensajes')->first()->valor));
        $feriados = Feriados::where('id_organismo', $id_organismo)->where('fecha', '>=', date('Y-m-d'))->get();
        $tramites = Tramites::where('id_organismo', $id_organismo)->get();
        return view('principal', ['dias_atencion' => $dias_atencion, 'feriados' => $feriados, 'tramites' => $tramites, 'organismo' => $organismo, 'mensajes' => $mensajes]);
    }

    public function procesar(Request $request, $slug){
        $request->validate([
            'dni' => 'bail|required|digits:8',
            'apellido' => 'bail|required|string|max:250',
            'nombre' => 'bail|required|string|max:250',
            'mail' => 'bail|required|email|max:250',
            'telefono' => 'bail|required|digits:10',
            'tramite' => 'bail|required',
            'hora' => 'bail|required|date_format:H:i',
            'fecha' => 'bail|required|date'
        ]);

        $organismo = Organismos::where('slug', $slug)->firstOrFail();
        $id_organismo = $organismo->id_organismo;
        $id_tramite = $request->input('tramite');

        $parametros_generales = ParametrosGenerales::where('id_organismo', $id_organismo)->get();

        $horarios = $this->generar_horarios($request->input('fecha'), $id_organismo, $id_tramite);
        $dias_atencion = $this->generar_dias($id_tramite, $id_organismo);

        if(!$horarios->contains($request->input('hora'))){
           return back()->withInput()->withErrors('Se ha seleccionado un horario incorrecto'); 
        }

        //Verificar que no sea feriado
        if( Feriados::where('id_organismo', $id_organismo)->whereDate('fecha', $request->input('fecha'))->count() ){
            return back()->withInput()->withErrors('Se ha seleccionado un dia que es feriado'); 
        }
        //Verificar que sea un dia que se atiende ese tramite
        $dia_turno = date('N', strtotime($request->input('fecha')));
        if( !in_array($dia_turno, $dias_atencion['dias_atencion']) ){
            return back()->withInput()->withErrors('Se ha seleccionado un dia incorrecto'); 
        }

        //Verificar que la persona no haya superado el limite de turnos solicitados por semana;
        $turnos_semanales_dni = $parametros_generales->where('slug', 'turnos_semanales_dni')->first()->valor;
        if(date('N', strtotime($request->input('fecha'))) == 1){
            $lunes_semana_elegida = date('Y-m-d', strtotime($request->input('fecha')));
        }else{
            $lunes_semana_elegida = date('Y-m-d', strtotime($request->input('fecha')."monday  -1 week"));
        }
        $domingo_semana_elegida = date('Y-m-d', strtotime($request->input('fecha')." sunday +0 week"));
        $cantidad_turnos_semana = Turnos::where('dni', $request->input('dni'))->whereBetween('fechaHora', [$lunes_semana_elegida, $domingo_semana_elegida])->where('id_organismo', $id_organismo)->count();

        if($cantidad_turnos_semana >= $turnos_semanales_dni){
            return back()->withInput()->withErrors('Usted ha alcanzado la cantidad maxima de turnos por semana');
        }

        //Obtener el primer box que no este ocupado y que pueda trabajar en ese dia y horario
        $fecha_turno = date('Y-m-d H:i:s', strtotime($request->input('fecha').' '.$request->input('hora')));
        $turnos_existentes = Turnos::where('id_organismo', $id_organismo)->whereDate('fechaHora', $fecha_turno)->get();
        $boxes = Boxes::where('dias_atencion', 'like', "%$dia_turno%")->where('id_organismo', $id_organismo)
        ->whereHas('tramites', function($query) use($id_tramite){
            $query->where('tramites.id_tramite', $id_tramite);
        })
        ->whereNotIn('id_box', $turnos_existentes->pluck('id_box'));
        if($request->input('fecha') == date('Y-m-d')){
            //Si la fecha seleccionada es hoy, debo traer solo aquellos boxes que puedan atender en el mismo dia
            $boxes->where('solicitar_hoy', 1);
        }
        $boxes = $boxes->get();
        $primer_box_disponible = null;
        foreach($boxes as $box){
            $hora_inicio = $box->hora_inicio;
            $hora_fin = $box->hora_fin;
            $intervalo = $box->intervalo;

            $horaturno = date("Y-m-d H:i:s", strtotime(date('Y-m-d', strtotime($fecha_turno)).' '.$hora_inicio));
		    $horafin = date("Y-m-d H:i:s", strtotime(date('Y-m-d', strtotime($fecha_turno)).' '.$hora_fin));
            while ($horaturno <= $horafin) {
                if( $horaturno == $fecha_turno){
                    if(Turnos::where('id_box', $box->id_box)->where('fechaHora', $fecha_turno)->count() == 0){
                        $primer_box_disponible = $box;
                        break 2;
                    }
                }
                $horaturno = date("Y-m-d H:i:s", strtotime ( '+'.$intervalo.' minutes' , strtotime ($horaturno) ) ); 
            }
            
        }

        if(!$primer_box_disponible){
            return back()->withInput()->withErrors('El turno seleccionado ya no se encuentra disponible'); 
        }

        $turno = Turnos::create([
            'fechaHora' => $fecha_turno,
            'dni' => $request->input('dni'),
            'apellido' => $request->input('apellido'),
            'nombre' => $request->input('nombre'),
            'telefono' => $request->input('telefono'),
            'email' => $request->input('mail'),
            'id_tramite' => $request->input('tramite'),
            'id_box' => $box->id_box,
            'id_organismo' => $id_organismo
        ]);

        return redirect()->route('mensaje')->with(['slug' => $organismo->slug, 'turno' => $turno->load('organismo', 'tramite', 'box')]);
    }

    public function mensaje(Request $request){
        if(!$request->session()->get('turno')){
            return redirect()->action('SolicitarTurnoController@default');
        }
        $id_organismo = $request->session()->get('turno')->organismo->id_organismo;
        $mensajes = collect(json_decode(ParametrosGenerales::where('id_organismo', $id_organismo)->where('slug', 'mensajes')->first()->valor));
        return view('mensaje', ['mensajes' => $mensajes]);
    }

    public function dias($id_tramite, $id_organismo){
        $id_organismo = decrypt($id_organismo); 
        return $this->generar_dias($id_tramite, $id_organismo);
    }

    public function horarios($fecha, $id_organismo, $id_tramite){
        $id_organismo = decrypt($id_organismo); 
        return $this->generar_horarios($fecha, $id_organismo, $id_tramite);
    }

    private function generar_dias($id_tramite, $id_organismo){
        Tramites::where('id_organismo', $id_organismo)->findOrFail($id_tramite);

        $boxes = Boxes::whereHas('tramites', function($query) use($id_tramite){
            return $query->where('tramites.id_tramite', $id_tramite);
        })->where('id_organismo', $id_organismo)->get();

        $mismo_dia = false;
        if($boxes->where('solicitar_hoy', 1)->count()){
            $mismo_dia = true;
        }

        return ['dias_atencion' => explode(',', implode(',', $boxes->pluck('dias_atencion')->all())), 'mismo_dia' => $mismo_dia];
    }

    private function generar_horarios($fecha, $id_organismo, $id_tramite){
        Organismos::findOrFail($id_organismo);
        Tramites::where('id_organismo', $id_organismo)->findOrFail($id_tramite);
        $dia_turno = date('N', strtotime($fecha));
        $horarios_deshabilitados = FechasDeshabilitadas::select(DB::raw('DATE_FORMAT(fechaHora, "%Y-%m-%d %H:%i") as fechaHora'))->whereDate('fechaHora',$fecha)->get();

        $horarios = collect();
        $boxes = Boxes::where('dias_atencion', 'like', "%$dia_turno%")->whereHas('tramites', function($query) use($id_tramite){
            $query->where('tramites.id_tramite', $id_tramite);
        })
        ->where('id_organismo', $id_organismo)->get(); //Son los boxes que atienden ese dia ese tramite

        $turnos = Turnos::where('id_organismo', $id_organismo)->whereDate('fechaHora', $fecha)->get(); //Son los turnos que fueron asignados para ese dia
        foreach($boxes as $box){
            $hora_inicio = $box->hora_inicio;
            $hora_fin = $box->hora_fin;
            $intervalo = $box->intervalo;

            $horaturno = date("Y-m-d H:i", strtotime($fecha.' '.$hora_inicio));
		    $horafin = date("Y-m-d H:i", strtotime($fecha.' '.$hora_fin));
            while ($horaturno <= $horafin) {
                if( $turnos->where('id_box', $box->id_box)->where('fechaHora', date("Y-m-d H:i:s", strtotime ($horaturno) ))->count() == 0 &&
                    $horarios_deshabilitados->where('fechaHora', $horaturno)->count() == 0 ){
                    if($fecha == date('Y-m-d')){
                        //Si es hoy, tenemos que verificar que el horario sea al menos 30 minutos despues que la hora actual y que el box permita sacar turnos en el dia
                        if($horaturno > date('Y-m-d H:i:s', strtotime('+30 minutes')) && $box->solicitar_hoy){
                            $horarios->push(date("H:i", strtotime ($horaturno) ));
                        }
                    }else{
                        //Si no es hoy, con controlar que no haya turnos en ese horario es suficiente para agregarlo al horario
                        $horarios->push(date("H:i", strtotime ($horaturno) ));
                    }
                }
                $horaturno = date("Y-m-d H:i", strtotime ( '+'.$intervalo.' minutes' , strtotime ($horaturno) ) ); 
            }
        }

        return $horarios->unique()->sort()->values();
    }
}
