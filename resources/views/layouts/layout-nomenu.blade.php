<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>TURNOS ONLINE - Catamarca Capital</title>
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
    @if(env('APP_ENV', 'local') != 'local')
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-171777103-2"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-171777103-2');
    </script>
    @endif
    <style>

        .datepicker,.table-condensed {
            width: 100%;
            height: 100%;
        }

        .row.equal {
            display: flex;
            display: -webkit-flex;
            flex-wrap: wrap;
            height: 100%;
        }

        .thumbnail {
            height: 300px;
        }
    </style>
    @stack('styles')
</head>


<body class="hold-transition skin-purple sidebar-mini">
    <div class="wrapper">

        <!--Contenido-->
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper" style="margin-left:0px">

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
                                        <div class="row center-block" style="background-color: #00B5DD" align="center">
                                            <img class="col-md-5" style="float:none;" src="{{asset('images/turnos_online.svg')}}" alt="Logo turnos online">
                                        </div>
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
    <footer class="main-footer" style="margin-left:0px">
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
