
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" type="image/png" href="{!! asset('img/logo-ico.png') !!}"/>
    <title>TELEDATA ERP - @yield('title') </title>

    <link href="{!! asset('css/bootstrap.min.css') !!}" rel="stylesheet">

    <!--<link href="{--!! asset('css/nifty.min.css') !!}" rel="stylesheet">
    <link href="{--!! asset('css/demo/nifty-demo-icons.min.css') !!}" rel="stylesheet">-->
    <link href="{!! asset('plugins/font-awesome/css/font-awesome.min.css') !!}" rel="stylesheet">
    <!--<link href="{--!! asset('css/themes/type-a/theme-dark.min.css') !!}" rel="stylesheet">-->
    <link href="{!! asset('plugins/datatables/media/css/dataTables.bootstrap.css') !!}" rel="stylesheet">
    <link href="{!! asset('plugins/datatables/extensions/Responsive/css/dataTables.responsive.css') !!}" rel="stylesheet">


   <!-- <link href="{--!! asset('plugins/bootstrap-select/bootstrap-select.min.css') !!}" rel="stylesheet">-->
    <link href="{!! asset('plugins/pace/pace.min.css') !!}" rel="stylesheet">
    <link href="{!! asset('plugins/sweetalert/sweetalert.css') !!}" rel="stylesheet">
    <link href="{!! asset('plugins/magic-check/css/magic-check.min.css') !!}" rel="stylesheet">
    <link href="{!! asset('css/teledata.css') !!}" rel="stylesheet">
    <link href="{!! asset('css/plugins/dataTables/datatables.min.css') !!}" rel="stylesheet">

    <link href="{!! asset('css/plugins/footable/footable.core.css') !!}" rel="stylesheet"> <!-- tabla con despliegue de detalle se usa en modulo de compras para ver las MAC de los routers q se compran.-->
    <link href="{!! asset('css/plugins/ladda/ladda-themeless.min.css') !!}" rel="stylesheet"> <!--boton spinner-->
    <link href="{!! asset('css/plugins/toastr/toastr.min.css') !!}" rel="stylesheet"> <!-- spinners-->

    <link rel="stylesheet" href="{!! asset('css/vendor.css') !!}" />
    <link rel="stylesheet" href="{!! asset('css/app.css') !!}" />
    <link href="{!! asset('css/animate.css') !!}" rel="stylesheet">
    <link href="{!! asset('css/style.css') !!}" rel="stylesheet">

</head>
<body class="md-skin">

  <!-- Wrapper-->
    <div id="wrapper">

        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Page wraper -->
        <div id="page-wrapper" >

            <!-- Page wrapper -->
            @include('layouts.topnavbar')

            <!-- Main view  -->
            @yield('content')


            <!-- Footer -->


        </div>
        <!-- End page wrapper-->

    </div>
    <!-- End wrapper-->

  <!--<script src="{--!! asset('js/app.js') !!}" type="text/javascript"></script>-->


  <!-- Mainly scripts -->
  <script src="{!! asset('js/jquery-3.1.1.min.js') !!}"></script>
  <script src="{!! asset('js/bootstrap.min.js') !!}"></script>
  <script src="{!! asset('js/plugins/metisMenu/jquery.metisMenu.js') !!}"></script>
  <script src="{!! asset('js/plugins/slimscroll/jquery.slimscroll.min.js') !!}"></script>

  <!--<script src="{--!! asset('js/nifty.min.js') !!}"></script>-->

  <script src="{!! asset('plugins/bootbox/bootbox.min.js') !!}"></script>
  <script src="{!! asset('plugins/datatables/media/js/jquery.dataTables.js') !!}"></script>
  <script src="{!! asset('plugins/datatables/media/js/dataTables.bootstrap.js') !!}"></script>


  <script src="{!! asset('js/methods_global/methods.js') !!}"></script>

  <script src="{!! asset('plugins/jquery-mask/jquery.mask.min.js') !!}"></script>
  <script src="{!! asset('plugins/numbers/jquery.number.js') !!}"></script>
  <!--<script src="{--!! asset('/plugins/pace/pace.min.js') !!}"></script>-->
  <script src="{!! asset('plugins/sweetalert/sweetalert.min.js') !!}"></script>

  <script src="{!! asset('js/plugins/dataTables/datatables.min.js') !!}"></script>
  <script src="{!! asset('js/plugins/footable/footable.all.min.js') !!}"></script> <!-- Tabla con despliegue de detalles-->
  <script src="{!! asset('js/plugins/validate/jquery.validate.min.js') !!}"></script> <!-- Validador de form directo-->

  <!-- Ladda   para botones con spinners-->
  <script src="{!! asset('js/plugins/ladda/spin.min.js') !!}"></script>
  <script src="{!! asset('js/plugins/ladda/ladda.min.js') !!}"></script>
  <script src="{!! asset('js/plugins/ladda/ladda.jquery.min.js') !!}"></script>

  <!-- Custom and plugin javascript -->
  <script src="{!! asset('js/inspinia.js') !!}"></script>
  <script src="{!! asset('js/plugins/pace/pace.min.js') !!}"></script>

@section('scripts')
    <script>
        function formatcurrency(n) {
            return n.toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
        }
    </script>
@yield('mijava')
@show

</body>
</html>
