@extends('layouts.app')
@section('title', 'Listado de OTs')
@section('content')

<link href="{{ asset('css/plugins/carousel/owl.carousel.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/owl.theme.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/magnific-popup.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/plugins/carousel/animate.css') }}" rel="stylesheet">
<!-- <link href="{{ asset('css/plugins/carousel/style.css') }}" rel="stylesheet">  -->
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-9">
			<h4 class="modal-title text-center">Imágenes Cierre OT -> Ticket {{$ot->ticket_id}} </h4>
		</div>
		<div class="col-lg-3">

		</div>
	</div>

	<hr class="hr-sin-top">

	<div class="row">
		<div class="col-xs-4 col-sm-2 col-md-2">
			<strong> Ticket de origen:</strong>
			<p> {{ $ticket->id }} </p>
			<input type="hidden" name="ticket_id" value="{{$ticket->id }}"/>
		</div>
		<div class="col-xs-4 col-sm-2 col-md-2">
			<strong> Tipo de Ticket:</strong>
			<p> {{ @$ticket->ticket_tipo->nombre }} </p>
		</div>
		<div class="col-xs-4 col-sm-2 col-md-2">
			<strong> Estación:</strong>
			<p> {{ @$ticket->servicios->estaciones->nombre }} </p>
		</div>
		<div class="col-xs-4 col-sm-2 col-md-2">
			<strong> Servicio:</strong>
			<p> {{ @$ticket->servicios->Codigo }} </p>
		</div>
		<div class="col-xs-8 col-sm-5 col-md-4">
			<strong> Cliente:</strong>
			<p> {{ @$ticket->clientes->nombre}} </p>
		</div>
	</div>

	<div class="row">
		
		<div class="col-xs-4 col-sm-2 col-md-2">
			<strong> Area:</strong>
			<p> {{ @$ticket->ticket_area->nombre}} </p>
		</div>
		<div class="col-xs-4 col-sm-2 col-md-2">
			<strong> * Fecha Visita:</strong>
			<p> {{ @$ticket->fecha_visita}} </p>
		</div>
		<div class="col-xs-4 col-sm-3 col-md-3">
			<strong> * Horario:</strong>
			<p> {{ @$ticket->ticket_horario->hora_desde != null ? @date("H:i", strtotime(@$ticket->ticket_horario->hora_desde)) : " " }} - 
			{{ @$ticket->ticket_horario->hora_hasta != null ? @date("H:i", strtotime(@$ticket->ticket_horario->hora_hasta)) : " " }}</p> 
		</div>

		<div class="col-xs-7 col-sm-3 col-md-3">
			<strong> * Técnico:</strong>
			<p> {{ @$ticket->tecnico->nombre}} </p>

		</div>
		<div class="col-xs-5 col-sm-2 col-md-2">
			<strong> * Estado OT:</strong>
			<p> {{ @$ot->ticket_estado->nombre}} </p>
		</div>
	</div>
	<hr>
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="row">
			<div class="col-lg-12"> <h3> Imágenes </h3> </div>
		</div>
	  	<div class="row">
	  		<section id="screenshots" class="pattern01">
	  			<!--<div class="container"> -->
					<div id="shoots" class="owl-carousel owl-theme" >
		            @foreach($imagenes as $img )
		            	@if ($img->extension == 'jpeg' || $img->extension == 'jpg' || $img->extension == 'png')
			            	<div class="item"><a class="borra_foto text-danger" title="Borrar Foto" id="{{@$img->id}}"> <i class=" text-danger fa fa-trash-o  "></i> Eliminar</a>
			            		<a class="lightbox" href="{{url('/')}}/storage{{$img->path}}">
			            			<img src="{{url('/')}}/storage{{$img->path}}" alt="" class="img-responsive" style="max-width:300px; max-height:300px;">
			            			<p class="text-center">{{ @$img->getTipoImagen($img->tipo_imagen)['tipo'] ." ". @$img->getTipoImagen($img->tipo_imagen)['nombre'] }}</p>
			            		</a>
			            	</div>
			            @endif
		            @endforeach
	          	</div>
	        <!-- </div>-->
         </section>
	  	</div>
	</div>

	<div class="col-lg-12">
		<div class="row">
			<div class="col-lg-12"> <h3> Archivos </h3> </div>
		</div>
         @foreach($imagenes as $img )
         	@if ($img->extension == 'pdf')
            	<div class="col-lg-4">
            		<a class="fa fa-file-pdf-o" href="{{url('/')}}/storage{{$img->path}}">
            			<img src="{{url('/')}}/storage{{$img->path}}" alt="" >{{ @$img->getTipoImagen($img->tipo_imagen)['tipo'] ." ". @$img->getTipoImagen($img->tipo_imagen)['nombre'] }}
            			<p class="text-center">{{$img->nombre}}</p>
            		</a>
            	</div>
            @endif
         @endforeach
	</div>
</div>
@endsection

@section('mijava')
	<script src="{{ asset('js/plugins/carousel/owl.carousel.js') }}"></script>
	<script src="{{ asset('js/plugins/carousel/jquery.magnific-popup.min.js') }}"></script>
	<script src="{{ asset('js/plugins/carousel/jquery.easing.1.3.js') }}"></script>
	<script src="{{ asset('js/plugins/carousel/custom.js') }}"></script>

	<script>
        $('.borra_foto').click(function () {
            // alert('hoola');
            //alert(this.id);
            var dis=this;

            swal({
                    title: "Espera!.. vas a eliminar la foto?",
                    text: "Tal ves te equivocaste al subir la imagen",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Sí, me equivoqué, borrar imagen",
                    cancelButtonText: "No, la imagen es correcta.",
                    closeOnConfirm: false,
                    closeOnCancel: false },
                function (isConfirm) {
                    if (isConfirm) {
                        //console.log('holaa: '+ (dis.name));
                        $.get("/ots/imagenes_del/"+dis.id+"", function (response) {
                            alert('Registro eliminado');
                            //$(dis).closest('tr').remove();

                        });
                        swal("Eliminado!", "Este registro ha sido eliminado.", "success");
                        location.reload();

                    } else {
                        swal("Cancelado", "Este registro aun sigue vigente :)", "error");
                    }
                });
        })
	</script>

@stop
