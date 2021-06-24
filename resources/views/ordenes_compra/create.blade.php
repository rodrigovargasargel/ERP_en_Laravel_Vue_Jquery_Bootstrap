@extends('layouts.app')
@section('title', 'Creación de Orden de Compra')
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
	                <strong> Crear Nueva Orden de Compra</strong>
	            </li>
	        </ol>
	    </div>
	    <div class="col-xs-3 col-sm-2 col-md-1">
			<a class="btn btn-link" href="{{ route('ocs.index') }}"> Volver</a>
		</div>
    </div>
</div>

<hr>

<div class="row wrapper wrapper-content animated fadeInRight" style="margin-top:-15px;">
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Crear Órden de Compra</h2>
		</div>
		<div class="col-lg-3">

		</div>
	</div>

	<hr class="hr-sin-top" style="border: 1px solid #1ab394">

	@include('layouts.message')

	<form action="{{ route('ocs.store') }}" method="POST">
		@csrf
		<div class="row">
			<div class="col-xs-5 col-sm-2 col-md-2">
				<strong> Fecha OC:</strong>
				<p> {{ date("Y-m-d H:i")}} </p>
			</div>
			<div class="col-xs-7 col-sm-2 col-md-2">
				<strong> Usuario:</strong>
				<p> {{ @Auth::user()->nombre }} </p>
			</div>
			<div class="col-xs-12 col-sm-5 col-md-5">
				<strong> Proveedor:</strong>
				<select style="width:100%" name="proveedor" class="form-control proveedor">
                    <option value=""> -- Escriba y/o seleccione posible proveedor -- </option>
                    @foreach($proveedores as $fila)
                        <option value="{{$fila->id}}" {{ old('proveedor') == $fila->id ? 'selected' : '' }}>{{ @$fila->rut }}-{{ @$fila->dv }} {{ @$fila->nombre }}</option>
                    @endforeach
                </select>
			</div>
			<div class="col-xs-12 col-sm-3 col-md-3">
				<strong> Condiciones de compra:</strong>
				<select style="width:100%" name="condiciones" class="form-control condiciones">
                    @foreach($condiciones as $fila)
                        <option value="{{$fila->id}}" {{ old('condiciones') == $fila->id ? 'selected' : '' }}> {{ @$fila->nombre }}</option>
                    @endforeach
                </select>
			</div>
			<div class="col-xs-12 col-sm-4 col-md-4">
				<strong> Bodega destino:</strong>
				<select style="width:100%" name="bodega" class="form-control bodega">
                    <option value=""> -- Escriba y/o seleccione bodega -- </option>
                    @foreach($bodegas as $fila)
                        <option value="{{$fila->id}}" {{ old('bodega') == $fila->id ? 'selected' : '' }}>{{ @$fila->nombre }}</option>
                    @endforeach
                </select>
			</div>
			<div class="col-xs-12 col-sm-8 col-md-8">
				<strong> Observación:</strong>
				<input type="text" name="observaciones" class="form-control" value="{{old('observaciones')}}">
			</div>
		</div>
	
		<hr>

		@csrf
		<div class="row">

			<div class="col-xs-12 col-sm-12 col-md-12 bordecitoh">
				<div class="row">
					<p>
						<span class="col-xs-6 col-sm-6 col-md-3"><b> Equipos / materiales: </b> </span>
						<span class="col-xs-6 col-sm-6 col-md-3"><b> Detalle: </b> </span> 
						<span class="col-xs-4 col-sm-2 col-md-1"><b> Cantidad </b> </span>
						<span class="col-xs-4 col-sm-3 col-md-1"><b> $ Neto </b> </span>
						<span class="col-xs-4 col-sm-2 col-md-1"><b> $ Descto </b> </span>
						<span class="col-xs-4 col-sm-3 col-md-2"><b> Total Neto</b> </span>
						<span class="col-xs-4 col-sm-1 col-md-1"> &nbsp;</span>
					</p>
				</div>
				<hr class="hr-sin-top">
				@php ($filas_visibles = 7)
				@for ($i=0; $i < 1000; $i++)
					<div class="row {{ ($i < $filas_visibles) ? 'show' : 'hidden' }}" id="filita{{ $i }}">
						<div class="col-xs-6 col-sm-6 col-md-3">
							<div class="form-group sin-bottom">
								<select style="width:100%" name="equipo[{{ $i }}]" class="form-control equipo">
			                        <option value=""> -- Escriba y/o seleccione equipo -- </option>
			                        @foreach($equipos as $fila )
			                            <option value="{{$fila->id}}" {{ old('equipo.'.$i) == $fila->id ? 'selected' : '' }}>{{ @$fila->descripcion. " " . @$fila->marca->nombre . " " . @$fila->modelo->nombre }}</option>
			                        @endforeach
			                    </select>
							</div>
						</div>
						<div class="col-xs-6 col-sm-6 col-md-3">
							<div class="form-group sin-bottom">
								<input type="text" name="producto[{{ $i }}]" value="{{ old('producto.'.$i) }}" class="form-control" placeholder="Descripción adicional">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" name="cantidad[{{ $i }}]" value="{{ old('cantidad.'.$i) }}" class="form-control cant{{$i}} cant" pos="{{$i}}" placeholder="cant.">
							</div>
						</div>
						<div class="col-xs-4 col-sm-3 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" name="precio_unit[{{ $i }}]" value="{{ old('precio_unit.'.$i) }}" class="form-control precio{{$i}} precio" pos="{{$i}}" placeholder="precio">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" name="desc_valor[{{ $i }}]" value="{{ old('desc_valor.'.$i) }}" class="form-control dscto{{$i}} dscto" pos="{{$i}}" placeholder="descto">
							</div>
						</div>
						<div class="col-xs-4 col-sm-3 col-md-2">
							<div class="form-group sin-bottom">
								<input type="text" name="total[{{ $i }}]" value="{{ old('total.'.$i) }}" class="form-control total{{$i}} total" pos="{{$i}}" placeholder="total">
							</div>
						</div>
						<div class="col-xs-2 col-sm-1 col-md-1">
							@if ($i >= 6)
								<div class="btn btn-success mas" id="mas-{{$i}}" fila="{{$i}}">
									+
								</div>
							@endif
						</div>
					</div>
				@endfor
			</div>
			<div class="col-xs-12 col-sm-12 col-md-12">
				<table class="table table-responsive table-bordered">
					<tbody>
						<tr>
							<th width="70%" class="text-right">NETO</th>
							<th width="20%" class="text-right" id="tdNeto">0</th>
							<th width="10%"></th>
						</tr>
						<tr>
							<th width="70%" class="text-right">IVA</th>
							<th width="20%" class="text-right" id="tdIva">0</th>
							<th width="10%"></th>
						</tr>
						<tr>
							<th width="70%" class="text-right">TOTAL</th>
							<th width="20%" class="text-right" id="tdTotal">0</th>
							<th width="10%"></th>
						</tr>
					</tbody>
				</table>
			</div>
		</div>

		<hr>

		<div class="row">
			<div class="col-xs-12 col-sm-12 col-md-12 text-center">
				<button type="submit" class="ladda-button btn btn-default"  data-style="expand-left"> <i class="fa fa-save"></i> Crear OC</button>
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

	    	$('.bodega').select2({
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
		    	if (sigue > 15){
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

        function calcula_total(pos){
        	var cant = $('.cant'+pos).val();
        	if (Number(cant) != NaN) {
        		valor = $('.precio'+pos).val();
        		dscto = $('.dscto'+pos).val();
        		if (Number(valor) != NaN) {
        			var descto = 0;
        			if (Number(dscto) != NaN) {
        				descto = dscto;
        			}
        			$('.total'+pos).val(valor * cant - descto);
        		} else {
        			$('.total'+pos).val("");
        		}
        	} else {
        		$('.total'+pos).val("");
        	}
        }

        function sumar() {
			var total = 0;
			$(".total").each(function() {
			    if (isNaN(parseFloat($(this).val()))) {
			      total += 0;
			    } else {
			      total += parseFloat($(this).val());
			    }
			});
			document.getElementById('tdNeto').innerHTML = total.toFixed(0);
			document.getElementById('tdIva').innerHTML = (total*0.19).toFixed(0);
			document.getElementById('tdTotal').innerHTML = (total*1.19).toFixed(0);
		}

        $('.cant').on('change', function() {
        	var pos = $(this).attr("pos");
        	calcula_total(pos);
        	sumar();
        })

        $('.precio').on('change', function() {
        	var pos = $(this).attr("pos");
        	calcula_total(pos);
        	sumar();
        })

        $('.dscto').on('change', function() {
        	var pos = $(this).attr("pos");
        	calcula_total(pos);
        	sumar();
        })
        
	</script>
@stop