<?php

namespace App\Http\Controllers; 

use Roles;
use Permisos;
use App\Usuarios;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreRol;

class RolesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $roles = Roles::get();
        return view('roles/listar', ['roles' => $roles]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $usuarios = Usuarios::get();
        $permisos = Permisos::get();
        return view('roles/crear', ['permisos' => $permisos, 'usuarios' =>$usuarios]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRol $request)
    {
        $rol = new Roles();
        if($request->input('todos')){
            $special = 'all-access';
        }
        else{
            $special = null;
        }

        $rol->fill([
            'name' => $request->input('nombre'),
            'slug' => $request->input('slug'), 
            'description' => $request->input('descripcion'),
            'special' => $special
        ]);
        $rol->save();
        if(!$request->input('usuarios')){
            $usuarios = array();
        }
        else{
            $usuarios = $request->input('usuarios');
        }

        if(!$request->input('permisos')){
            $permisos = array();
        }
        else{
            $permisos = $request->input('permisos');
        }
        $rol->users()->sync($usuarios);
        $rol->syncPermissions($permisos);
        $request->session()->flash('mensaje-success', 'El rol fue creado satisfactoriamente.');
        return redirect()->action('RolesController@index');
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
    public function edit($id_rol)
    {  
        $rol = Roles::with('users','permissions')->findOrFail($id_rol);
        $usuarios = Usuarios::get();
        $permisos = Permisos::get();
        return view('roles/editar', ['rol' => $rol, 'permisos' => $permisos, 'usuarios' => $usuarios]);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function update(StoreRol $request, $id_rol)
    {
        if($request->input('todos')){
            $special = 'all-access';
        }
        else{
            $special = null;
        }

        $rol = Roles::findOrFail($id_rol);
        $rol->fill([
            'name' => $request->input('nombre'),
            'slug' => $request->input('slug'), 
            'description' => $request->input('descripcion'),
            'special' => $special
        ]);
        $rol->save();

        if(!$request->input('usuarios')){
            $usuarios = array();
        }
        else{
            $usuarios = $request->input('usuarios');
        }

        if(!$request->input('permisos')){
            $permisos = array();
        }
        else{
            $permisos = $request->input('permisos');
        }

        $rol->users()->sync($usuarios);
        $rol->syncPermissions($permisos);
        $request->session()->flash('mensaje-success', 'El rol fue actualizado satisfactoriamente.');
        return redirect()->action('RolesController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Usuarios  $usuarios
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id_rol)
    {
        $rol = Roles::findOrFail($id_rol);
        $rol->users()->sync(array());
        $rol->syncPermissions(array());
        $rol->delete();
        $request->session()->flash('mensaje-success', 'El rol fue eliminado satisfactoriamente.');
        return redirect()->action('RolesController@index');
    }

}
