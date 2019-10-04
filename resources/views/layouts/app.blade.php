<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" type="image/png" href="img/teledata_ico.ico"/>
    <title>TELEDATA ERP - @yield('title') </title>

    <link href="{!! asset('css/bootstrap.min.css') !!}" rel="stylesheet">
    <link href="{!! asset('css/animate.css') !!}" rel="stylesheet">
    <link href="{!! asset('css/style.css') !!}" rel="stylesheet">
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

    <link rel="stylesheet" href="{!! asset('css/vendor.css') !!}" />
    <link rel="stylesheet" href="{!! asset('css/app.css') !!}" />

</head>
<body>

  <!-- Wrapper-->
    <div id="wrapper">

        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Page wraper -->
        <div id="page-wrapper" class="gray-bg">

            <!-- Page wrapper -->
            @include('layouts.topnavbar')

            <!-- Main view  -->
            @yield('content')


            <!-- Footer -->
            @include('layouts.footer')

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
  <script src="{!! asset('/plugins/pace/pace.min.js') !!}"></script>
  <script src="{!! asset('plugins/sweetalert/sweetalert.min.js') !!}"></script>

  <script src="{!! asset('js/plugins/dataTables/datatables.min.js') !!}"></script>

  <!-- Custom and plugin javascript -->
  <script src="{!! asset('js/inspinia.js') !!}"></script>
  <script src="{!! asset('js/plugins/pace/pace.min.js') !!}"></script>

@section('scripts')
@yield('mijava')
@show

</body>
</html>
