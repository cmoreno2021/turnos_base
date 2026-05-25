<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

use App\Organismos;
use App\ParametrosGenerales;

class OrganismosController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $organismos = Organismos::withTrashed()->get();
        return view('organismos.index', ['organismos' => $organismos]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('organismos.create');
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
            'slug' => 'bail|required|string|max:250|unique:organismos,slug',
            'descripcion' => 'bail|nullable|string|max:500',
            'logo' => 'bail|nullable|file|mimes:png|max:1024',
        ]);

        return DB::transaction(function() use ($request) {
            $organismo = Organismos::create([
                'nombre' => $request->input('nombre'),
                'slug' => $request->input('slug'),
                'descripcion' => $request->input('descripcion')
            ]);
    
            if($request->hasFile('logo')){
                $nombre_archivo = $organismo->id_organismo.'.'.$request->file('logo')->extension();
                Storage::disk('public')->putFileAs('logos_organismos/', $request->file('logo'), $nombre_archivo);
    
                $organismo->logo = 'logos_organismos/'.$nombre_archivo;
                $organismo->save();
            }
    
            $slugs_parametros_generales = [
                'turnos_semanales_dni' => [
                    'descripcion' => 'cantidad máxima de turnos que se le puede asignar a una persona por semana',
                    'valor' => 1
                ],
                'mensajes' => [
                    'descripcion' => 'Mensajes en el formulario de solicitud de turno',
                    'valor' => '{}'
                ],
            ];

            foreach($slugs_parametros_generales as $slug=>$value){

                ParametrosGenerales::create([
                    'slug' => $slug,
                    'valor' => $value['valor'],
                    'descripcion' => $value['descripcion'],
                    'id_organismo' => $organismo->id_organismo,
                ]);
            }

            $request->session()->flash('mensaje-success', 'El organismo fue creado satisfactoriamente.');
            return redirect()->action('OrganismosController@index');
        });
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function edit($id_organismo)
    {  
        $organismo = Organismos::findOrFail($id_organismo);
        return view('organismos.edit', ['organismo' => $organismo]);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_organismo)
    {
        $organismo = Organismos::findOrfail($id_organismo);
        $request->validate([
            'nombre' => 'bail|required|string|max:250',
            'descripcion' => 'bail|nullable|string|max:500',
            'slug' => 'bail|required|string|max:250|unique:organismos,slug,'.$organismo->id_organismo.',id_organismo',
            'logo' => 'bail|nullable|file|mimes:png|max:1024',
        ]);

        $organismo->fill([
            'nombre' => $request->input('nombre'),
            'slug' => $request->input('slug'),
            'descripcion' => $request->input('descripcion')
        ]);
    
        if($request->hasFile('logo')){
            $nombre_archivo = $organismo->id_organismo.'.'.$request->file('logo')->extension();

            if(Storage::disk('public')->exists('logos_organismos/'.$nombre_archivo)){
                Storage::disk('public')->delete('logos_organismos/'.$nombre_archivo);
            }
            Storage::disk('public')->putFileAs('logos_organismos/', $request->file('logo'), $nombre_archivo);
            $organismo->logo = 'logos_organismos/'.$nombre_archivo;
        }
        if($organismo->isDirty()){
            $organismo->save();
        }

        $request->session()->flash('mensaje-success', 'El organismo fue actualizado satisfactoriamente.');
        return redirect()->action('OrganismosController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id_organismo)
    {
        $organismo = Organismos::withTrashed()->findOrFail($id_organismo);
        if( $organismo->trashed() ){
            $organismo->restore();
            $mensaje = 'El organismo fue Activado correctamente';
        }
        else{
            $organismo->delete();
            $mensaje = 'El organismo fue Desactivado correctamente';
        }
        $request->session()->flash('mensaje-success', $mensaje);
        return redirect()->action('OrganismosController@index');
    }

    public function cambiar_organismo(Request $request, $id_organismo){
        Organismos::withTrashed()->findOrFail($id_organismo);
        session()->put('organismo', $id_organismo);
        return back();
    }

}
