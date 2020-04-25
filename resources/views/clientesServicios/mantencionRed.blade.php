<div class="row container-form-datosTecnicos callout callout-success" attr="insertMantecionRed.php">
	<div class="col-md-12">
		<h3>Mantención de Red</h3>
	</div>
	<div class="col-md-12 form-group" rows="5">
		<label>* Descripción</label>
		<textarea name="descripcion" class="form-control"> {{old('descripcion')}}</textarea>
		<input name="id_servicio" type="hidden" value="{{old('id_servicio')}}">
	</div>
	<!-- <div class="col-md-12 form-group" rows="5">
		<label>Comentario</label>
		<textarea name="comentario" class="form-control"></textarea>
	</div>-->
</div>