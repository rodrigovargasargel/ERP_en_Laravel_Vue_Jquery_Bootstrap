@extends('layouts.app')
@section('title', 'Listado de Documentos de Terceros')
@section('content')

<style type="text/css">.bg-info{background-color:#98bfbf; color:#ffffff;}
                        .dataTabless>thead>tr>th{background-color: #2775c8!important;color:white!important;}
                        .tablita{border-collapse:separate;border-spacing: 10px 5px;}</style>
<div class="container-fluid">
	<div class="row">
		<div class="col-sm-8 col-lg-8">
			<h2 class="text-center">Listado de Documentos de Terceros</h2>
		</div>
		<div class="col-sm-4  col-lg-4">
            <div class="col-sm-3 col-lg-3">
                <div class="form-group">
                    <label> Mes </label>
                    <select name="mes" id="mes" class="form-control" >
                        <option value="">--- Seleccione Mes --- </option>
                        @for ($i = 1; $i < 13; $i++)
                            <option value="{{$i}}">{{str_pad($i, 2, "0", STR_PAD_LEFT)}} - {{ $meses[(date("m", mktime(0, 0, 0, $i, 10)) -1)] }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="col-sm-3 col-lg-3">
                <div class="form-group">
                    <label> Año </label>
                    <select name="periodo" id="periodo" class="form-control" >
                        <option value=""> --- Seleccione Periodo --- </option>
                        <option value="{{date("Y")}}">{{date("Y")}}</option>
                        <option value="{{date("Y", strtotime('-1 year'))}}">{{date("Y", strtotime('-1 year'))}}</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-6 col-lg-6 head-list" style="padding: 10px;">
                <button class="btn btn-success pull-right" onclick="actualizarPeriodo()" ><i class="fa fa-plus"></i> <b>Actualizar Periodo</b> </button>
            </div>
		</div>
	</div>

	<hr class="hr-sin-top">

	@include('layouts.message')
    @include('documentos.modal_cliente')

    <div  class="table-responsive">
        <table class="table table-bordered dataTabless">
            <thead>
                <tr>
                    <th class="table-success" width="6%"> Tipo Doc  </th>
                    <th class="table-success" width="7%"> Documento  </th>
                    <th class="table-success" width="7%"> Fecha Emisión </th>
                    <th class="table-success" width="7%"> Recepcion SII </th>
                    <th class="table-success" width="4%"> Año </th>
                    <th class="table-success" width="3%"> Mes </th>
                    <th class="table-success" width="9%"> RUT </th>
                    <th class="table-success" width="29%"> Cliente </th>
                    <th class="table-success" width="7%"> Total </th>
                    <th class="table-success" width="4%"> Considerar </th>
                    <th class="table-success" width="7%"> SII Status </th>
                    <th class="table-success" width="10%"> Opciones </th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
	<p class="text-center text-primary"><small> -- . -- </small></p>
</div>

<div>
    <!**********************MODALES ***********************************-->
                       <!******************************************************************-->

                       <!***********PAGOS****************************-->
                       <div class="modal inmodal" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
                           <div class="modal-dialog">
                               <div class="modal-content animated bounceInRight">

                                   <div class="modal-header">
                                      <h2> <i class="fa fa-dollar"> Efectuar Recaudación </i></h2>
                                      <label class="text-danger "></label>
                                   </div>
                                   <div class="modal-body">
                                       <h3>Monto a recaudar: $<span id="monto_a_pagar"> </span></h3>

                                       <div class="dropbox">
                                           <input type="hidden" name="factura_id" id="factura_id">
                                          <!-- <input type="text" name="rut_cliente" id="rut_cliente"  value="">-->
                                           <input type="text"  class="form-control"  name="montopago" id="montopago">
                                       </div>
                                       <div class="form-group">
                                           <label>Forma de Pago</label>
                                          
                                            <select name="sel_forma_pago"  id="sel_forma_pago"class="form-control">
                                                @foreach ($forma_pago as $fpago)
                                                <option value="{{$fpago->nombre}}">{{$fpago->nombre}}</option>
                                                @endforeach
                                            </select>

                                       </div>
                                       <div class="form-group">
                                           <label>Fecha de Pago</label>
                                           <input type="date"  class="form-control" value="<?php echo date('Y-m-d'); ?>" name="fechapago" id="fechapago">
                                       </div>

                                       <div class="form-group">
                                           <label class="text-danger "> 
                                           </label>
                                           
                                       </div>
                                   </div>
                                   <div class="modal-footer">
                                       <button style="display:block;" type="button" class="btn btn-primary" name="btnguardar_pago" id="btnguardar_pago" onclick="guardar_pago()">Guardar Pago</button>
                                       <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>

                                   </div>
                               </div>
                           </div>
                       </div>

    </div>

@endsection

@section('mijava')

<script type="text/javascript">
    let tabla_datos;


    $(document).ready(function(){
        tabla_datos = $('.dataTabless').DataTable({
            pageLength: 20,
            //pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            processing: true,
            order: [[3, "desc"]],
            ajax:  "{{ url('docs3/dataTerceros') }}",
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                {extend: 'excel', title: 'Documentos de Terceros - Teledata'},
                {extend: 'pdf', title: 'Documentos de Terceros - Teledata'},
                {extend: 'print',
                    customize: function (win){
                        $(win.document.body).addClass('white-bg');
                        $(win.document.body).css('font-size', '10px');

                        $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');
                    }
                }
            ],
            columns: [
                        { data: 'tipo_documento', name: 'tipo_documento', width: '6% !important'},
                        { data: 'nro_documento', name: 'nro_documento',  width: '7% !important'},
                        { data: 'fecha_emision', name: 'fecha_emision', width: '7% !important'},
                        { data: 'recepcion_sii', name: 'recepcion_sii', width: '7% !important'},
                        { data: 'year', name: 'year', width: '4% !important' },
                        { data: 'mes', name: 'mes', width: '3% !important' },
                        { data: 'client_code', name: 'client_code', width: '9% !important'},
                        { data: 'client_activity', name: 'client_activity', width: '29% !important'},
                        { data: 'monto_total', name: 'monto_total', class:'text-right', width: '7% !important'},
                        { data: 'considerar', name: 'considerar', class:'text-center', width: '4% !important'},
                        { data: 'sii_status', name: 'sii_status', width: '7% !important'},
                        { data: 'opciones', name: 'opciones', width: '10% !important'}
                    ],
            createdRow: (row, data, dataIndex, cells) => {
                $(cells[0]).css('background-color', data.status_color)
                $(cells[1]).css('background-color', data.status_color)
                $(cells[8]).css('background-color', data.status_color)
            },
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });

    });

    $('#modalFormulario').on('hidden.bs.modal', function () {
        tabla_datos.ajax.reload();
    });


    $(document).on('click', '.verCliente', function() {
        $('#modal-cliente').modal('show');
        let id = $(this).attr('attr');
        let rut = $(this).attr('rut');
        let name = $(this).attr('name');

        $.ajax({
            url: "{{url('docs3/get_client_data2')}}/"+id,
            type: 'GET',
            success: function (data){
                let info = data.data
                console.log(info);
                $('#datos_cli').html("RUT: " + rut + "  " + name + 
                "... Teléfono: " + (info.fono ? info.fono : '') + 
                "  Contacto: " + (info.contacto  ? info.contacto : '') + 
                "  Dirección: " + (info.direccion  ? info.direccion : '')  )
            },
            error: function (data) {
                console.log(data);
            }
        });

        // parametros para armar la data table

        var url = "{{ url('docs3/get_client_data') }}/"+id+"/1";
        console.log(url);
        try{
            $('#tabla_cliente').DataTable({
            	"autoWidth": false,
            	"destroy": true,
            	"paging": true,
        		"searching": true,
    	        "processing": true,
    	        "serverSide": false,
    	        "order": [[1, 'desc']],
    	        "ajax": url,
    	        "columns": [
                            { data: 'tipo_documento', name: 'tipo_documento'},
    	                    { data: 'fecha_emision', name: 'fecha_emision'},
    	                    { data: 'nro_documento', class:'text-right', name: 'nro_documento'},
                            { data: 'client_activity', name: 'client_activity'},
                            { data: 'monto_neto', class:'text-right', name: 'monto_neto'},
                            { data: 'monto_iva', class:'text-right', name: 'monto_iva'},
                            { data: 'monto_total', class:'text-right', name: 'monto_total'},
    	                 ],
    	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
    	    });
        } catch (e){
            console.error(e);
        }
    });


    function actualizarPeriodo(fila){
        let mes = $('#mes option:selected').val()
        let periodo = $('#periodo option:selected').val()

        if (!mes || !periodo) {
            bootbox.alert("Primero seleccione Mes y Año");
            return;
        }
        swal({ 
                title: "¿Seguro(a) que desea actualizar este período?", 
                text: "Este proceso demora varios segundos...", 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                confirmButtonColor: "#DD6B55 !important;", 
                confirmButtonText: "Si, dale no más!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    let dialoguito = bootbox.dialog({ message: '<div class="text-center"><i class="fa fa-spin fa-spinner"></i> Conectando a BSale...</div>', closeButton: true });
                    $.ajax({
                        url: "{{url('docs3/get_docs3_bsale')}}/"+periodo+"/"+mes,
                        type: 'GET',
                        success: function (data){
                            dialoguito.modal('hide');
                            tabla_datos.ajax.reload();
                            bootbox.alert("Proceso concluido");
                        },
                        error: function (data) {
                            dialoguito.modal('hide');
                            bootbox.alert(data);
                        }
                    });
                    
                }
            }
        );
    };


    $(document).on('click', '.generaPdf', function(e){
        var link = this.href;
        
        e.preventDefault();
        swal({ 
                title: "¿Confirma Generación de Guía de Despacho?", 
                text: "Este proceso demora algunos segundos...", 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                cancelButtonColor: "#339933",
                confirmButtonColor: "#5cb85c",
                confirmButtonText: "¿Confirmar!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    window.open(link, '_blank');
                    setTimeout('location.reload()', 3000);
                }
            }
        );
    });

        //****************** PAGOS *****************************************

     $(document).on("click", ".open-Modal", function () {  //pagar factura
            var factura_id = $(this).data('id');
            var monto= $(this).attr('monto');
            $('#monto_a_pagar').html(new Intl.NumberFormat("de-DE").format(monto) );
            $('#montopago').val(monto);
            $('#factura_id').val(factura_id);

           // alert('fid: '+factura_id+ 'monto: '+monto);

        });

     function guardar_pago(){
           var id_factura=$('#factura_id').val();
           var monto=$('#montopago').val();
           var fecha_pago=$('#fechapago').val();
           var tipo_pago=$('select[id=sel_forma_pago]').val();
           //var rut_cliente=$('#rut_cliente').val();
           //var maxmonto=$('#monto_a_pagar').html();
          // maxmonto=maxmonto.replace(".", "", "gi");

           if ((parseInt(monto) >= 1) ){ //&& (parseInt(monto) <= parseInt(maxmonto))
               $('#btnguardar_pago').attr('disabled','true');
             //  alert(monto +" "+fecha_pago+" "+tipo_pago+" "+maxmonto);

              $.get("/documento_tercero/guardar_pago/"+id_factura+"/"+monto+"/"+fecha_pago+"/"+tipo_pago, function (response) {
                   // console.log(response.success)
                  if (response.success===true) {
                        console.log(response.data);
                        $('#div_pago'+response.data).html('<label id="div_pago'+response.data+'"> <a href="#" class="badge badge-warning open-Modal"  onclick="" data-toggle="modal" data-target="#myModal2"  data-id="1" title="Ver Pago" ><i class="fa fa-eye"> </i>Pagado</a></label>')
                        $("#btnguardar_pago").attr('disabled','false');
                        $("#myModal").modal("toggle")
                        
                        swal("Exito!", response.data, "success");
                      
                        
                          
                  }
                  else{
                      $('#btnguardar_pago').attr('disabled','false');
                      swal("Error!", response.msg, "error");
                  }
               });

           }
           else{
               swal('Cometiste un error', 'El monto digitado debe ser entre 1 y '+new Intl.NumberFormat("de-DE").format(maxmonto), 'error');
           }

       }



</script>
@stop