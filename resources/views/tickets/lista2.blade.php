@extends('layouts.app')
@section('title')
    Tickets
@endsection
@section('content')
    <?php
    if (isset($area_old)){
        $areaold=$area_old;
    }
    else{
        $areaold="0";
    }
    use Carbon\Carbon;

    ?>

    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Tickets</a>
                </li>
                <li class="active">
                    <strong>Lista2</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">
                <a href="{{ url('/tickets/create') }}" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
            </div>
        </div>
        <div class="row col-lg-12">
            @if(old('msg'))
                <div class="alert alert-success">
                    {{old('msg')}}
                </div>
            @endif
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <div class="col-lg-4">
                            <h5><i class="fa fa-files-o"></i>  Tickets Emitidos</h5>
                        </div>

                        <div class="col-lg-8 ">
                            <form name="filtro" id="filtro" method="put" action="{{ url('tickets/show') }}">
                                {{csrf_field()}} {{ method_field('PUT') }}
                                
                                <div class="col-lg-7">
                                    
                                 <select   style="border-color: green;" class="selectpicker col-sm-10 form-control text-success" name="cliente" id="cliente"   data-live-search="true" onchange="$('#toggleSpinners').click(); this.form.submit()">
                                            <option value="0">-Seleccione Cliente-</option>
                                            @foreach($clientes as $c)
                                                <option value="{{$c->rut}}" rut="{{$c->rut}}" {{old('cliente_id')==$c->id?'selected':''}}>{{$c->nombre}} {{$c->rut}}-{{$c->dv}}</option>
                                            @endforeach

                                        </select>
                                </div>
                                                                <div class="col-lg-3">
                                    <select class="selectpicker form-control " style="border-color: green;" name="area" id="area" data-live-search="true" onchange="$('#toggleSpinners').click(); this.form.submit()" >
                                        <option value=0>-Todas las Areas-</option>
                                        @foreach($areas as $area)
                                            <option value="{{$area->id}}" {{ $areaold ==$area->id ? 'selected' : '' }} id="{{$area->id}}">{{$area->nombre}} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-2 pull-right " >
                                   <input type="button" class="btn btn-danger" name="TraerTickets" value="Traer Todos los Tickets" onclick=" $('#toggleSpinners').click(); this.form.submit();">     
                                </div>

                            </form>

                        </div>



                    </div>
                    <div class="ibox-content">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Fecha Hora</th>
                                    <th>Modificado</th>
                                    <th>Tipo</th>
                                    <th>Solicitante</th>
                                    <th width="10%">Contacto</th>

                                    <th>Cliente</th>
                                    <th>Servicio</th>
                                    <th>Creado Por</th>
                                    <th>Area Actual</th>
                                  
                                    <th>Estado</th>
                                    <th>Archivos</th>
                                    <th>Opciones</th>
                                    <th>OT</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($tickets  as $key=>$ticket)
                                    <?php
                                    if($ticket->estado=="Cerrado"){
                                        $clase="text-muted xs";
                                        $badge="badge";
                                    }
                                    else{
                                        $clase="text-success";
                                        $badge="badge badge-success";
                                    }
                                    ?>
                                    <tr>
                                        <td class="{{$clase}}" >
                                            {{@$ticket->id}}
                                        </td>
                                        <td class="{{$clase}}">
                                            {{@$ticket->created_at}}
                                        </td>
                                        <td class="{{$clase}}">
                                            {{@$ticket->updated_at}}
                                        </td>
                                        <td class="{{$clase}}">
                                            {{@$ticket->nombre_tipo}}
                                        </td>
                                        <td class="{{$clase}}">
                                            {{@$ticket->nombre_solicitante}}
                                        </td>
                                        <td class="{{$clase}}">
                                            <?php
                                            $contacto=explode(" ",$ticket->contacto);
                                            if (strlen($contacto[0])>10)
                                                $contact="Modifique contacto";
                                            else
                                                $contact=$ticket->contacto;
                                            ?>
                                            {{$contact}}
                                        </td>


                                        <td class="{{$clase}}">
                                            {{@$ticket->cliente}}

                                        </td>
                                        <td class="{{$clase}}">

                                            <span class="text-info">{{@$ticket->conexion}} {{@$ticket->direccion}}</span>
                                        </td>

                                        <td class="{{$clase}}">
                                            {{@$ticket->creado}}
                                        </td>
                                        <td class="{{$clase}}">
                                            {{@$ticket->area}}
                                        </td>
                                        
                                        <td class="{{$clase}}">
                                            @if(@$ticket->ticket_estado->nombre =="Ejecutado")
                                                <span class="badge badge-primary"> {{@$ticket->estado}}</span>
                                            @else
                                                <span class="{{$badge}}"> {{@$ticket->estado}}</span>
                                            @endif
                                        </td>
                                        <!--<td> Técnico</td>-->

                                        <td class="{{$clase}}">
                                            @if((@$ticket->archivos != null))

                                                    <?php
                                                    $archivoss=explode(',',$ticket->archivos);

                                                    for($i=0; $i< count($archivoss);$i++)
                                                    {


                                                        $archivo=explode('.',$archivoss[$i]);
                                                    // echo $archivo[1];
                                                        if(($archivo[1]=='png') ||($archivo[1]=='jpg')||($archivo[1]=='jpeg')||($archivo[1]=='gif'))
                                                        {
                                                        ?>
                                                        <a data-toggle="modal" data-target="#myModal3"  data-id="{{$archivo[0]}}.{{$archivo[1]}}" class="open-Modal"> <i class="{{$clase}} fa fa-file-image-o "></i></a>
                                                        <?php
                                                        }
                                                        if ($archivo[1]=='pdf')
                                                        {
                                                        ?>


                                                        <a  target="_blank"  href="{{'/storage/'}}{{$archivo[0]}}.{{$archivo[1]}}" > <i class="{{$clase}} fa fa-file-pdf-o "></i></a>
                                                        <?php  }
                                                        if(($archivo[1]=='doc')||($archivo[1]=='docx')||($archivo[1]=='xls')||($archivo[1]=='xlsx'))
                                                        {
                                                        ?>

                                                        <a  target="_blank"  href="{{'/storage/'}}{{$archivo[0]}}.{{$archivo[1]}}" > <i class="{{$clase}} fa fa-file-archive-o "></i></a>
                                                            <?php  }
                                                    }

                                                        ?>



                                            @endif
                                        </td>


                                        <td class="{{$clase}}">

                                            <a href="#" onclick="cargarComentarios({{$ticket}})"><i class="fa fa-comment  {{$clase}}" title="Comentarios"></i> {{$ticket->comentarios +1 }} </a>  |
                                            @if ($ticket->estado != "Cerrado")
                                                @if(($ticket->estado_id == 7)&&($ticket->area_id == 3))
                                                    @if($ticket->ot == null)
                                                        <a href="{{ url('/tickets/'.$ticket->id.'/edit/') }}" ><i class="fa fa-cog text-danger {{$clase}}" title="Cerrar Ticket"></i></a> |
                                                    @endif
                                                @else
                                                    <a href="{{ url('/tickets/'.$ticket->id.'/edit/') }}" ><i class="fa fa-edit {{$clase}}" title="Editar Ticket"></i> </a> |
                                                @endif
                                            @endif
                                           <a data-toggle="modal" data-target="#myModal2"  data-id="{{@$ticket->id}}" class="open-Modal2"> <i class="fa fa-upload {{$clase}} " title="Adjuntar Imagen o Ficha"></i></a>
                                        </td>
                                        <td class="{{$clase}}" >
                                            @if (($ticket->ot  !=  null))
                                                @php ($fila = $ticket->ot)
                                                <a target="_blank" class="fa fa-eye {{$clase}}" title="VER OT" href="{{ route('ots.show', $fila) }}"></a>
                                            @elseif (($ticket->area == "Logistica")&&($ticket->estado != "Cerrado"))
                                                <a class="fa fa-copy {{$clase}}" title="CREAR OT" href="{{ route('ots.crear',$ticket->id) }}"></a>
                                            @endif

                                            @if (($ticket->ot  !=  null) && ( (@Auth::user()->tipo_usuario ==1) || (@Auth::user()->tipo_usuario ==0) ))

                                                @if($ticket->estado == "Ejecutado" )
                                                    <a class="btn-sm fa fa-cog text-danger btn-cerrar cierre{{ $ticket->id }}" attr="{{ @$ticket->id }}" ot="{{ $ticket->id }}" estado="7" title="CERRAR OT"></a>
                                                @endif
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <!-- subida de archivos-->
    <div class="modal inmodal" id="myModal2" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <form name="form_archivos" id="form_archivos" enctype="multipart/form-data" class="form-horizontal" method="post">
                {{csrf_field()}}
                <div class="modal-content animated bounceInRight">
                    <div class="modal-header">
                        <h4 class="modal-title">Subir Imagen o Archivos  del Ticket  <i class="fa fa-upload"></i></h4>
                        <div>
                            @if (count($errors)>0)
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach($errors->all() as $error)
                                            <li>{{$error}}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-body">

                        <input type="hidden" name="id_report" id="id_report" value="">
                        <div class="ibox-content">
                            <div class="row">

                                <div class="col-lg-12">
                                    <div class="fileinput fileinput-new " data-provides="fileinput">
                                                                                             <span class="btn btn-default btn-file "><text class="text-success" >Puede Seleccionar varios a la vez</text>
                                                                                             <input type="file" class="form-control" id="archivo[]" name="archivo[]" multiple/>
                                                                                             </span>
                                    </div>
                                </div>

                            </div>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" >Subir Archivo(s)</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!--show archivos adjuntos-->
    <div class="modal fade " id="myModal3" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog   modal-lg ">
            <div class="modal-content animated bounceInRight modal-lg  modal- ">
                <!-- <div class="modal-header">
                     <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                     <i class="fa fa-laptop modal-icon"></i>
                     <h4 class="modal-title">Modal title</h4>
                     <small class="font-bold">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</small>
                 </div>-->
                <div class="modal-body">

                    <div class="dropbox">
                        <img  id="imageBox"  class="img-responsive img-thumbnail" >
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>


    <!-- historial -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">Historial Ticket <div id="encabezado_ticket"></div></h4>
                </div>
                <div class="modal-body">
                    <h3 style="width: 100%;background-color:#4CAF50;color:#fff;padding:0.1em;">Comentarios</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div id="tabla_comentarios"></div>
                        </div>
                    </div>
                    <h3 style="width: 100%;background-color:#03A9F4;color:#fff;padding:0.1em;">Eventos</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div id="tabla_auditoria"></div>
                        </div>
                    </div>
                </div>
                {{-- <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  <button type="button" class="btn btn-primary">Save changes</button>
                </div> --}}
            </div>
        </div>
    </div>

    @if ((@Auth::user()->tipo_usuario ==1)|| (@Auth::user()->tipo_usuario ==0))
        @include('ticket_ot.modal_cerrar_ot')
    @endif

