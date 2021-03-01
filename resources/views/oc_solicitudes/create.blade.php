@extends('layouts.app')
@section('title', 'Creación de Solicitud de Orden de Compra')
@section('content')
<link href="{!! asset('css/plugins/select2/select2.min.css') !!}" rel="stylesheet" />
<style type="text/css">.hr-sin-top{margin-top: 0px}</style>

<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-md-10">
        <h2>Teledata ERP</h2>
        <div class="col-xs-9 col-sm-10 col-md-11">
	        <ol class="breadcrumb">
	            <li>
	                <a href="">Home</a>
	            </li>
	            <li>
	                <a>Ordenes Compra</a>
	            </li>
	            <li class="active">
	                <strong> Crear Nueva Solicitud de OC </strong>
	            </li>
	        </ol>
	    </div>
	    <div class="col-xs-3 col-sm-2 col-md-1">
			<a class="btn btn-link" href="{{ route('solicitudes.index') }}"> Volver</a>
		</div>
    </div>
</div>

<hr>

<div class="row wrapper wrapper-content animated fadeInRight" style="margin-top:-15px;">
	@include('layouts.message')
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Crear Solicitud de Órden de Compra</h2>
		</div>
		<div class="col-lg-3">

		</div>
	</div>

	<hr class="hr-sin-top" style="border: 1px solid #1ab394">

	<form action="{{ route('solicitudes.store') }}" method="POST">
		@csrf
		<div class="row">
			<div class="col-xs-5 col-sm-3 col-md-3">
				<strong> Fecha:</strong>
				<p> {{ date("Y-m-d H:i")}} </p>
			</div>
			<div class="col-xs-7 col-sm-3 col-md-3">
				<strong> Usuario:</strong>
				<p> {{ @Auth::user()->nombre }} </p>
			</div>
			<div class="col-xs-12 col-sm-5 col-md-5">
				<strong> Proveedor:</strong>
				<select style="width:100%" name="proveedor" class="form-control proveedor">
                    <option value=""> -- Escriba y/o seleccione posible proveedor -- </option>
                    @foreach($proveedores as $fila )
                        <option value="{{$fila->id}}" {{ old('proveedor') == $fila->id ? 'selected' : '' }}>{{ @$fila->rut }}-{{ @$fila->dv }} {{@$fila->nombre}}</option>
                    @endforeach
                </select>
			</div>
		</div>
		<div class="row">
			<div class="col-xs-8 col-sm-3 col-md-3">
				<strong> Aprobar por:</strong>
				<select name="aprobador" class="form-control">
					@foreach($aprobadores as $fila )
                        <option value="{{$fila->id}}" 
                        	@if (collect(old('aprobador'))->contains($fila->id))
	                    		selected
	                    	@else
	                    		{{ @$data->usuarios_aprueba == $fila->id ? 'selected' : '' }} 
	                    	@endif
	                    >
                        	{{ $fila->nombre }} 
                        </option>
                    @endforeach
                </select>
			</div>
			<div class="col-xs-12 col-sm-8 col-md-8">
				<strong> * Observación:</strong>
				<input type="text" name="observaciones" class="form-control" value="{{old('observaciones')}}">
			</div>
		</div>
	
		<hr>

		@csrf
		<div class="row">

			<div class="col-xs-12 col-sm-12 col-md-10 bordecitoh">
				<div class="row">
					<p>
						<span class="col-xs-6 col-sm-4 col-md-4"><b> Equipos / materiales: </b> </span>
						<span class="col-xs-6 col-sm-5 col-md-5"><b> Detalle: </b> </span> 
						<span class="col-xs-4 col-sm-2 col-md-2"><b> Cantidad </b> </span>
					</p>
				</div>
				<hr class="hr-sin-top">
				@php ($filas_visibles = 5)
				@for ($i=0; $i < 15; $i++)
					<div class="row {{ ($i < $filas_visibles) ? 'show' : 'hidden' }}" id="filita{{ $i }}">
						<div class="col-xs-6 col-sm-4 col-md-4">

							<div class="form-group sin-bottom">
								<select style="width:100%" name="equipo[{{ $i }}]" class="form-control equipo">
			                        <option value=""> -- Escriba y/o seleccione equipo -- </option>
			                        @foreach($equipos as $fila )
			                            <option value="{{$fila->id}}" {{ old('equipo.'.$i) == $fila->id ? 'selected' : '' }}>{{ @$fila->descripcion. " " . @$fila->marca->nombre . " " . @$fila->modelo->nombre }}</option>
			                        @endforeach
			                    </select>
							</div>
						</div>
						<div class="col-xs-6 col-sm-5 col-md-5">
							<div class="form-group sin-bottom">
								<input type="text" name="producto[{{ $i }}]" value="{{ old('producto.'.$i) }}" class="form-control" placeholder="Descripción adicional">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-2">
							<div class="form-group sin-bottom">
								<input type="text" name="cantidad[{{ $i }}]" value="{{ old('cantidad.'.$i) }}" class="form-control" placeholder="cantidad">
							</div>
						</div>
						<div class="col-xs-2 col-sm-1 col-md-1">
							@if ($i >= 4)
								<div class="btn btn-success mas" id="mas-{{$i}}" fila="{{$i}}">
									+
								</div>
							@endif
						</div>
					</div>
				@endfor
			</div>
		</div>

		<hr>

		<div class="row">
			<div class="col-xs-12 col-sm-12 col-md-12 text-center">
				<button type="submit" class="ladda-button btn btn-default"  data-style="expand-left"><i class="fa fa-save"></i> Crear Solicitud</button>
			</div>
		</div>
	</form>
