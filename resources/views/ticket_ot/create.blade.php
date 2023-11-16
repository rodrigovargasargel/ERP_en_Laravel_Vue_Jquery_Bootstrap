@extends('layouts.app')
@section('title', 'Creación de OTs')
@section('content')
<link href="{!! asset('css/plugins/select2/select2.min.css') !!}" rel="stylesheet" />

<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-md-10">
        <h2>Teledata ERP</h2>
        <div class="col-xs-9 col-sm-10 col-md-11">
	        <ol class="breadcrumb">
	            <li>
	                <a href="">Home</a>
	            </li>
	            <li>
	                <a>Mantenedores</a>
	            </li>
	            <li class="active">
	                <strong> Crear Nueva OT </strong>
	            </li>
	        </ol>
	    </div>
	    <div class="col-xs-3 col-sm-2 col-md-1">
			<a class="btn btn-link" href="{{ route('ots.index') }}"> Volver</a>
		</div>
    </div>
</div>

<hr>

<div class="row wrapper wrapper-content animated fadeInRight" style="margin-top:-15px;">
	@include('layouts.message')

	<form action="{{ route('ots.store') }}" method="POST">
		@csrf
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
				<p> {{ @$ticket->estacion->nombre }} </p>
			</div>
			<div class="col-xs-4 col-sm-2 col-md-2">
				<strong> Servicio:</strong>
				<p> {{ @$ticket->servicios->Codigo }} </p>
			</div>
			<div class="col-xs-8 col-sm-4 col-md-4">
				<strong> Cliente:</strong>
				<p> {{ @$ticket->clientes->nombre}} </p>
			</div>			
		</div>
		<hr>
		<div class="row">
			
			<div class="col-xs-5 col-sm-2 col-md-2">
				<strong> Area:</strong>
				<p> {{ @$ticket->ticket_area->nombre}} </p>
			</div>
			
			<div class="col-xs-7 col-sm-3 col-md-3">
				<strong> * Fecha Visita:</strong>
				<div class="form-group ">
					<input type="date" name="fecha_visita" class="form-control" value="{{ (old('fecha_visita') != null) ? old('fecha_visita') : $ticket->fecha_visita }}">
				</div>
			</div>
			<div class="col-xs-5 col-sm-3 col-md-3">
				<strong> * Horario:</strong>
				<select name="ticket_horarios_id" class="form-control ticket_horarios_id">
	                @foreach($horarios as $fila )
	                    <option value="{{$fila->id}}" 
	                    	@if (collect(old('ticket_horarios_id'))->contains($fila->id))
	                    		selected
	                    	@else
	                    		{{ @$ticket->ticket_horarios_id == $fila->id ? 'selected' : '' }} 
	                    	@endif
	                    > 
	                    	{{ @date("H:i", @strtotime($fila->hora_desde)) }} - {{ @date("H:i", @strtotime($fila->hora_hasta)) }} 
	                    </option>
	                @endforeach
	            </select>
			</div>
			<div class="col-xs-7 col-sm-4 col-md-4">
				<strong> * Técnico:</strong>
				<select name="tecnico" class="form-control usuario_id">
	                @foreach($tecnicos as $fila )
	                    <option value="{{$fila->id}}"
	                    	@if (collect(old('tecnico'))->contains($fila->id))
	                    		selected
	                    	@else
	                    		{{ ($ticket->tecnico_id == $fila->id ) ? 'selected' : '' }} 
	                    	@endif
	                    > {{ $fila->nombre }} </option>
	                @endforeach
	            </select>
			</div>
		</div>
		<div class="row">
			<div class="col-xs-6 col-sm-3 col-md-2">
				<strong> Latitud:</strong>
				<div class="form-group ">
					<input type="text" name="latitud" id="latitud" class="form-control coordenaditas" value="{{ (old('latitud') != null) ? old('latitud') : $ticket->latitud }}">
					<input type="hidden" name="latitudh" id="latitudh" value="{{ $ticket->latitud }}">
					<input type="hidden" name="servicio" id="servicio" value="{{ @$ticket->servicios->Id }}">
				</div>
			</div>
			<div class="col-xs-6 col-sm-3 col-md-2">
				<strong> Longitud:</strong>
				<div class="form-group ">
					<input type="text" name="longitud" id="longitud" class="form-control coordenaditas" value="{{ (old('longitud') != null) ? old('longitud') : $ticket->longitud }}">
					<input type="hidden" name="longitudh"  id="longitudh" value="{{ $ticket->longitud }}">
				</div>
			</div>
			<div class="col-xs-12 col-sm-6 col-md-8">
				<strong> Datos de Contacto (Nombre, teléfono, direccion):</strong>
				<div class="form-group ">
					<input type="text" name="descripcion" class="form-control" value="{{ old('descripcion') }}">
				</div>
			</div>
		
			<div class="col-xs-12 col-sm-6 col-md-8">
				<strong class="text-danger"> Instruccion especial:</strong>
				<div class="form-group ">
			<textarea style="border-color: green;" name="instruccion_especial" id="instruccion_especial" cols=10 rows="5"  class="form-control" value="{{ old('instruccion_especial') }}">{{ old('instruccion_especial') }}
			</textarea>
			<div><label class="cacteres"><text class="text-info">1500</text></label> Caracteres</div>
				</div>
			</div>
			
		</div>

		<hr>

		@csrf
		<div class="row">
			<div class="col-xs-12 col-sm-6 col-md-6">
				<p> <b> * Trabajos : </b> </p>
				@php ($filas_visibles = 2)
				@for ($i=0; $i < 10; $i++)
					<div class="row {{ ($i < $filas_visibles) ? 'show' : 'hidden' }}" id="filita{{ $i }}">
						<div class="col-xs-10 col-sm-9 col-md-8">
							<div class="form-group sin-bottom">
								<select style="width:100%" name="nombre[{{ $i }}]" class="form-control nombre">
			                        <option value=""> -- Seleccione o Ingrese uno nuevo -- </option>
			                        @foreach($trabajos_ot as $fila )
			                            <option value="{{$fila->nombre}}" {{ (old('nombre.'.$i) == $fila->nombre) ? 'selected' : '' }}>{{$fila->nombre}}</option>
			                        @endforeach
			                    </select>
							</div>
						</div>
						<div class="col-xs-2 col-sm-2 col-md-1">
							@if ($i >= 1)
								<div class="btn btn-success mas" id="mas-{{$i}}" fila="{{$i}}">
									+
								</div>
							@endif
						</div>
					</div>
				@endfor
			</div>
			<div class="col-xs-12 col-sm-6 col-md-6 bordecitoh">
				<p> <span class="col-xs-8 col-sm-7 col-md-8"><b> Equipos a utilizar : </b> </span><span class="col-xs-2 col-sm-3 col-md-3"><b> Cantidad </b> </span> </p>
				@php ($filas_visibles = 3)
				@for ($i=0; $i < 15; $i++)
					<div class="row {{ ($i < $filas_visibles) ? 'show' : 'hidden' }}" id="filitas{{ $i }}">
						<div class="col-xs-8 col-sm-7 col-md-8">

							<div class="form-group sin-bottom">

								<select style="width:100%" name="equipo[{{ $i }}]" class="form-control equipo">
			                        <option value=""> -- Escriba y/o seleccione equipo -- </option>

			                        @foreach($equipos as $fila )
			                            <option value="{{$fila->id}}" {{ old('equipo.'.$i) == $fila->id ? 'selected' : '' }}>{{ @$fila->codigo_barra}}  {{@$fila->descripcion}}</option>
			                        @endforeach
			                    </select>
							</div>
						</div>
						<div class="col-xs-2 col-sm-3 col-md-3">
							<div class="form-group sin-bottom">
								<input type="text" name="cantidad[{{ $i }}]" value="{{ old('cantidad.'.$i) }}" class="form-control" placeholder="00">
							</div>
						</div>
						<div class="col-xs-2 col-sm-2 col-md-1">
							@if ($i >= 2)
								<div class="btn btn-success mas2" id="mas2-{{$i}}" fila="{{$i}}">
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
				<button type="submit" class="ladda-button btn btn-default"  data-style="expand-left">Grabar</button>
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

	    	$('.nombre').select2({
				tags: true,
				selectOnClose: true,
				createSearchChoice: function (term, data) {
					if ($(data).filter(function () {
						return this.text.localeCompare(term) === 0;
					}).length === 0) {
						return { id: term, text: term };
					}
				},
	    	});

	    	$('.equipo').select2({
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

	    	$('.mas2').click(function(e){
	    		let fila = $(e.target).attr('fila');
	    		let sigue = parseInt(fila) + 1;
	    		let campo1 = document.getElementById('filitas'+fila);
	    		let campo2 = document.getElementById('filitas'+sigue);
	    		let campo3 = document.getElementById('mas2-'+sigue);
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

        $('.coordenaditas').on('blur', function(event) {
	        var lat = $('#latitud').val();
	        var longi = $('#longitud').val();
	        var olat = $('#latitudh').val();
	        var olong = $('#longitudh').val(); 
	        var servicio = $('#servicio').val();

	        if (lat != olat){
	        	var form = {
		        	latitud: lat,
		        	servicio: servicio,
		            _token: "{{ csrf_token() }}"
		        };

		        $.ajax({
		            type: "POST",
		            data: form,
		            url: "{{ url('/set_latitud_servicio') }}",
		            success: function(response) {
		                if (response == "true") {
		                	$('#latitudh').val(lat);
			                console.log("latitud modificada");
			            } else {
			            	console.log("latitud no modificada");
			            }
		            }
		        });
	        } else if (longi != olong){
	        	var form = {
		        	longitud: longi,
		        	servicio: servicio,
		            _token: "{{ csrf_token() }}"
		        };

		        $.ajax({
		            type: "POST",
		            data: form,
		            url: "{{ url('/set_longitud_servicio') }}",
		            success: function(response) {
		                if (response == "true") {
		                	$('#longitudh').val(longi);
			                console.log("longitud modificada");
			            } else {
			            	console.log("longitud no modificada");
			            }
		            }
		        });
	        }
	        
	    });
	</script>
@stop