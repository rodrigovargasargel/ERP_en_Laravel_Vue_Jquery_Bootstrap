@extends('layouts.app')
@section('title', 'Editar Solicitud de Orden de Compra')
@section('content')
<?php use \App\Models\OcSolicitud;  ?>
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
	                <strong>Editar Solicitud de OC </strong>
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
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Editar Solicitud de Órden de Compra N° {{$data->id}}</h2>
		</div>
		<div class="col-lg-3">

		</div>
	</div>

	<hr class="hr-sin-top" style="border: 1px solid #1ab394">

	@include('layouts.message')
	<form action="{{ route('solicitudes.update', $data->id) }}" method="POST">
		@csrf
		@method('PUT')
		<div class="row">
			<div class="col-xs-6 col-sm-2 col-md-2">
				<strong> Fecha solicitud:</strong>
				<p> {{ $data->fecha_solicitud }} </p>
			</div>
			<div class="col-xs-6 col-sm-3 col-md-3">
				<strong> Usuario creador:</strong>
				<p> {{ @$data->usuario_creador->nombre }} </p>
			</div>
			<div class="col-xs-12 col-sm-5 col-md-5">
				<strong> * Proveedor:</strong>
				<select name="proveedor" class="form-control proveedor">
	                @foreach($proveedores as $fila )
	                    <option value="{{$fila->id}}" 
	                    	@if (collect(old('proveedor'))->contains($fila->id))
	                    		selected
	                    	@else
	                    		{{ @$data->mantenedor_proveedores_id == $fila->id ? 'selected' : '' }} 
	                    	@endif
	                    > 
	                    	{{ @$fila->rut }}-{{ @$fila->dv }} | {{@$fila->nombre}}
	                    </option>
	                @endforeach
	            </select>
			</div>
		</div>
		<div class="row">
			<div class="col-xs-4 col-sm-2 col-md-2">
				<strong> Estado:</strong>

				@if ($data->estado_solicitud < OcSolicitud::STATUS_OC_PARCIAL)
					@if (( @Auth::user()->nivel_oc == 2 ))
						<select style="width:100%" name="estado_solicitud" class="form-control">
							@foreach(\App\Models\OcSolicitud::availableStatus() as $key => $value )
								@if ($key < OcSolicitud::STATUS_OC_PARCIAL)
		                        	<option value="{{$key}}" {{ ($data->estado_solicitud == $key) ? 'selected' : '' }}> {{ $value }} </option>
		                        @endif
		                    @endforeach
		                </select>
		            @elseif ($data->usuarios_crea == @Auth::user()->id)
						@if ($data->estado_solicitud < OcSolicitud::STATUS_APROBADA)
							<select style="width:100%" name="estado_solicitud" class="form-control">
								@foreach(\App\Models\OcSolicitud::availableStatus() as $key => $value )
									@if ($key < OcSolicitud::STATUS_APROBADA)
			                        	<option value="{{$key}}" {{ ($data->estado_solicitud == $key) ? 'selected' : '' }}> {{ $value }} </option>
			                        @endif
			                    @endforeach
		                    </select>
						@else
							<p> {{ @$data->statusName() }} </p>
						@endif
					@else
						<p> {{ @$data->statusName() }} </p>
					@endif
				@else
					<p> {{ @$data->statusName() }} </p>
				@endif

			</div>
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
			@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_solicitud == OcSolicitud::STATUS_CREADA))
				<div class="col-xs-12 col-sm-7 col-md-7">
					<strong> Observación:</strong>
					<input type="text" name="observaciones" class="form-control" value="{{ old('observaciones') != null ? old('observaciones') : $data->observaciones }}">
				</div>
			@else
				<div class="col-xs-12 col-sm-7 col-md-7">
					<strong> Observación Solicitud:</strong>
					<p> {{ @$data->observaciones }} </p>
				</div>
				<div class="col-xs-12 col-sm-12 col-md-12">
					<strong> * Observación / Comentario:</strong>
					<input type="text" name="observaciones" class="form-control" value="{{ old('observaciones') }}">
				</div>

			@endif
		</div>

		<hr>

		@csrf
		<div class="row">
			<div class="col-xs-12 col-sm-12 col-md-12 bordecitoh">
				<p> <span class="col-xs-8 col-sm-8 col-md-9"><b> Listado de equipos / materiales : </b> </span><span class="col-xs-4 col-sm-3 col-md-3"><b> Cantidad </b> </span> </p>
				<hr>
				@php ( $filas_visibles = $detalle->count() )
				@php ( $x = 0 )
				@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_solicitud < OcSolicitud::STATUS_APROBADA))
					@foreach ($detalle as $value)
						<div class="row show" id="filita_{{ $x }}">
							<div class="col-xs-12 col-sm-4 col-md-5">
								<div class="form-group sin-bottom">
									<select style="width:100%" name="equipo[{{ $x }}]" id="equipo_{{ $x }}" class="form-control equipo">
				                        <option value=""> -- Escriba y/o seleccione producto -- </option>
				                        @foreach($equipos as $fila )
				                            <option value="{{$fila->id}}" {{ ($value->productos_id == $fila->id) ? 'selected' : '' }}> {{ @$fila->descripcion. " " . @$fila->marca->nombre . " " . @$fila->modelo->nombre }} </option>
				                        @endforeach
				                    </select>
								</div>
								<input type="hidden" name="detalle[{{ $x }}]" value="{{ $value->id }}" class="form-control">
							</div>
							<div class="col-xs-12 col-sm-4 col-md-4">
								<div class="form-group sin-bottom">
									<input type="text" id="producto_{{ $x }}" name="producto[{{ $x }}]" value="{{ old('producto.'.$x) != null ? old('producto.'.$x) : $value->producto_nombre }}" class="form-control" placeholder="Descripción adicional">
								</div>
							</div>
							<div class="col-xs-6 col-sm-2 col-md-1">
								<div class="form-group sin-bottom">
									<input type="text" id="cantidad_{{ $x }}" name="cantidad[{{ $x }}]" value="{{ old('cantidad.'.$x) != null ? old('cantidad.'.$x) : $value->cantidad }}" class="form-control" placeholder="1" title="Debe ingresar cantidad de equipos, si deja vacío se eliminará la fila">
								</div>
							</div>
							<div class="col-xs-6 col-sm-2 col-md-1">
							@if ( ( $x + 1 ) >= $filas_visibles )
								<div class="btn btn-success btn-sm mas2" id="mas_{{$x}}" fila="{{$x}}">
									<b>+</b>
								</div>
								<div class="btn btn-danger btn-sm menos" id="menos_{{$x}}" fila="{{$x}}">
									<b>-</b>
								</div>
							@else
								<div class="btn btn-danger btn-sm menos" id="menos_{{$x}}" fila="{{$x}}">
									<b>-</b>
								</div>
							@endif
							</div>
						</div>
						@php ( $x++ )
					@endforeach

					@if($x == 0)
						<div class="row show" id="filita_{{ $x }}">
							<div class="col-xs-12 col-sm-4 col-md-5">

								<div class="form-group sin-bottom">
									<select style="width:100%" name="equipo[{{ $x }}]" class="form-control equipo">
				                        <option value=""> -- Escriba y/o seleccione producto -- </option>
				                        @foreach($equipos as $fila )
				                            <option value="{{$fila->id}}" {{ old('equipo.'.$x) == $fila->id ? 'selected' : '' }}>{{ @$fila->marca->nombre}} {{@$fila->modelo->nombre}}</option>
				                        @endforeach
				                    </select>
								</div>
							</div>
							<div class="col-xs-12 col-sm-4 col-md-4">
								<div class="form-group sin-bottom">
									<input type="text" id="producto_{{ $x }}" name="producto[{{ $x }}]" value="{{ old('producto.'.$x) }}" class="form-control" placeholder="Descripción adicional">
								</div>
							</div>
							<div class="col-xs-6 col-sm-2 col-md-1">
								<div class="form-group sin-bottom">
									<input type="text" id="cantidad_{{ $x }}" name="cantidad[{{ $x }}]" value="{{ old('cantidad.'.$x) }}" class="form-control" placeholder="00">
								</div>
							</div>
							<div class="col-xs-6 col-sm-2 col-md-1">
								<div class="btn btn-success btn-sm mas2" id="mas_{{$x}}" fila="{{$x}}">
									+
								</div>
							</div>
						</div>
						@php ( $x++ )
					@endif

					@for ($i = $x; $i < 15; $i++)
						<div class="row hidden" id="filita_{{ $i }}">
							<div class="col-xs-12 col-sm-4 col-md-5">
								<div class="form-group sin-bottom">
									<select style="width:100%" name="equipo[{{ $i }}]" class="form-control equipo">
				                        <option value=""> -- Escriba y/o seleccione producto -- </option>
				                        @foreach($equipos as $fila )
				                            <option value="{{$fila->id}}" {{ old('equipo.'.$i) == $fila->id ? 'selected' : '' }}>{{ @$fila->marca->nombre}} {{@$fila->modelo->nombre}}</option>
				                        @endforeach
				                    </select>
								</div>
							</div>
							<div class="col-xs-12 col-sm-4 col-md-4">
								<div class="form-group sin-bottom">
									<input type="text" id="producto_{{ $i }}" name="producto[{{ $i }}]" value="{{ old('producto.'.$i) }}" class="form-control" placeholder="Descripción adicional">
								</div>
							</div>
							<div class="col-xs-6 col-sm-2 col-md-1">
								<div class="form-group sin-bottom">
									<input type="text" id="cantidad_{{ $i }}" name="cantidad[{{ $i }}]" value="{{ old('cantidad.'.$i) }}" class="form-control" placeholder="00">
								</div>
							</div>
							<div class="col-xs-6 col-sm-2 col-md-1">
								<div class="btn btn-success btn-sm mas2" id="mas_{{$i}}" fila="{{$i}}">
									+
								</div>
							</div>
						</div>
					@endfor
				@else
					@foreach ($detalle as $value)
						<div class="row show" id="filita_{{ $x }}">
							<div class="col-xs-12 col-sm-4 col-md-5">
								<div class="form-group sin-bottom">
									<li>
										{{ @$value->productos->descripcion. " " . @$value->productos->marca->nombre . " " . @$value->productos->modelo->nombre }}
									</li>
								</div>
							</div>
							<div class="col-xs-12 col-sm-4 col-md-4">
								<div class="form-group sin-bottom">
									{{ $value->producto_nombre }}
								</div>
							</div>
							<div class="col-xs-6 col-sm-2 col-md-1">
								<div class="form-group sin-bottom">
									{{ $value->cantidad }}
								</div>
							</div>							
						</div>
						<hr class="hr-sin-top">
					@endforeach
				@endif
			</div>
		</div>
		<hr>
		<div class="row">
			<div class="col-xs-12 col-sm-12 col-md-12 text-center">
				<button type="submit" class="ladda-button btn btn-primary"  data-style="expand-left">Grabar</button>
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

	    	$('.mas2').click(function(e){
	    		let fila = $(e.target).attr('fila');
	    		let sigue = parseInt(fila) + 1;
	    		let campo1 = document.getElementById('filita_'+fila);
	    		let campo2 = document.getElementById('filita_'+sigue);
	    		let campo3 = document.getElementById('mas_'+sigue);
	    		$(this).removeClass("show").addClass("hidden");
	    		$('#cantidad_'+sigue).val("1");
	    		campo2.classList.remove("hidden");
		    	campo2.classList.add("show");
		    	console.log(sigue);
		    	if (sigue > 13){
	    			campo3.classList.remove("show");
		    		campo3.classList.add("hidden");
	    		}
	    	});

	    	$('.menos').click(function(e){
	    		let fila = $(e.target).attr('fila');
	    		$("#cantidad_"+fila).val("");
	    		$("#producto_"+fila).val("");
	    		$('#equipo_'+fila+' option[value=""]').attr("selected", true);
	    		$('#equipo_'+fila).trigger('change.select2');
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