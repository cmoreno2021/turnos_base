<?php

namespace App\Http\Controllers; 

use App\Usuarios;
use App\Organismos;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreUsuarios;
use App\Http\Requests\UpdateUsuarios;
use App\Http\Requests\StoreUsuariosTiposDocumentos;
use App\Http\Requests\ChangePass;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class UsuariosController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $usuarios = Usuarios::with('roles', 'organismo')->withTrashed()->get();
        return view('usuarios/listar', ['usuarios' => $usuarios]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $organismos = Organismos::withTrashed()->get();
        return view('usuarios/crear', ['organismos' => $organismos]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUsuarios $request)
    {
        $usuario = new Usuarios();
        $usuario->fill([
            'usuario' => $request->input('usuario'),
            'password' => Hash::make('F91F0'), 
            'nombre' => $request->input('nombre'),
            'id_organismo' => $request->input('organismo')
        ]);
        $usuario->save();
        $request->session()->flash('mensaje-success', 'El usuario fue creado satisfactoriamente. F91F0');
        return redirect()->action('UsuariosController@index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function show(Usuarios $usuarios)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function edit($id_usuario)
    {  
        $usuario = Usuarios::findOrFail($id_usuario);
        $organismos = Organismos::withTrashed()->get();
        return view('usuarios/editar', ['usuarios' => $usuario, 'organismos' => $organismos]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUsuarios $request, $id_usuario)
    {
        $usuario = Usuarios::with('boxes')->findOrFail($id_usuario);
        $usuario->fill([
            'nombre' => $request->input('nombre'),
            'id_organismo' => $request->input('organismo')
        ]);
        if($usuario->getOriginal('id_organismo') != $request->input('organismo') && $usuario->boxes->count() > 0){
            //Si se intenta cambiar el organismo de un usuario, previamente no deberia de tener un box asignado
            return back()->withInput()->withErrors('No se puede modificar el organismo de un usuario si tiene al menos un box asignado.');
        }
        $usuario->update();
        $request->session()->flash('mensaje-success', 'El usuario fue editado satisfactoriamente');
        return redirect()->action('UsuariosController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id_usuario)
    {
        $usuario = Usuarios::withTrashed()->findOrFail($id_usuario);
        if($usuario->trashed()){
            $usuario->restore();
            $request->session()->flash('mensaje-success', 'El usuario fue activado satisfactoriamente');
        }
        else{
            $usuario->delete();
            $request->session()->flash('mensaje-success', 'El usuario fue eliminado satisfactoriamente');
        }
        return redirect()->action('UsuariosController@index');
    }

    public function comprobarUsuario($usuario)
    {
        $respuesta = Usuarios::withTrashed()->where('usuario', $usuario)->first();
        if($respuesta)
            return "true";
        else
            return "false";
    }


    public function resetPass(Request $request, $id_usuario){
        $usuario = Usuarios::findOrFail($id_usuario);
        $usuario->fill([
            'password' => Hash::make('F91F0'),
        ]);
        $usuario->update();
        $request->session()->flash('mensaje-success', 'La contraseña fue reseteada satisfactoriamente. F91F0');
        return redirect()->action('UsuariosController@index');
    }

    public function cambiarPass(Request $request){
        $usuario = $request->user();        
        return view('usuarios/cambiarPass', ['usuario' => $usuario]);
    }

    public function storeCambiarPass(ChangePass $request){
        $usuario = $request->user(); 
        $passOld = $request->input('passOld');
        $pass = $request->input('pass');
        if (Hash::check($passOld, $usuario['password'])) {
            $usuario->fill([
                'password' => Hash::make($pass)
            ]);
            $usuario->update();
            $request->session()->flash('mensaje-success', 'La contraseña fue actualizada satisfactoriamente');
            return redirect()->route('login_home');
        }
        else{
            $request->session()->flash('mensaje-danger', 'La contraseña ingresada es incorrecta!');
            return redirect()->action('UsuariosController@cambiarPass');
        }
    }
}
