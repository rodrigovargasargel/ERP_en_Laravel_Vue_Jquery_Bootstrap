<div  id="modal-create" class="modal fade" role="dialog" style="overflow:hidden;" role="dialog" aria-hidden="true" >
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">

				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<div class="col-lg-9">
						<h2 class="text-center">Crear Órden de Compra</h2>
					</div>
					<div class="col-lg-3">

					</div>
				</div>

				<hr class="hr-sin-top" style="border: 1px solid #1ab394">

				<div class="modal-body">
					<div class="row">
						<form id="form-crea-oc">
							@csrf
							<div class="col-xs-12 col-sm-12 col-md-12">
								<strong> Empresa:</strong>
								<select style="width:100%" name="empresa" class="form-control empresa">
									<option selected value="1"> -- TELEDATA -- </option>
									@if (@Auth::user()->empresa_id == 2)
									<option value="0"> -- CVT -- </option>
									@endif
								</select>
							</div>
							<div class="col-xs-5 col-sm-2 col-md-2">
								<strong> Fecha OC:</strong>
								<p> {{ date("Y-m-d H:i")}} </p>
							</div>
							<div class="col-xs-7 col-sm-2 col-md-2">
								<strong> Usuario:</strong>
								<p> {{ @Auth::user()->nombre }} </p>
							</div>
							<div class="col-xs-12 col-sm-5 col-md-5">
								<strong> * Proveedor:</strong>
								<select style="width:100%" name="proveedor" class="form-control proveedor">
									<option value=""> -- Escriba y/o seleccione posible proveedor -- </option>
									@foreach($proveedores as $fila)
										<option value="{{$fila->id}}" {{ old('proveedor') == $fila->id ? 'selected' : '' }}>{{ @$fila->rut }}-{{ @$fila->dv }} {{ @$fila->nombre }}</option>
									@endforeach
								</select>
							</div>
							<div class="col-xs-12 col-sm-3 col-md-3">
								<strong> * Condiciones de compra:</strong>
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
								<strong> * Observación:</strong>
								<input type="text" name="observaciones" class="form-control" value="{{old('observaciones')}}">
							</div>
							<p class="text-info"> *** Complete los datos para crear la Orden de Compra .. una vez ceada la OC podrá continuar agregando equipos/productos</p>
							<p class="bg-success msge-create"> </p>

						</form>
						<div class="col-xs-12 col-sm-12 col-md-12 text-center">
							<button type="button" class="ladda-button btn btn-primary save-oc"  data-style="expand-left"> <i class="fa fa-save save-oc"></i> Crear OC</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
 