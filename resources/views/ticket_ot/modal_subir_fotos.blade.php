<div class="modal fade" role="dialog" id="modal-upload-foto">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title text-center">Subir imágenes OT <span class="id_tkt"></span> -> Ticket <span class="id_tkt"></span> </h4>
			</div>
			<div class="modal-body">
			    <div class="row">
                    <form method="post" id="form-sube-foto" enctype="multipart">
                        {{ csrf_field() }}
                                            
                        <div class="col-xs-12 col-sm-12 col-md-6">
                            <div class="form-group ">
                                <input type="hidden" name="ot_id" id="nro_ot" value="">
                                <input type="hidden" name="ticket_id" id="id_tkt" value="">
                                <input type="hidden" name="tkt_imgs" id="tkt_imgs" value="">
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <h5 class="text-center">* Adjuntar Imágenes:</h5>
                            @php ($token = "")
                            <div>
                            @php( $lista_tipos = App\Models\TicketOtImagen::tipoImagenLista2()->sortBy('tipo') )
                            @foreach( $lista_tipos as $tipo )
                                @if ($tipo['status'] == "OK")
                                    @if ($token != $tipo['tipo'])
                                        </div>
                                        <div class="row">
                                            <p class="text-warning"><strong> {{ $tipo['tipo'] }} </strong> <text class="text-success" >(Puede seleccionar varios archivos)</text> </p>
                                        @php ($token = $tipo['tipo'])
                                    @endif
                                        <div class="col-xs-12 col-sm-6 col-md-4">
                                            <div class="form-group fila_{{$tipo['id']}} limpia-bg">
                                                * {{ $tipo['nombre'] }}:
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <span class="btn btn-default btn-file ">
                                                        <input type="file" id="{{$tipo['id']}}" onchange="carga_foto(this)" class="form-control archivitos" name="archivos{{$tipo['id']}}[]" multiple >
                                                        <div class="bg-info" id="visor{{$tipo['id']}}"> </div>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                @endif
                            @endforeach
                            </div>
                        </div>
                    </form>
			    </div>
			</div>
		</div>
	</div>
</div>