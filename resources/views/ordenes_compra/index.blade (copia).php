<?php use \App\Models\OrdenesCompra;  ?>
@extends('layouts.app')
@section('title', 'Listado de Ordenes de Compra')
@section('content')

<link href="{{ asset('css/plugins/carousel/owl.carousel.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/owl.theme.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/magnific-popup.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/plugins/carousel/animate.css') }}" rel="stylesheet">
<link href="{!! asset('css/plugins/select2/select2.min.css') !!}" rel="stylesheet" />
<style type="text/css">.hr-sin-top{margin-top: 0px} .bordecitoh{ border-left: solid 2px rgb(26, 179, 148);}
.select2-close-mask{z-index: 2099;} .select2-dropdown{z-index: 3051;}</style>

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
        @if (@Auth::user()->nivel_oc > 1)
            <div class="head-list" style="padding: 10px;">
                <a class="btn btn-primary crea-oc"><i class="fa fa-plus crea-oc"></i> Nueva Órden de Compra </a>
            </div>
        @endif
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
    @include('ordenes_compra.modales.envia_oc')
    @if (@Auth::user()->nivel_oc > 1)
        @include('ordenes_compra.modales.create')
    @endif
    <div class="row">
        <form name="filtro" method="post" action="{{ url('/ocs/filtro') }}">
            <div class="col-md-6 pull-right ">
                {{csrf_field()}}
                <select class="selectpicker form-control " style="border-color: green;" name="status" id="status" data-live-search="true" onchange="this.form.submit()">
                    <option value="">- Desde aquí puede filtrar por estado de Orden de Compra -</option>
                    @foreach(\App\Models\OrdenesCompra::availableStatus() as $key => $value )
                        <option value="{{$key}}"
                            @if (isset($filtro) && ($filtro == $key))
                                selected
                            @endif
                        > 
                            {{ $value }} 
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <div class="row">
        &nbsp;
    </div>

    <div  class="table-responsive">
	    <table class="table table-bordered dataTabless">
        <thead>
    		<tr>
    			<th> N° OC.</th>
    			<th> Fecha </th>
    			<th> Creado Por</th>
                <th> Área </th>
    			<th> Proveedor</th>
                <th> Condiciones</th>
    			<th> Detalle </th>
                <th> Descuento </th>
                <th> Neto </th>
                <th> Total </th>
                <th> Estado </th>
                <th> Pagado ($)</th>
    			<th> Opciones </th>
    		</tr>
        </thead>
        <tbody>
		@foreach ($data as $row)
            <?php
                   if(($row->pagada != null)&&($row->pagada != "NO"))
                       $pagado="SI";
                   else
                       $pagado= "NO";
                    ?>
    		<tr>
    			<td> {{ @$row->id }}
                    @if ($row->estado_oc  >= OrdenesCompra::STATUS_APROBADA2)
                        <a class="fa fa-file-pdf-o" href="{{ route('ocs.show', $row->id) }}" target=”_blank” title="VER"></a>
                    @endif
                </td>
    			<td> {{ date('d-m-Y H:i', strtotime(@$row->fecha_oc)) }} </td>
    			<td> {{ @$row->usuario_creador->nombre }} </td>
                <td> {{ @$row->usuario_creador->area->nombre }} </td>
    			<td> {{ @$row->proveedores->nombre }} </td>
                <td> {{ @$row->condiciones->nombre }} </td>
    			<td> {{ @$row->oc_detalle->count() }} <i class="productos fa fa-eye" attr="{{ $row->id }}"></i> </td>
                <td class="text-right"> {{ @$row->descuento }}</td> <!-- number_format( @$row->descuento,0,',','.') -->
                <td class="text-right"> {{ @$row->neto }}</td> <!-- number_format( @$row->neto,0,',','.') -->
                <td class="text-right"> {{ @$row->total }} </td> <!--  number_format( @$row->total,0,',','.')-->
     			<td>
                    <span class="{{ @$row->badgesName() }}">
                        {{ @$row->statusName() }}
                    </span>
                </td>
                @if ((@Auth::user()->id == $row->usuarios_crea ) )
                    <td>
                    <select name="sel_pagado{{ @$row->id }}" id="sel_pagado{{ @$row->id }}" onchange="cambia_pagado({{ @$row->id }})">
                        <option value="NO"  {{ $pagado == 'NO' ? 'selected' : ''}} >NO</option>
                        <option value="SI"  {{ $pagado == 'SI' ? 'selected' : ''}} >SI</option>
                        <option value="PARCIAL"  {{ $pagado == 'PARCIAL' ? 'selected' : ''}} >PARCIAL</option>


                    </select>
                        <div id="div{{$row->id}}"></div>
                    </td>
                @else
                    <td>{{$pagado}}</td>

                @endif

    			<td>                    
    				{{@$row->getCantComments($row->id)}}<a class="btn-sm fa fa-comments" attr="{{ $row->id }}" crea="{{ @$row->usuario_creador->nombre  }}" fecha="{{ @$row->fecha_solicitud }}" est="{{ $row->statusName() }}" title="COMENTARIOS"></a>

    				@if ($row->estado_oc  <= OrdenesCompra::STATUS_APROBADA2)
                        <a class="btn-sm fa fa-edit" href="{{ route('ocs.edit', $row->id) }}" title="EDITAR"></a>
    				@endif
                    @if (($row->estado_oc  == OrdenesCompra::STATUS_APROBADA2) && ((@Auth::user()->id == $row->usuarios_crea ) || (@Auth::user()->nivel_oc > 3) || (@Auth::user()->nivel_oc > 4)))
                        <a class="btn-sm enviar fa fa-send" attr="{{ $row->id }}" crea="{{ @$row->usuario_creador->nombre  }}" fecha="{{ @$row->fecha_solicitud }}" est="{{ $row->statusName() }}" prov="{{ @$row->proveedores->nombre }}" email="{{ @$row->proveedores->correo }}"  title="ENVIAR POR EMAIL"></a>
                    @endif
    			</td>
    		</tr>
		@endforeach
        </tbody>
	</table>
    </div>
	<p class="text-center text-primary"><small> -- . -- </small></p>