</div>
<p class="text-center text-primary"><small> -- . -- </small></p>
@endsection
   

@section('mijava')
	<style type="text/css">
		.bordecitoh{ border-left: solid 2px rgb(26, 179, 148);}

	</style>

	<script type="text/javascript">
	    $(document).ready(function() {
	    	$(window).keydown(function(event){
			    if(event.keyCode == 13) {
			      	event.preventDefault();
			      	return false;
			    }
			});

	    	$('.equipo').select2({
				tags: false,
				selectOnClose: true,
	    	});

	    	$('.proveedor').select2({
				tags: false,
				selectOnClose: true,
	    	});

	    	$('.mas').click(function(e){
	    		let fila = $(e.target).attr('fila');
	    		let sigue = parseInt(fila) + 1;
	    		let campo1 = document.getElementById('filita'+fila);
	    		let campo2 = document.getElementById('filita'+sigue);
	    		let campo3 = document.getElementById('mas-'+sigue);
	    		$(this).removeClass("show").addClass("hidden");
	    		campo2.classList.remove("hidden");
		    	campo2.classList.add("show");
		    	console.log(sigue);
		    	if (sigue > 8){
	    			campo3.classList.remove("show");
		    		campo3.classList.add("hidden");
	    		}
	    	});


            //************************* spinner button ****************************

            // Bind normal buttons
            Ladda.bind( '.ladda-button',{ timeout: 20000 });

            // Bind progress buttons and simulate loading progress
            Ladda.bind( '.progress-demo .ladda-button',{
                callback: function( instance ){
                    var progress = 0;
                    var interval = setInterval( function(){
                        progress = Math.min( progress + Math.random() * 0.1, 1 );
                        instance.setProgress( progress );

                        if( progress === 1 ){
                            instance.stop();
                            clearInterval( interval );
                        }
                    }, 20000 );
                }
            });


            var l = $( '.ladda-button-demo' ).ladda();

            l.click(function(){
                // Start loading
                l.ladda( 'start' );

                // Timeout example
                // Do something in backend and then stop ladda
                setTimeout(function(){
                    l.ladda('stop');
                },120000)


            });



        });

        
	</script>
@stop