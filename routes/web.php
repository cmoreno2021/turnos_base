<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', 'SolicitarTurnoController@default');
Route::get('/solicitar_turno/{slug}', 'SolicitarTurnoController@index');
Route::post('/solicitar_turno/{slug}/procesar', 'SolicitarTurnoController@procesar');
Route::get('mensaje', 'SolicitarTurnoController@mensaje')->name('mensaje');

Route::prefix('interno')->group(function () {

    Route::get('/', 'HomeController@index')->name('login_home')->middleware(['auth_first']);

    /*Routes Usuarios*/
    Route::get('usuarios/comprobarUsuario/{usuario}', 'UsuariosController@comprobarUsuario')->middleware(['auth_first', 'has.permission:usuarios_roles']);
    Route::get('usuarios/resetPass/{usuario}', 'UsuariosController@resetPass')->middleware(['auth_first', 'has.permission:usuarios_roles']);

    Route::get('usuarios/cambiarPass', 'UsuariosController@cambiarPass')->middleware('auth');
    Route::post('usuarios/cambiarPass', 'UsuariosController@storeCambiarPass')->middleware('auth');

    /*Routes login logout*/
    Route::get('login', 'Auth\LoginController@showLoginForm')->name('login');
    Route::post('login', 'Auth\LoginController@login');
    Route::post('logout', 'Auth\LoginController@logout')->name('logout');

    Route::get('cambiar_organismo/{id_organismo}', 'OrganismosController@cambiar_organismo')->middleware(['auth_first', 'has.permission:organismos']);
    Route::resource('organismos', 'OrganismosController')->except(['show'])->middleware(['auth_first', 'has.permission:organismos']);


    Route::resource('usuarios', 'UsuariosController')->except(['show'])->middleware(['auth_first', 'has.permission:usuarios_roles']);

    /*Routes permisos y roles*/
    Route::resource('roles','RolesController')->middleware(['auth_first', 'has.permission:usuarios_roles']);

    Route::prefix('parametros')->group(function () {
        Route::resource('boxes', 'BoxesController')->except(['show'])->middleware(['auth', 'has.permission:parametros']);

        Route::resource('tramites', 'TramitesController')->except(['show'])->middleware(['auth', 'has.permission:parametros']);
        
        Route::resource('feriados', 'FeriadosController')->except(['show'])->middleware(['auth', 'has.permission:parametros']);

        Route::resource('fechas_deshabilitadas', 'FechasDeshabilitadasController')->except(['show'])->middleware(['auth', 'has.permission:parametros']);

        Route::get('parametros_generales', 'ParametrosGeneralesController@index')->middleware(['auth', 'has.permission:parametros']);
        Route::get('parametros_generales/edit/{id}', 'ParametrosGeneralesController@edit')->middleware(['auth', 'has.permission:parametros']);
        Route::post('parametros_generales/edit/{id}', 'ParametrosGeneralesController@store')->middleware(['auth', 'has.permission:parametros']);
        
    });
    
    Route::get('turnos', 'TurnosController@index')->middleware(['auth', 'has.permission:box']);
    Route::get('turnos/marcar_turno_atendido/{id_turno}', 'TurnosController@marcar_turno_atendido')->middleware(['auth', 'has.permission:box']);
    Route::get('turnos/consultar_turnos', 'TurnosController@consultar_turnos')->middleware(['auth', 'has.permission:consultar_turnos']);

    Route::prefix('json')->group(function (){
        Route::get('turno/consultar_turnos/{fecha_desde}/{fecha_hasta?}', 'TurnosController@API_consultar_turnos')->middleware(['auth', 'has.permission:consultar_turnos']);
    });
    
    

    

});

Route::prefix('json')->group(function (){
    Route::get('dias/{id_tramite}/{id_organismo}', 'SolicitarTurnoController@dias');
    Route::get('horarios/{fecha}/{id_organismo}/{id_tramite}', 'SolicitarTurnoController@horarios');
});