<?php use \App\Models\OrdenesCompra;  ?>
@extends('layouts.app')
@section('title', 'Listado de Ordenes de Compra')
@section('content')

<link href="{{ asset('css/plugins/carousel/owl.carousel.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/owl.theme.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/magnific-popup.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/plugins/carousel/animate.css') }}" rel="stylesheet">
<!-- <link href="{{ asset('css/plugins/carousel/style.css') }}" rel="stylesheet">  -->

<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-8">
        <h2>Teledata ERP</h2>
        <ol class="breadcrumb">
            <li>
                <a href="index.html">Home</a>
            </li>
            <li>
                <a>Órdenes Compra</a>
            </li>
            <li class="active">
                <strong>Lista Órdenes Compra</strong>
            </li>
        </ol>
    </div>
    <div class="col-lg-4">
        <div class="head-list" style="padding: 10px;">
            <a href="{{ url('/ocs/create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Nueva Órden de Compra </a>
        </div>
    </div>
    <div class="row col-lg-12">
    @if(old('msg'))
        <div class="alert alert-success">
            {{old('msg')}}
        </div>
    @endif
    </div>
</div>

<div class="container-fluid">
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Listado de Órdenes de Compra</h2>
		</div>
		<div class="col-lg-3">

		</div>
	</div>

	<hr class="hr-sin-top" style="border: 1px solid #1ab394">

	@include('layouts.message')
	@include('ordenes_compra.modales.lista_productos')
	@include('ordenes_compra.modales.comentarios')
	@include('ticket_ot.modal_cierre_ot')

    @if ((@Auth::user()->tipo_usuario ==1)|| (@Auth::user()->tipo_usuario ==0))
        @include('ticket_ot.modal_cerrar_ot')
    @endif

    <div  class="table-responsive">
	    <table class="table table-bordered dataTabless">
        <thead>
    		<tr>
    			<th> N° OC.</th>
    			<th> Fecha </th>
    			<th> Usuario </th>
    			<th> Proveedor</th>
                <th> Condiciones</th>
    			<th> Detalle </th>
                <th> Total </th>
                <th> Estado </th>
    			<th> Opciones </th>
    		</tr>
        </thead>
        <tbody>
		@foreach ($data as $row)
    		<tr>
    			<td> {{ @$row->id }}
                    @if ($row->estado_oc  >= OrdenesCompra::STATUS_APROBADA2)
                        <a class="fa fa-eye" href="{{ route('ocs.show', $row->id) }}" target=”_blank” title="VER"></a>
                    @endif
                </td>
    			<td> {{ date('d-m-Y H:i', strtotime(@$row->fecha_oc)) }} </td>
    			<td> {{ @$row->usuario_creador->nombre }} </td>
    			<td> {{ @$row->proveedores->nombre }} </td>
                <td> {{ @$row->condiciones->nombre }} </td>
    			<td> {{ @$row->oc_detalle->count() }} <i class="productos fa fa-eye" attr="{{ $row->id }}"></i> </td>
                <td> {{ @$row->total }} </td>
    			<td>
                    <span class="{{ @$row->badgesName() }}">
                        {{ @$row->statusName() }}
                    </span>
                </td>
    			<td>                    
    				{{@$row->getCantComments($row->id)}}<a class="btn-sm fa fa-comments" attr="{{ $row->id }}" crea="{{ @$row->usuario_creador->nombre  }}" fecha="{{ @$row->fecha_solicitud }}" est="{{ $row->statusName() }}" title="COMENTARIOS"></a>

    				@if ($row->estado_oc  <= OrdenesCompra::STATUS_APROBADA2)
                        <a class="btn-sm fa fa-edit" href="{{ route('ocs.edit', $row->id) }}" title="EDITAR"></a>
    				@endif

    			</td>
    		</tr>
		@endforeach
        </tbody>
	</table>
    </div>
	{!! $data->links() !!}
	<p class="text-center text-primary"><small> -- . -- </small></p>

</div>
@endsection

@section('mijava')
<script src="{{ asset('js/plugins/carousel/owl.carousel.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/jquery.easing.1.3.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/custom.js') }}"></script>

<script type="text/javascript">

    $(document).ready(function(){
        $('.dataTabless').DataTable({
            pageLength: 25,
            responsive: true,
            order: [[0, "desc"]],
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                {extend: 'excel', title: 'Solicitudes de Órdenes de Compra Teledata'},
                {extend: 'pdf', title: 'Solicitudes de Órdenes de Compra Teledata'},
                {extend: 'print',
                    customize: function (win){
                        $(win.document.body).addClass('white-bg');
                        $(win.document.body).css('font-size', '10px');

                        $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');
                    }
                }
            ],
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });

        var l = $( '.ladda-button' ).ladda();

        $('.modal:has(.carousel)').on('shown', function() {
          var $carousel = $(this).find('.carousel');

          if ($carousel.data('carousel') && $carousel.data('carousel').sliding) {
            $carousel.find('.active').trigger($.support.transition.end);
          }
        })
    });


    $(document).on('click', '.productos', function() {
        $('#modal-productos').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        $(".nro_soli").html(id);

        var url = "{{ url('ocs/productos') }}/"+id;
        try{
            tablita = $('#tabla_ver_productos').DataTable({
            	"autoWidth": false,
            	"destroy": true,
            	"paging": true,
        		"searching": true,
    	        "processing": true,
    	        "serverSide": false,
    	        "order": [[1, 'asc']],
    	        "ajax": url,
    	        "columns": [
    	                    { data: 'cantidad', name: 'cantidad', width: '10% !important' },
    	                    { data: 'productos_id', name: 'productos_id', width: '30% !important'},
                            { data: 'producto_nombre', name: 'producto_nombre', width: '30% !important'},
    	                 ],
    	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
    	    });
        } catch (e){
            console.error(e);
        }
    });

    $(document).on('click', '.fa-comments', function() {
        $('#modal-comentarios').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        $(".crea").html($(this).attr('crea'));
        $(".fecha").html($(this).attr('fecha'));
        $(".est").html($(this).attr('est'));

        var url = "{{ url('ocs/comentarios') }}/"+id;
        tablita = $('#tabla_ver_comentarios').DataTable({
        	"autoWidth": false,
        	"destroy": true,
        	"paging": true,
    		"searching": true,
	        "processing": true,
	        "serverSide": false,
	        "order": [[0, 'desc']],
	        "ajax": url,
	        "columns": [
	                    { data: 'created_at', name: 'created_at', width: '15% !important' },
	                    { data: 'usuarios_id', name: 'usuarios_id', width: '20% !important'},
                        { data: 'tipo', name: 'tipo', width: '10% !important'},
	                    { data: 'comentario', name: 'comentario', width: '55% !important'},
	                 ],
	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
	    });
    });

</script>
@stop