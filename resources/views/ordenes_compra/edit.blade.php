@extends('layouts.app')
@section('title', 'Editar Orden de Compra')
@section('content')
<?php use \App\Models\OrdenesCompra;  ?>
<link href="{!! asset('css/plugins/select2/select2.min.css') !!}" rel="stylesheet" />
<style type="text/css"> .hr-sin-top{margin-top: 0px} .borde-top{border-top: 1px solid green;} .borde-abajo{border-bottom: 1px solid green !important;} .bord3s{border: 0.5px dotted green;}.cancel{background-color: green !important;} </style>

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
	                <strong>Editar Orden de Compra </strong>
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
			<h2 class="text-center">Editar Órden de Compra N° {{$data->id}}</h2>
		</div>
		@if ((($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc <= OrdenesCompra::STATUS_RECHAZO1) ) || ((@Auth::user()->nivel_oc == 3) && ($data->estado_oc <= OrdenesCompra::STATUS_RECHAZO1)) )
			<div class="col-lg-3">
				<form method="POST" attr="{{$data->id}}" data-id="{{ $data->id }}" action="{{route('ocs.destroy',$data->id)}}" accept-charset="UTF-8" class="delete-row">
					{{csrf_field()}}
					@method('DELETE')
					<button type="submit" class="btn btn-danger btn-xs" title="Eliminar"><i class="text danger fa fa-trash"></i> Anular Orden de Compra </button>
				</form>
			</div>
		@endif
	</div>

	<hr class="hr-sin-top" style="border: 1px solid #1ab394">

	@include('layouts.message')
	<form action="{{ route('ocs.update', $data->id) }}" method="POST">
		@csrf
		@method('PUT')
		<div class="row">
			<div class="col-xs-6 col-sm-2 col-md-2">
				<strong> Fecha OC:</strong>
				<p> {{ $data->fecha_oc}} </p>
			</div>
			<div class="col-xs-6 col-sm-2 col-md-2">
				<strong> Usuario creador:</strong>
				<p> {{ @$data->usuario_creador->nombre }} </p>
			</div>
			<div class="col-xs-12 col-sm-4 col-md-4">
				<strong> * Proveedor:</strong>
				@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc <= OrdenesCompra::STATUS_RECHAZO1))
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
		        @else
		        <p>
		        	{{ @$data->proveedores->rut }}-{{ @$data->proveedores->dv }} | {{@$data->proveedores->nombre}}
		        </p>
		        @endif
			</div>
			<div class="col-xs-6 col-sm-2 col-md-2">
				<strong> Condiciones de compra:</strong>
					@if ((($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc <= OrdenesCompra::STATUS_RECHAZO1) ) || ((@Auth::user()->nivel_oc == 3) && ($data->estado_oc <= OrdenesCompra::STATUS_APROBADA2)) )
						<select style="width:100%" name="condiciones" class="form-control condiciones">
			                @foreach($condiciones as $fila)
			                    <option value="{{$fila->id}}"
			                    	@if (collect(old('condiciones'))->contains($fila->id))
			                    		selected
			                    	@else
			                    		{{ $data->oc_condiciones_id == $fila->id ? 'selected' : '' }}
			                    	@endif
			                    > 
			                    	{{ @$fila->nombre }}
			                    </option>
			                @endforeach
			            </select>
			        @else
			        	{{@$data->condiciones->nombre}}
			        @endif

			</div>
			<div class="col-xs-6 col-sm-2 col-md-2">
				<strong> Estado:</strong>
	
                @if ($data->estado_oc < OrdenesCompra::STATUS_ENVIADA)
					@if ( (@Auth::user()->nivel_oc == 3) 
						&& ($data->estado_oc >= OrdenesCompra::STATUS_CREADA) 
						&& ($data->estado_oc <= OrdenesCompra::STATUS_APROBADA1) )
						<select style="width:100%" name="estado_oc" class="form-control">
							@foreach(OrdenesCompra::availableStatus() as $key => $value )
								@if (($key >= OrdenesCompra::STATUS_CREADA) && ($key <= OrdenesCompra::STATUS_APROBADA1))
		                        	<option value="{{$key}}"
		                        		@if (collect(old('estado_oc'))->contains($key))
				                    		selected
				                    	@else
				                    		{{ $data->estado_oc == $key ? 'selected' : '' }}
				                    	@endif
		                        	> 
		                        		{{ $value }} 
		                        	</option>
		                        @endif
		                    @endforeach
		                    @if (( $data->estado_oc == OrdenesCompra::STATUS_APROBADA1 ) || ( $data->aprobacion2 == @Auth::user()->id ))
		                    	<option value="{{OrdenesCompra::STATUS_APROBADA2}}"
		                    		@if (collect(old('estado_oc'))->contains(OrdenesCompra::STATUS_APROBADA2))
			                    		selected
			                    	@else
			                    		{{ $data->estado_oc == OrdenesCompra::STATUS_APROBADA2 ? 'selected' : '' }}
			                    	@endif
		                    	> 
		                    		Aprobación Gerencia pp 
		                    	</option>
		                    @endif
		                </select>
		            @elseif ( (@Auth::user()->nivel_oc == 4) 
						&& ($data->estado_oc >= OrdenesCompra::STATUS_APROBADA1) 
						&& ($data->estado_oc <= OrdenesCompra::STATUS_APROBADA2) )
						<select style="width:100%" name="estado_oc" class="form-control">
							@foreach(OrdenesCompra::availableStatus() as $key => $value )
								@if (($key >= OrdenesCompra::STATUS_APROBADA1) && ($key <= OrdenesCompra::STATUS_APROBADA2))
		                        	<option value="{{$key}}"
		                        		@if (collect(old('estado_oc'))->contains($key))
				                    		selected
				                    	@else
				                    		{{ $data->estado_oc == $key ? 'selected' : '' }}
				                    	@endif
		                        	> 
		                        		{{ $value }} 
		                        	</option>
		                        @endif
		                    @endforeach
		                </select>
		            @elseif ($data->usuarios_crea == @Auth::user()->id)
						@if ($data->estado_oc < OrdenesCompra::STATUS_APROBADA1)
							<select style="width:100%" name="estado_oc" class="form-control">
								@foreach(OrdenesCompra::availableStatus() as $key => $value )
									@if ($key < OrdenesCompra::STATUS_APROBADA1)
			                        	<option value="{{$key}}"
		                        		@if (collect(old('estado_oc'))->contains($key))
				                    		selected
				                    	@else
				                    		{{ $data->estado_oc == $key ? 'selected' : '' }}
				                    	@endif
		                        	> 
		                        		{{ $value }} 
		                        	</option>
			                        @endif
			                    @endforeach
		                    </select>
						@else
							<p> {{ @$data->statusName() }} </p>
						@endif
					@elseif ( (@Auth::user()->nivel_oc == 4) 
						&& ($data->estado_oc == OrdenesCompra::STATUS_CREADA) )
						<select style="width:100%" name="estado_oc" class="form-control">
							@foreach(OrdenesCompra::availableStatus() as $key => $value )
								@if ($key <= OrdenesCompra::STATUS_CREADA)
		                        	<option value="{{$key}}"
		                        		@if (collect(old('estado_oc'))->contains($key))
				                    		selected
				                    	@else
				                    		{{ $data->estado_oc == $key ? 'selected' : '' }}
				                    	@endif
		                        	> 
		                        		{{ $value }} 
		                        	</option>
		                        @endif
		                    @endforeach
		                </select>
					@else
						<p> {{ @$data->statusName() }} </p>
					@endif
				@else
					<p> {{ @$data->statusName() }} </p>
				@endif
			</div>
			<div class="col-xs-6 col-sm-3 col-md-2">
				<strong> Empresa:</strong>
				@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc <= OrdenesCompra::STATUS_RECHAZO1))
					<select style="width:100%" name="empresa" class="form-control empresa">
						<option value="1"
						@if ($data->empresa == 1 )
							selected
						@endif						
						> -- TELEDATA -- </option>
						<option value="0"
						@if ($data->empresa == 0 )
							selected
						@endif
						> -- CVT -- </option>
					</select>
				@else
					<p>
						@if ($data->empresa == 0 )
							CVT
						@else
							TELEDATA
						@endif
					</p>
				@endif
			</div>
			
			<div class="col-xs-6 col-sm-3 col-md-2">
				<strong> Bodega destino:</strong>
				@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc <= OrdenesCompra::STATUS_RECHAZO1))
					<select name="bodega" class="form-control bodega">
		                @foreach($bodegas as $fila )
		                    <option value="{{$fila->id}}" 
		                    	@if (collect(old('bodega'))->contains($fila->id))
		                    		selected
		                    	@else
		                    		{{ @$data->mantenedor_bodegas_id == $fila->id ? 'selected' : '' }} 
		                    	@endif
		                    > 
		                    	{{ @$fila->nombre}}
		                    </option>
		                @endforeach
		            </select>
		        @else
		        <p>
		        	{{@$data->bodegas->nombre}}
		        </p>
		        @endif
			</div>
			@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc == OrdenesCompra::STATUS_CREADA))
				<div class="col-xs-6 col-sm-6 col-md-3">
					<strong> Proyecto (opcional):</strong>
					<select name="proyecto" id="opt_proyectos" class="form-control proyectos">
						<option value=""> --- Seleccione Proyecto (Opcional) --- </option>
						@foreach($proyectos as $fila )
							<option value="{{$fila->id}}" 
								@if (collect(old('proyecto'))->contains($fila->id))
									selected
								@else
									{{ @$data->proyectos_id == $fila->id ? 'selected' : '' }} 
								@endif
							> 
								{{ @$fila->nombre}}
							</option>
						@endforeach
					</select>
				</div>
			@endif
			@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc == OrdenesCompra::STATUS_CREADA))
				<div class="col-xs-12 col-sm-12 col-md-5">
					<strong> Observación:</strong>
					<input type="text" name="observaciones" class="form-control" value="{{ old('observaciones') != null ? old('observaciones') : $data->observaciones }}">
				</div>
			@else
				<div class="col-xs-12 col-sm-6 col-md-3">
					<strong> Observación Orden de Compra:</strong>
					<p> {{ @$data->observaciones }} </p>
				</div>
				<div class="col-xs-12 col-sm-6 col-md-2">
					<strong> * Observación / Comentario:</strong>
					<input type="text" name="observaciones" class="form-control" value="{{ old('observaciones') }}">
				</div>

			@endif
		</div>

		<hr>

		@csrf
		<div class="row">
			<div class="col-xs-12 col-sm-12 col-md-12">
				<div class="row">
					@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc < OrdenesCompra::STATUS_APROBADA1))
						<p>
							<span class="col-xs-6 col-sm-6 col-md-3"><b> Equipos / materiales: </b> </span>
							<span class="col-xs-6 col-sm-6 col-md-3"><b> Detalle: </b> </span> 
							<span class="col-xs-4 col-sm-2 col-md-1"><b> Cantidad </b> </span>
							<span class="col-xs-4 col-sm-3 col-md-1"><b> $ Neto </b> </span>
							<span class="col-xs-4 col-sm-2 col-md-1"><b> $ Descto </b> </span>
							<span class="col-xs-4 col-sm-3 col-md-2"><b> Total Neto</b> </span>
							<span class="col-xs-4 col-sm-1 col-md-1"> + &nbsp; - </span>
						</p>
					@else
						<table width="100%" class="table table-responsive table-bordered">
							<thead>
								<tr>
									<th width="30%" class="borde-abajo"> Equipos / materiales </th>
									<th width="30%" class="borde-abajo"> Detalle </th>
									<th width="10%" class="borde-abajo"> Cantidad </th>
									<th width="10%" class="borde-abajo"> $ Neto </th>
									<th width="10%" class="borde-abajo"> $ Descto </th>
									<th width="10%" class="borde-abajo"> Total Neto</th>
								</tr>
							</thead>
						</table>
					@endif
				</div>

				@php ( $filas_visibles = $detalle->count() )
				@php ( $x = 0 )
				@php ( $neto = 0 )

				@if (($data->usuarios_crea == @Auth::user()->id) && ($data->estado_oc < OrdenesCompra::STATUS_APROBADA1))
				  @foreach ($detalle as $value)
					<div class="row show" id="filita_{{ $x }}">
						<div class="col-xs-6 col-sm-6 col-md-3">
							<div class="form-group sin-bottom">
								<select style="width:100%" id="equipo_{{ $x }}" name="equipo[{{ $x }}]" pos="{{$x}}" class="form-control equipo chk-change">
			                        <option value=""> -- Escriba y/o seleccione equipo -- </option>
			                        @foreach($equipos as $fila )
			                            <option value="{{$fila->id}}" {{ ($value->productos_id == $fila->id) ? 'selected' : '' }}> {{ @$fila->descripcion. " " . @$fila->marca->nombre . " " . @$fila->modelo->nombre }} </option>
			                        @endforeach
			                    </select>
							</div>
							<input type="hidden" id="detalle_{{ $x }}" name="detalle[{{ $x }}]" value="{{ $value->id }}" class="form-control">
							<input type="hidden" name="solic_det_id[{{ $x }}]" value="{{ $value->oc_solicitud_detalle_id }}" class="form-control">
						</div>
						<div class="col-xs-6 col-sm-6 col-md-3">
							<div class="form-group sin-bottom">
								<input type="text" id="producto_{{ $x }}" name="producto[{{ $x }}]" value="{{ $value->producto_nombre }}" class="form-control chk-change" pos="{{$x}}" placeholder="Descripción adicional">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="cantidad_{{ $x }}" name="cantidad[{{ $x }}]" value="{{ $value->cantidad }}" class="form-control cant{{$x}} cant" pos="{{$x}}" placeholder="cantidad" title="Debe ingresar cantidad de equipos, si deja vacío se eliminará la fila">
							</div>
						</div>
						<div class="col-xs-4 col-sm-3 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="precio_unit_{{ $x }}" name="precio_unit[{{ $x }}]" value="{{ $value->precio_unit }}" class="form-control precio{{$x}} precio" pos="{{$x}}" placeholder="precio" title="precio por unidad">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="desc_valor_{{ $x }}" name="desc_valor[{{ $x }}]" value="{{ $value->descuento_valor }}" class="form-control dscto{{$x}} dscto" pos="{{$x}}" placeholder="descuento" title="descuento">
							</div>
						</div>
						<div class="col-xs-4 col-sm-3 col-md-2">
							<div class="form-group sin-bottom">
								<input type="text" id="total_{{ $x }}" name="total[{{ $x }}]" value="{{ $value->total }}" class="form-control total{{$x}} total" pos="{{$x}}" placeholder="total" title="Total">
							</div>
						</div>
						<div class="col-xs-4 col-sm-1 col-md-1">
						@if ( (( $x + 1 ) >= $filas_visibles) && ($x > 14) )
							<div class="btn btn-success btn-sm mas2" id="mas_{{$x}}" fila="{{$x}}" >
								+
							</div>
						@endif
							<div class="btn btn-danger btn-sm menos" id="menos_{{$x}}" fila="{{$x}}" detalleid="{{$value->id}}">
								-
							</div>						
						</div>
					</div>
					@php ( $x++ )
					@php ( $neto += $value->total )
				  @endforeach

				  @if($x == 0)
					<div class="row show" id="filita_{{ $x }}">
						<div class="col-xs-6 col-sm-6 col-md-3">

							<div class="form-group sin-bottom">
								<select style="width:100%" name="equipo[{{ $x }}]" id="equipo_{{ $x }}" pos="{{$x}}" class="form-control equipo chk-change">
			                        <option value=""> -- Escriba y/o seleccione producto -- </option>
			                        @foreach($equipos as $fila )
			                            <option value="{{$fila->id}}" {{ old('equipo.'.$x) == $fila->id ? 'selected' : '' }}>{{ @$fila->marca->nombre}} {{@$fila->modelo->nombre}}</option>
			                        @endforeach
								</select>
								<input type="hidden" name="detalle[{{ $x }}]" id="detalle_{{ $x }}" value="0" class="form-control">
							</div>
						</div>
						<div class="col-xs-6 col-sm-6 col-md-3">
							<div class="form-group sin-bottom">
								<input type="text" id="producto_{{ $x }}" name="producto[{{ $x }}]" value="{{ old('producto.'.$x) }}" class="form-control chk-change" pos="{{$x}}" placeholder="Descripción adicional">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="cantidad_{{ $x }}" name="cantidad[{{ $x }}]" value="{{ old('cantidad.'.$x) }}" class="form-control cant{{$x}} cant" pos="{{$x}}" placeholder="cantidad">
							</div>
						</div>
						<div class="col-xs-4 col-sm-3 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="precio_unit_{{ $x }}" name="precio_unit[{{ $x }}]" value="{{ old('precio_unit.'.$x) }}" class="form-control precio{{$x}} precio" pos="{{$x}}" placeholder="precio" title="precio por unidad">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="desc_valor_{{ $x }}" name="desc_valor[{{ $x }}]" value="{{ old('desc_valor.'.$x) }}" class="form-control dscto{{$x}} dscto" pos="{{$x}}" placeholder="descuento" title="descuento">
							</div>
						</div>
						<div class="col-xs-4 col-sm-3 col-md-2">
							<div class="form-group sin-bottom">
								<input type="text" id="total_{{ $x }}" name="total[{{ $x }}]" value="{{ old('total.'.$x) }}" class="form-control total{{$x}} total" pos="{{$x}}" placeholder="total" title="Total">
							</div>
						</div>
						<div class="col-xs-4 col-sm-1 col-md-1">
							<div class="btn btn-success btn-sm mas2" id="mas_{{$x}}" fila="{{$x}}">
								+
							</div>
						</div>
					</div>
					@php ( $x++ )
				  @endif

				  @for ($i = $x; $i < 51; $i++)
					<div class="row {{$i > 15 ? 'hidden' : '' }} "  id="filita_{{ $i }}">
						<div class="col-xs-6 col-sm-6 col-md-3">
							<div class="form-group sin-bottom">
								<select style="width:100%" name="equipo[{{ $i }}]" class="form-control equipo chk-change" pos="{{$i}}" id="equipo_{{ $i }}">
			                        <option value=""> -- Escriba y/o seleccione equipo -- </option>
			                        @foreach($equipos as $fila )
			                            <option value="{{$fila->id}}" {{ old('equipo.'.$i) == $fila->id ? 'selected' : '' }}>{{ @$fila->marca->nombre}} {{@$fila->modelo->nombre}}</option>
			                        @endforeach
								</select>
								<input type="hidden" name="detalle[{{ $i }}]" id="detalle_{{ $i }}" value="0" class="form-control">
							</div>
						</div>
						<div class="col-xs-6 col-sm-6 col-md-3">
							<div class="form-group sin-bottom">
								<input type="text" id="producto_{{ $i }}" name="producto[{{ $i }}]" value="{{ old('producto.'.$i) }}" pos="{{$i}}" class="form-control chk-change" placeholder="Descripción adicional">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="cantidad_{{ $i }}" name="cantidad[{{ $i }}]" value="{{ old('cantidad.'.$i) }}" class="form-control cant{{$i}} cant" pos="{{$i}}" placeholder="cantidad">
							</div>
						</div>
						<div class="col-xs-4 col-sm-3 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="precio_unit_{{ $i }}" name="precio_unit[{{ $i }}]" value="{{ old('precio_unit.'.$i) }}" class="form-control precio{{$i}} precio" pos="{{$i}}" placeholder="precio" title="precio unit.">
							</div>
						</div>
						<div class="col-xs-4 col-sm-2 col-md-1">
							<div class="form-group sin-bottom">
								<input type="text" id="desc_valor_{{ $i }}" name="desc_valor[{{ $i }}]" value="{{ old('desc_valor.'.$i) }}" class="form-control dscto{{$i}} dscto" pos="{{$i}}" placeholder="descuento" title="descuento">
							</div>
						</div>
						<div class="col-xs-4 col-sm-3 col-md-2">
							<div class="form-group sin-bottom">
								<input type="text" id="total_{{ $i }}" name="total[{{ $i }}]" value="{{ old('total.'.$i) }}" class="form-control total{{$i}} total" pos="{{$i}}" placeholder="total" title="total">
							</div>
						</div>
						<div class="col-xs-4 col-sm-1 col-md-1">
							@if($i > 14)
								<div class="btn btn-success btn-sm mas2" id="mas_{{$i}}" fila="{{$i}}">
									+
								</div>
							@endif
						</div>
					</div>
				  @endfor
				@else
				<div class="row">
					<table class="table table-responsive table-bordered">
						<tbody>
							@foreach ($detalle as $value)
							<tr id="filita_{{ $x }}">
								<td width="30%" class="">
									<li>
										{{ @$value->productos->descripcion. " " . @$value->productos->marca->nombre . " " . @$value->productos->modelo->nombre }}
									</li>
								</td>
								<td width="30%" class="">
									{{ $value->producto_nombre }}
								</td>
								<td width="10%" class="text-right">
									{{ $value->cantidad }}
								</td>
								<td width="10%" class="text-right">
									{{ number_format($value->precio_unit, 0, ',', '.') }}
								</td>
								<td width="10%" class="text-right">
									{{ number_format($value->descuento_valor, 0, ',', '.') }}
								</td>
								<td width="10%" class="text-right">
									{{ number_format($value->total, 0, ',', '.') }}
								</td>
							</tr>
							@php ( $neto += $value->total )
							@endforeach
						</tbody>
					</table>
				</div>
				@endif
				<table class="table table-responsive table-bordered">
					<tbody>
						<tr>
							<th width="80%" class="text-right">SUBTOTAL</th>
							<th width="20%" class="text-right" id="tdSubtotal">{{ number_format($neto, 0, ',', '.') }}</th>
						</tr>
						<tr>
							<th width="80%" class="text-right">DESCUENTO</th>
							<th width="20%" class="text-right">
								<input type="text" id="tdDescuento" name="descuento" value="{{ number_format(($data->descuento), 0, ',', '.') }}" class="form-control descuento text-right"  placeholder="Descuento al total" title="descuento">
							</th>
						</tr>
						<tr>
							<th width="80%" class="text-right">NETO</th>
							<th width="20%" class="text-right" id="tdNeto">{{ number_format(($neto - $data->descuento), 0, ',', '.') }}</th>
						</tr>
						<tr>
							<th width="80%" class="text-right">IVA</th>
							<th width="20%" class="text-right" id="tdIva">{{ number_format((($neto - $data->descuento) * 0.19), 0, ',', '.') }}</th>
						</tr>
						<tr>
							<th width="80%" class="text-right">TOTAL</th>
							<th width="20%" class="text-right" id="tdTotal">{{ number_format((($neto - $data->descuento ) * 1.19 ), 0, ',', '.') }}</th>
						</tr>
					</tbody>
				</table>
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
		let total = 0;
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

			$('.proyectos').select2({
				tags: false,
				selectOnClose: true,
	    	});

	    	$('.bodega').select2({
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
		    	if (sigue > 49){
	    			campo3.classList.remove("show");
		    		campo3.classList.add("hidden");
	    		}
	    	});

	    	$('.menos').click(function(e){
	    		let fila = $(e.target).attr('fila');
				let detalleid = parseInt($(e.target).attr('detalleid'));
	    		/*$("#cantidad_"+fila).val("");
	    		$("#precio_unit_"+fila).val("");
	    		$("#desc_valor_"+fila).val("");
	    		$("#total_"+fila).val("");
	    		$("#producto_"+fila).val("");
	    		$('#equipo_'+fila+' option[value=""]').attr("selected", true);
	    		$('#equipo_'+fila).trigger('change.select2');*/

				if(Number.isInteger(detalleid)){
					$.ajax({
						url: "{{ url('/oc/eliminar_fila' )}}",
						type: "POST",
						dataType: "JSON",
						data: {_token: "{{ csrf_token() }}", detalle_id: detalleid},
						success: function (data) {
							console.log(data);
							swal(
								'',
								'fila eliminada',
								'success'
							)
							window.location.reload();
							
						},
						error: function (data) {
							console.log(data);
						}
					});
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


			$('#tdDescuento').on('change', function() {
				sumar();

				let subtotal = $('#tdSubtotal').html().replace(",", "").replace(".", "");
				let neto = $('#tdNeto').html().replace(",", "").replace(".", "");
				let descuento = $('#tdDescuento').val().replace(",", "").replace(".", "");
				let iva = $('#tdIva').html().replace(",", "").replace(".", "");
				let total = $('#tdTotal').html().replace(",", "").replace(".", "");
				console.log("ingreso a dscto: " + descuento +  " total: " + total);
				if ((Number(neto) != NaN) && (Number(descuento) != NaN)
					&& (Number(total) != NaN)){
					swal({ 
						title: "Confirma descuento para esta OC ?", 
						text: "Subtotal: " + subtotal + " Descuento: " + descuento + " Neto: " + neto + " Iva: " + iva + " Total: " + total, 
						type: "warning", 
						showCancelButton: true,
						cancelButtonText: "NO", 
						confirmButtonColor: "#DD6B55 !important;", 
						confirmButtonText: "Confirmar!", 
						closeOnConfirm: true,
						closeOnCancel: true
					},
					function(isConfirm){
						if(isConfirm){	
							let form = {
								_token: "{{ csrf_token() }}",
								descuento: descuento,
								neto: neto,
								iva: iva,
								total: total
							};
							console.log(form);
							$.ajax({
								url: "{{ url('/oc/grabar_descuento', $data->id )}}",
								type: "POST",
								dataType: "JSON",
								data: form,
								success: function (data) {
									console.log(data);
								},
								error: function (data) {
									console.log(data);
									$('#tdTotal').html("Error al grabar dscto");
								}
							});
						}
					});
				} else {
					$('#tdTotal').val($('#tdNeto').val());
				}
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
			total = 0; descuento = 0;
			$(".total").each(function() {
			    if (isNaN(parseFloat($(this).val().replace(",", "").replace(".", "")))) {
			      total += 0;
			    } else {
			      total += parseFloat($(this).val().replace(",", "").replace(".", ""));
			    }
			});
			if (isNaN(parseFloat($('#tdDescuento').val().replace(",", "").replace(".", "")))) {
				descuento = 0;
			} else {
				descuento = parseFloat($('#tdDescuento').val().replace(",", "").replace(".", ""));
			}
			console.log(total + " <- total descto -> "  + descuento);
			document.getElementById('tdSubtotal').innerHTML = total.toFixed(0);
			document.getElementById('tdNeto').innerHTML = (total - descuento).toFixed(0);
			document.getElementById('tdIva').innerHTML = ((total - descuento)*0.19).toFixed(0);
			document.getElementById('tdTotal').innerHTML = ((total - descuento)*1.19).toFixed(0);
		}


		function graba_detalle(pos){
			let detalle = $('#detalle_'+pos).val();
			let equipo = $('#equipo_'+pos).val();
	    	let producto = $('#producto_'+pos).val();
	    	let cantidad = $('#cantidad_'+pos).val();
			let precio_unit = $('#precio_unit_'+pos).val();
			let total = $('#total_'+pos).val();

			if(((equipo != "") || (producto != ""))
			  && (Number(cantidad) != NaN) && (Number(precio_unit) != NaN)
			  && (Number(cantidad) != 0) && (Number(precio_unit) != 0)){
				
				let form = {
						_token: "{{ csrf_token() }}",
						detalle: detalle,
						equipo: equipo,
						producto: producto,
						cantidad: cantidad,
						precio_unit: precio_unit,
						desc_valor: $('#desc_valor_'+pos).val(),
						total: total
					};
					console.log(form);
				$.ajax({
					url: "{{url('/oc/grabar', $data->id)}}",
					type: "POST",
					dataType: "JSON",
					data: form,

					success: function (data) {
						console.log(data)
						if((data.prods != null) && (data.data != null) ){
							if((data.prods > 0) && (data.data.id > 0) ){
								$('#detalle_'+pos).val(data.data.id);
								$("#filita_"+pos).css({"background": "#abebc6"});
							} else {
								$("#filita_"+pos).css({"background": "white"});
							}
						} else {
							$("#filita_"+pos).css({"background": "white"});
						}
					},
					error: function (data) {
						console.log(data)
						$("#filita_"+pos).css({"background": "white"});
					}
				});
					
			}
		}
		

		$('.chk-change').on('change', function() {
			let pos = $(this).attr("pos");
			graba_detalle(pos);
		});

        $('.cant').on('change', function() {
        	var pos = $(this).attr("pos");
        	calcula_total(pos);
        	sumar();
			graba_detalle(pos);
        });

        $('.precio').on('change', function() {
        	var pos = $(this).attr("pos");
        	calcula_total(pos);
        	sumar();
			graba_detalle(pos);
        });

        $('.dscto').on('change', function() {
        	var pos = $(this).attr("pos");
        	calcula_total(pos);
        	sumar();
			graba_detalle(pos);
        });

		$(document).on('submit', '.delete-row', function(e){
			//var form = this;
			e.preventDefault();
			//let id = $(e).attr('attr');
			var id = $(this).data("id");
			var token = $("meta[name='csrf-token']").attr("content");
			console.log(id);

			swal({ 
					title: "¿Seguro(a) que desea eliminar Orden de Compra?", 
					text: "No podrá deshacer este paso...", 
					type: "warning", 
					showCancelButton: true,
					cancelButtonText: "Cancelar", 
					confirmButtonColor: "#DD6B55 !important;", 
					confirmButtonText: "Eliminar!", 
					closeOnConfirm: false
				},
				function(isConfirm){
					if(isConfirm){
						$.ajax(
						{
							url: "{{url('ocs')}}/"+id,
							type: 'DELETE',
							data: {
								"id": id,
								"_token": token,
							},
							success: function (){
								console.log("eliminado");
								window.location.href="{{ url('/ocs') }}";
							}
						});
					}
				}
			);
		});

	</script>
@stop