<div class="row container-form-datosTecnicos callout callout-success" attr="insertArriendoEquipos.php">
	<div class="col-md-12">
		<h3>Arriendo de equipos</h3>
	</div>

	<div class="productos">
		<div class="col-md-12">
			<div class="form-group">
				<label class="control-label">Seleccione <span id="span_origen">Bodega</span></label>
				<select class="form-control selectpicker" id="origen_id" name="origen_id"   data-live-search="true" data-nombre="Origen" data-container="body">
					<option value="">Seleccione Opción</option>
					@foreach ($bodegas as $row )
		                <option value="{{$row->id}}" {{ old('origen_id') == $row->id ? 'selected' : '' }}>{{$row->nombre}}</option>
		            @endforeach
				</select>
			</div>
		</div>

		<div class="col-md-12">
			<div class="form-group">
				<label class="control-label">Activo a Transferir</label>
				<select class="form-control selectpicker" id="producto_id" name="producto_id"   multiple="multiple" data-live-search="true" data-nombre="Activo a Transferir" data-container="body">
					<option value="">Seleccione Opción</option>
					@foreach ($productos as $row )
		                <option value="{{$row['id']}}" {{ old('producto_id') == $row['id'] ? 'selected' : '' }}>{{$row['nombre']}}</option>
		            @endforeach
				</select>
			</div>
		</div>
		<input type="hidden" id="destino_tipo" value="2" name="destino_tipo">
	</div>
	<input name="id_servicio" type="hidden" value="{{old('id_servicio')}}">
	<input name="Tipo" type="hidden" value="1">

	<div class="col-md-12 form-group" rows="5">
		<label>Plan</label>
		<select name="planes_id" id="planes_id" class="form-control selectpicker" data-live-search="true" validate="not_null" data-nombre="planes_id" data-container="body">
			<option value="">Seleccione...</option>
			@foreach ($planes as $row )
                <option value="{{$row->id}}" {{ old('planes_id') == $row->id ? 'selected' : '' }}>{{$row->nombre.'-'.$row->velocidad_subida.'x'.$row->velocidad_bajada.'- $'.$row->valor_referencia.' '.$row->tipo_moneda}}</option>
            @endforeach
		</select>
	</div>

</div>