</div>
@endsection

@section('mijava')
<script src="{{ asset('js/plugins/carousel/owl.carousel.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/jquery.easing.1.3.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/custom.js') }}"></script>

<script type="text/javascript">
    function cambia_pagado(id){
        var valor = $('#sel_pagado'+id).val();
     //   var valor=$('select[id=sel_pagado]').val();
       console.log('id OC:  '+id+ ' Pagado = '+valor);


        if ((valor != "")&&(valor!=null)){
            $('#div'+id).html('Guardando..');
            $.ajax({

                url: '/ocs/pagado/'+id+'/'+valor,
                type: "GET",

                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (data) {
                    console.log(data.Success);
                    // $('#form_archivos').trigger("reset");
                    //  swal("OK", "Registro Guardado", "success");
                    if (data.Success===true)
                        $('#div'+id).html('OK -> '+ '"'+ valor+'"');
                    else
                        $('#div'+id).html('Err');
                    //  location.reload();

                },
                error: function (data) {

                    swal("ERROR", "NO se guardo el registro de pago!", "error");
                    $('#div'+id).html('Error');

                }
            })
        }

    }
    $(document).ready(function(){
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });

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
        });

        $('.proveedor').select2({
            dropdownParent: $('#modal-create'),
            tags: false,
            selectOnClose: true,
        });

        $('.bodega').select2({
            dropdownParent: $('#modal-create'),
            tags: false,
            selectOnClose: true,
        });
        
    });


    $(document).on('click', '.productos', function() {
        $('#modal-productos').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        $(".nro_oc").html(id);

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

    $(document).on('click', '.enviar', function() {
        var id = $(this).attr('attr');
        var url = "{{ url('ocs/sending') }}/"+id;
        console.log(url);
        swal({ 
                title: "¿Seguro(a) que deseas enviar esta OC Nro " + id + "?", 
                text: "Proveedor: " + $(this).attr('prov') + " email: " + $(this).attr('email'), 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                //cancelButtonColor: "#23C6C8",
                //confirmButtonColor: "#DD6B55", 
                confirmButtonText: "Enviar OC!", 
                closeOnConfirm: true,
                closeOnCancel: true,
            },
            function(isConfirm){
                if(isConfirm){
                    $.ajax({
                        url: url,
                        type: 'GET',
                        //data: form,
                        success: function(response) {
                            if (response != 'error') {
                                setTimeout('location.reload()', 3000);
                                bootbox.alert(response.data);
                            } else {
                                bootbox.alert(response.data);
                            }
                        }
                    });
                }
            }
        );
    });

    $(document).on('click', '.crea-oc', function() {
        $('#modal-create').modal('show');
    });

    $(document).on('click', '.save-oc', function() {
        var formElement = document.getElementById("form-crea-oc");
        var formData = new FormData(formElement);
        //console.log('filas',filas,'personitas',personitas);
        $.ajax({
            type: 'POST',
            dataType : 'json',
            url: "{{route('ocs.store')}}",
            data: formData,
            processData: false,
            contentType: false,
            success : function(json) {
                console.log('respuesta',json);
                window.location.href = "{{route('ocs.store')}}/"+json.data+"/edit"  ;
                //location.reload();
            },
            error : function(xhr, status) {
                //$('#loader_excel').addClass('hidden');
                $(".msge-create").removeClass("bg-success").removeClass("bg-warning").addClass("bg-warning");
                $(".msge-create").html("ERROR " + xhr.responseJSON.message);
                console.log(xhr.responseJSON);
                //$(".msge_importa").html(xhr.responseJSON.message);
                //alert('Disculpe, existió un problema');
            },
        });
    });


    $(document).on('click', '.fa-comments', function() {
        $('#modal-comentarios').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        $(".nro_oc").html(id);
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
	                    { data: 'usuarios_id', name: 'usuarios_id', width: '15% !important'},
                        { data: 'area_id', name: 'area_id', width: '10% !important'},
                        { data: 'tipo', name: 'tipo', width: '10% !important'},
	                    { data: 'comentario', name: 'comentario', width: '50% !important'},
	                 ],
	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
	    });
    });

</script>
@stop