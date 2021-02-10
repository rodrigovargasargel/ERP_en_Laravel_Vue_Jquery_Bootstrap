<div class="modal fade" role="dialog" id="modal-cerrar-ot" >
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content" style="border-width: 3px; border-color: rgb(248, 172, 89)">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title text-center">Cerrar OT <span class="id_tkt"></span> -> Ticket <span class="id_tkt"></span> </h4>
			</div>
			<div class="modal-body">
			  <div class="row" >
				<form method="post" id="form-cerrar" enctype="multipart">
					{{ csrf_field() }}
					<div class="col-xs-12 col-sm-12 col-md-12">
						<div class="form-group ">
							<strong>* Observaciones:</strong>
							<textarea  name="obs_cierre_ot" id="obs_cierre_ot" class="form-control" value=""> xx</textarea>
							<input type="hidden" name="ot_id" id="nro_ot2" value="">
							<input type="hidden" name="ticket_id" id="id_tkt2" value="">
						</div>
					</div>

					<div class="col-xs-4 col-sm-3 col-md-2 text-center">
						<button type="button" id="cerrar-ot" class="btn btn-danger">Cerrar OT</button>
					</div>
				</form>
			  </div>
			</div>
		</div>
	</div>
</div>