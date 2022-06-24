<style>
	@media screen {
		#printSection {
			display: none;
		}
	}

	@media print {
		body * {
			visibility:hidden;
		}
		#printSection, #printSection * {
			visibility:visible;
		}
		#printSection {
			position:absolute;
			left:0;
			top:0;
		}
	}



</style>
<div id="printThis">
	<div class="modal fade" role="dialog" id="modalHistorial" tabindex="-1"  aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="active">Historial de cambios del  Servicio</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="panel">
						<!--Panel heading-->
						<div class="panel-heading">
							<h3 class="text-center"><span class="titulito">  </span></h3>
						</div>
						<hr>

						<div class="callout callout-primary col-md-10">
							<h4 class="text-center">Historial de registros y cambios</h4>
								<table class="view-show table"  width="100%">
									<thead>
										<th> Fecha Hora </th>
										<th> Evento </th>
										<th> Usuario </th>
										<th> Detalle del Evento </th>
									</thead>
									<tbody  id="tabla_historial">
									</tbody>
								</table>
						</div>
						<
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<!--<button id="btnPrint" type="button" class="btn btn-success"><i class="fa fa-print"></i> Imprimir</button>-->
				<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>
</div>