@endsection
@section('mijava')
    <script>

        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                pageLength: 100,
                responsive: true,
                order: [[2, "desc"]],
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Tickets de Teledata'},
                    {extend: 'pdf', title: 'Tickets de Teledata'},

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
                language:{
                    processing:     "Cargando...",
                    zeroRecords:    "No se Encontraron Coincidencias",
                    info:           "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty:      "Mostrando 0 a 0 de 0 registros",
                    lengthMenu:     "Mostrar _MENU_ Registros",
                    search:         "Buscar:",
                    searchPlaceholder: "Buscar registros...",
                    infoFiltered:   "(Filtrados de _MAX_ Registros Totales)",
                    paginate: {
                        first:      "Primero",
                        last:       "Ultimo",
                        next:       "Siguiente",
                        previous:   "Anterior"
                    }
                }


            });

        });

        $('.delbodega').click(function () { //RV Dice: SWAL para eliminar informes

            var dis=this;

            swal({
                    title: "Estas seguro de eliminar?",
                    text: "no podrás recuperar este registro en el futuro!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Sí, Eliminar no mas!",
                    cancelButtonText: "No, me arrepentí!",
                    closeOnConfirm: false,
                    closeOnCancel: false },
                function (isConfirm) {
                    if (isConfirm) {
                        //console.log('holaa: '+ (dis.name));
                        $.get("/mantenedores/bodegas_eliminar/"+dis.id+"", function (response) {
                            // console.log(response.success)
                            $(dis).closest('tr').remove();
                        });

                        swal("Eliminado!", "Este registro ha sido eliminado.", "success");
                    } else {
                        swal("Cancelado", "Este registro aun sigue vigente :)", "error");
                    }
                });
        });

        function cargarComentarios(ticket){
            console.log('idtiket: ',ticket.id);
            $.ajax({
                type:'GET',
                dataType:'json',
                url:`{{ url('/') }}/ticket/${ticket.id}/resumen_historico`,

                success:function(data){

                    let encabezado;
                    let comentarios = data.comentarios;
                    let auditorias = data.auditorias;
                    if (ticket.clientes !== null) {
                        $('#encabezado_ticket').html('Id N° '+ticket.id + ' ||  Creado Por: '+ticket.creado + ' ||  Area: '+ticket.area + ' || Cliente: '+ticket.cliente);
                    }
                    else{
                        $('#encabezado_ticket').html('Id N° '+ticket.id + ' ||  Creado Por: '+ticket.creado + ' ||  Area: '+ticket.area );
                    }

                    let tabla_comentarios = `
                    <div class="table-responsive">
                    <table class="table table-bordered">
                                <th>
                                    Fecha
                                </th>
                                <th>
                                    Usuario
                                </th>
                                 <th>
                                    Area
                                </th>
                                <th>
                                    Comentario
                                </th>
                            </tr>
                        </thead>
                        <tbody>`;
                    tabla_comentarios += '<tr><td>'+ticket.created_at+'</td><td>'+ticket.creado+'</td><td>'+ticket.area+'</td><td>'+ticket.descripcion+'</td></tr>'
                    comentarios.forEach(c => {
                        tabla_comentarios += `<tr><td>${c.created_at}</td><td>${c.usuario.nombre}</td><td>${c.usuario.area.nombre}</td><td>${c.comentario}</td></tr>`;
                });
                    tabla_comentarios += `</tbody></table></div>`;

                    $('#tabla_comentarios').html(tabla_comentarios);


                    /*tabla auditoria*/
                    let tabla_auditoria = `
                    <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>
                                    Fecha
                                </th>
                                <th>
                                    Evento
                                </th>
                                <th>
                                    Usuario
                                </th>
                                <th>
                                    Comentario
                                </th>
                            </tr>
                        </thead>
                        <tbody>`;
                    auditorias.forEach(c => {
                        tabla_auditoria += `<tr><td>${c.created_at}</td><td>${c.ticket_auditoria_evento.nombre}</td><td>${c.usuario.nombre}</td><td>${c.comentario}</td></tr>`;
                });
                    tabla_auditoria += `</tbody></table></div>`;

                    $('#tabla_auditoria').html(tabla_auditoria);

                    $('#myModal').modal('show');


                }

            });
        };


        // abrir modal para ver cargar archivos en compra finalizada.

        $(document).on("click", ".open-Modal2", function () {
            var myDNI = $(this).data('id');
            document.getElementById('id_report').value =  myDNI ;
        });

        //********************************************************** subir y guardar archivos desde la modal ********************************

        $('#form_archivos').on('submit',function(e) {
            e.preventDefault(e);
            var dis=this;
            console.log( id_report);
            console.log(dis);
            $.ajax({

                url: '{{url('/')}}/ticket/subir_archivos',
                type: "POST",
                dataType: "JSON",
                data: new FormData(this),
                processData: false,
                contentType: false,

                //dataType: 'json',
                success: function (data) {
                    //console.log(data);
                    $('#form_archivos').trigger("reset");
                    swal("OK", "Registro Guardado", "success");
                    $('#myModal2').hide(); //cierre de modal
                    location.reload();

                },
                error: function (data) {
                    $('#form_archivos').trigger("reset");
                    swal("ERROR", "NO seleccionaste ningun archivo!", "error");
                    $('.modal-backdrop').remove();//eliminamos el backdrop del modal

                }
            })

        });
        // abrir modal para ver archivos adjuntos
        $(document).on("click", ".open-Modal", function () {
            var myDNI = $(this).data('id');
            document.getElementById('imageBox').src = '{{'../storage/'}}' + myDNI ;
        });

        $(document).on('click', '.btn-cerrar', function() {
            $(".id_tkt").html($(this).attr('attr'));
            $("#nro_ot2").val($(this).attr('ot'));
            $("#id_tkt2").val($(this).attr('attr'));
            $('#modal-cerrar-ot').modal('show');
        });


        $('body').on('click', '#cerrar-ot', function() {
            $('#cerrar-ot').attr('disabled','disabled');
            var id = $('#nro_ot2').val();
            var url = "{{ url('ots/cerrar_ot') }}/"+id
            var formElement = document.getElementById("form-cerrar");
            var formData = new FormData(formElement);
            if ($('#obs_cierre_ot').val() != "") {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache:false,
                    success: function(response) {
                        $('#cerrar-ot').removeAttr('disabled');
                        var data = JSON.parse(response)
                        if (( data.estado != null) && (data.estado == "OK")) {
                            $('#modal-cerrar-ot').modal('hide');
                            $('.cierre'+id).attr('estado',8);
                            $('.cierre'+id).addClass('hidden');
                            $('.ot-'+id).html('Cerrado');
                            bootbox.alert(data.msge);
                            location.reload();
                        } else {
                            bootbox.alert('Ha ocurrido un error :-(  No se cambió estado');
                        }
                    },
                    error:function (jqXHR, exception) {
                        $('#cerrar-ot').removeAttr('disabled');
                        let errores = "";
                        obj = jqXHR.responseJSON.errors;
                        Object.keys(obj).forEach(function(key) {
                            errores += obj[key];
                        })
                        bootbox.alert('Ha ocurrido un error :-( '+ errores );
                    }
                });
            } else {
                $('#cerrar-ot').removeAttr('disabled');
                bootbox.alert('No puede cerrar ot sin registrar una observación');
            }

        });

    </script>
@endsection

