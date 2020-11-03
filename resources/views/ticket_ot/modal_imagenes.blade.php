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

	<div class="col-lg-12">
		<div class="row">
			<div class="col-lg-12"> <b> Imágenes </b> </div>
		</div>
	  	<div class="row">
	  		<section id="screenshots" class="pattern01">
	  			<div class="container">
					<div id="shoots" class="owl-carousel owl-theme" >
		            @foreach($imagenes as $img )
		            	@if ($img->extension == 'jpeg' || $img->extension == 'jpg' || $img->extension == 'png')
			            	<div class="item">
			            		<a class="lightbox" href="{{url('/')}}/storage{{$img->path}}">
			            			<img src="{{url('/')}}/storage{{$img->path}}" alt="" class="img-responsive" style="max-width:300px; max-height:300px;">
			            			<p class="text-center">{{$img->getTipoImagen($img->tipo_imagen)}}</p>
			            		</a>
			            	</div>
			            @endif
		            @endforeach
	          	</div>
	         </div>
         </section>
	  	</div>
	</div>

	<div class="col-lg-12">
		<div class="row">
			<div class="col-lg-12"> <b> Archivos </b> </div>
		</div>
         @foreach($imagenes as $img )
         	@if ($img->extension == 'pdf')
            	<div class="col-lg-4">
            		<a class="fa fa-file-pdf-o" href="{{url('/')}}/storage{{$img->path}}">
            			<img src="{{url('/')}}/storage{{$img->path}}" alt="" >{{$img->getTipoImagen($img->tipo_imagen)}}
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
@stop