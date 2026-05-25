<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Sistema Turnos</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    @if(env('APP_ENV') === 'production')
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endif
    <!-- Bootstrap 3 -->
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">

    <link rel="stylesheet" href="{{asset('css/bootstrap-select.min.css')}}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('css/font-awesome.css')}}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('css/AdminLTE.min.css')}}">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{asset('css/_all-skins.min.css')}}">
    <link rel="apple-touch-icon" href="{{asset('img/apple-touch-icon.png')}}">
    <link rel="shortcut icon" href="{{asset('img/favicon.png')}}">
    <link rel="stylesheet" href="{{asset('css/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/datepicker/css/bootstrap-datepicker3.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/DataTables-1.10.16/css/dataTables.bootstrap.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-fileinput-3540936/css/fileinput.min.css') }}">
    @stack('styles')
</head>


<body class="hold-transition skin-purple sidebar-mini">
    <div class="wrapper">

        <header class="main-header">

            <!-- Logo -->
            <a href="{{URL::action('HomeController@index')}}" class="logo">
                <!-- mini logo for sidebar mini 50x50 pixels -->
                <span class="logo-mini">
                    <b>ST</b>
                </span>
                <!-- logo for regular state and mobile devices -->
                <span class="logo-lg">
                    <b>Sistema Turnos
                    </b>
                </span>

            </a>

            <!-- Header Navbar: style can be found in header.less -->
            <nav class="navbar navbar-static-top" role="navigation">
                <!-- Sidebar toggle button-->
                <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                    <span class="sr-only">Navegación</span>
                    <b>Sistema de Turnos </b>
                </a>

                <!-- Navbar Right Menu -->
                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <!-- Messages: style can be found in dropdown.less-->

                        @can('organismos')
                        @php
                            $organ = App\Organismos::withTrashed()->get();
                            $organ_actual = $organ->where('id_organismo', session('organismo'))->first();
                        @endphp
                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <span class="hidden-xs"></span> {{$organ_actual->id_organismo}} - {{$organ_actual->nombre}}
                            </a>
                            <ul class="dropdown-menu">
                                <!-- User image -->
                                <li class="user-body">
                                    <h4>
                                      Cambiar de organismo
                                    </h4>
                                </li>

                                <!-- Menu Footer-->
                                <li class="user-footer">
                                    @forelse( $organ->where('id_organismo', '!=', session('organismo')) as $org)
                                    <a class="btn btn-sm btn-default btn-flat" href="{{ URL::action('OrganismosController@cambiar_organismo', $org)}}">{{$org->nombre}}</a>
                                    @empty
                                    <p>Aun no hay otros organismos cargados al sistema</p>
                                    @endforelse
                                </li>
                            </ul>
                        </li>
                        @endcan

                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-circle" style="color:lawngreen"></i>
                                <span class="hidden-xs"></span>{{Auth::user()->nombre}}
                            </a>
                            <ul class="dropdown-menu">
                                <!-- User image -->
                                <li class="user-body">
                                    <h4>
                                      Bienvenido {{Auth::user()->nombre}}
                                    </h4>
                                    <h5>Organismo: {{Auth::user()->organismo->nombre}}</h5>
                                </li>

                                <!-- Menu Footer-->
                                <li class="user-footer">
                                    <div class="pull-left">
                                        <a class="btn btn-sm btn-default btn-flat" href="{{ URL::action('UsuariosController@cambiarPass')}}">Cambiar Contraseña</a>
                                    </div>
                                    <div class="pull-right">
                                        <form method="post" action="{{ URL::action('Auth\LoginController@logout') }}">
                                            @csrf
                                            <button class="btn btn-sm btn-default btn-flat">Cerrar Session</button>
                                        </form>
                                    </div>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </div>

            </nav>
        </header>
        <!-- Left side column. contains the logo and sidebar -->
        <aside class="main-sidebar">
            <!-- sidebar: style can be found in sidebar.less -->
            <section class="sidebar">
                <!-- Sidebar user panel -->

                <!-- sidebar menu: : style can be found in sidebar.less -->
                <ul class="sidebar-menu">
                    <li class="header"></li>
                    @can('organismos')
                    <li class="treeview {{Request::is('interno/organismos','interno/organismos/*') ? 'active' : '' }}">
                        <a href="#">
                          <i class="fa fa-circle-o"></i>
                          <span>Organismos</span>
                          <i class="fa fa-angle-left pull-right"></i>
                        </a>
            
                        <ul class="treeview-menu">
                            <li class="treeview {{Request::is('interno/organismos','interno/organismos/*') ? 'active' : '' }}"><a href="{{URL::action('OrganismosController@index')}}"><i class="fa fa-circle-o"></i>Organismos</a></li>
                        </ul>
                    </li>
                    
                    @endcan 
                    
                    @can('usuarios_roles')
                    <li class="treeview {{Request::is('interno/usuarios', 'interno/usuarios/*', 'interno/roles','interno/roles/*') ? 'active' : '' }}">
                        <a href="#">
                          <i class="fa fa-wrench"></i>
                          <span>Administrador</span>
                          <i class="fa fa-angle-left pull-right"></i>
                        </a>
            
                        <ul class="treeview-menu">
                          <li class="{{ Request::is('interno/usuarios', 'interno/usuarios/*') ? 'active' : ''}}"><a href="{{URL::action('UsuariosController@index')}}"><i class="fa fa-circle-o"></i>Usuarios</a></li>
                          <li class="{{Request::is('interno/roles','interno/roles/*') ? 'active' : '' }}"><a href="{{URL::action('RolesController@index')}}"><i class="fa fa-circle-o"></i>Roles y Permisos</a></li>
                        </ul>
                    </li>
                    @endcan  

                    @can('parametros')
                    <li class="treeview {{Request::is('interno/parametros/*') ? 'active' : '' }}">
                        <a href="#">
                          <i class="fa fa-gears"></i>
                          <span>Parametros</span>
                          <i class="fa fa-angle-left pull-right"></i>
                        </a>
            
                        <ul class="treeview-menu">
                          <li class="{{ Request::is('interno/parametros/tramites', 'interno/parametros/tramites/*') ? 'active' : ''}}"><a href="{{URL::action('TramitesController@index')}}"><i class="fa fa-circle-o"></i>Tramites</a></li>
                          <li class="{{ Request::is('interno/parametros/boxes', 'interno/parametros/boxes/*') ? 'active' : ''}}"><a href="{{URL::action('BoxesController@index')}}"><i class="fa fa-circle-o"></i>Boxes</a></li>
                          <li class="{{ Request::is('interno/parametros/feriados', 'interno/parametros/feriados/*') ? 'active' : ''}}"><a href="{{URL::action('FeriadosController@index')}}"><i class="fa fa-circle-o"></i>Feriados</a></li>
                          <li class="{{ Request::is('interno/parametros/fechas_deshabilitadas', 'interno/parametros/fechas_deshabilitadas/*') ? 'active' : ''}}"><a href="{{URL::action('FechasDeshabilitadasController@index')}}"><i class="fa fa-circle-o"></i>Fechas deshabilitadas</a></li>
                          <li class="{{ Request::is('interno/parametros/parametros_generales', 'interno/parametros/parametros_generales/*') ? 'active' : ''}}"><a href="{{URL::action('ParametrosGeneralesController@index')}}"><i class="fa fa-circle-o"></i>Generales</a></li>
                        </ul>
                    </li>
                    @endcan

                    @if(Auth::user()->canAtLeast(['box', 'consultar_turnos']))
                    <li class="treeview {{Request::is('interno/turnos/*', 'interno/turnos') ? 'active' : '' }}">
                        <a href="#">
                          <i class="fa fa-list"></i>
                          <span>Turnos</span>
                          <i class="fa fa-angle-left pull-right"></i>
                        </a>
            
                        <ul class="treeview-menu">
                        @can('box')
                          <li class="{{ Request::is('interno/turnos') ? 'active' : ''}}"><a href="{{URL::action('TurnosController@index')}}"><i class="fa fa-circle-o"></i>Turnos del dia</a></li>
                        @endcan
                        @can('consultar_turnos')
                          <li class="{{ Request::is('interno/turnos/consultar_turnos') ? 'active' : ''}}"><a href="{{URL::action('TurnosController@consultar_turnos')}}"><i class="fa fa-circle-o"></i>Consultar turnos</a></li>
                        @endcan
                        </ul>
                    </li>
                    @endif

                </ul>
            </section>
            <!-- /.sidebar -->
        </aside>


        <!--Contenido-->
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">

            <!-- Main content -->
            <section class="content">

                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <!--  <div class="box-header with-border">

              </div>-->
                            <!-- /.box-header -->
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <!--Contenido-->
                                        @Yield ('contenido')
                                        <!--Fin Contenido-->
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->

    </section>
    <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <!--Fin-Contenido-->
    <footer class="main-footer">
        <div class="pull-right hidden-xs">
            <b>Version</b> 1.0.0
        </div>
        <strong>Municipalidad de San Fernando del Valle de Catamarca &copy; {{date("Y")}}
            <a target="_blank" href="https://www.catamarcaciudad.gob.ar">Dirección de Modernización de la Administración Municipal</a>
        </strong>
    </footer>


    <!-- jQuery 2.1.4 -->
    <script src="{{asset('js/jQuery-2.1.4.min.js')}}"></script>
    <!-- Bootstrap 3 -->
    <script src="{{asset('js/bootstrap.min.js')}}"></script>
    <script src="{{asset('js/bootstrap-select.min.js')}}"></script>
    <!-- AdminLTE App -->
    <script src="{{asset('js/app.min.js')}}"></script>
    <script src="{{asset('js/select2.full.min.js')}}"></script>
    <script src="{{asset('plugins/datepicker/js/bootstrap-datepicker.js')}}"></script>
    <script src="{{asset('plugins/datepicker/locales/bootstrap-datepicker.es.min.js')}}"></script>
    <script type="text/javascript" src="{{ asset('plugins/DataTables-1.10.16/js/jquery.dataTables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('plugins/DataTables-1.10.16/js/dataTables.bootstrap.js') }}"></script>
    <script type="text/javascript" src="{{ asset('plugins/DataTables-1.10.16/dataTables.plugins.js') }}"></script>
    <script type="text/javascript" src="{{ asset('plugins/Buttons-1.5.1/js/dataTables.buttons.js') }}"></script>
    <script type="text/javascript" src="{{ asset('plugins/Buttons-1.5.1/js/jszip.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('plugins/Buttons-1.5.1/js/buttons.html5.min.js') }}"></script>
    @stack('scripts')



</body>

</html>
