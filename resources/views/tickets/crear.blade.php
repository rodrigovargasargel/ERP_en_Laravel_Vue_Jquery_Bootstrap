@extends('layouts.app')
@section('title')
   Crear Ticket
@endsection
@section('scriptshead')
<style>
    .hidden{
        display:none;
    }
</style>
@endsection
@section('content')



    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li>
                    <a>Ticket</a>
                </li>
                <li class="active">
                    <strong>Crear Ticket</strong>
                </li>
            </ol>
        </div>

    </div>
    @if(old('msg'))
    <div class="alert alert-success">
        {{old('msg')}}
    </div>
    @endif
    <div class="wrapper wrapper-content animated fadeInRight">

        <!-- row formulario ejemplo -->
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">

                    <div class="ibox-title">
                        <h5>Crear Ticket <small> </small></h5>

                    </div>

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

                    <div class="ibox-content">
                        <form name="frmTicket" method="post" action="{{ route('tickets.store') }}" enctype="multipart/form-data"  >
                            {{csrf_field()}}
                            <div class="row">
                                <div class="col-lg-4" style="background-color: #D2F5B3">
                                    <div class="form-group">
                                        <label for="">Cliente</label>
                                        <select value="{{old('cliente_id')}}"  style="border-color: green;" class="selectpicker col-sm-10 form-control" name="cliente_id" id="select_cliente"   data-live-search="true">
                                            <option value="">Seleccione Cliente</option>
                                            @foreach($clientes as $c)
                                                <option value="{{$c->id}}" rut="{{$c->rut}}" {{old('cliente_id')==$c->id?'selected':''}}>{{$c->nombre}} {{$c->rut}}-{{$c->dv}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                               </div> 
                            </div>   

                            <div class="row">   
                                  
                                <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Servicio</label>
                                           <select name="servicios_id" style="border-color: green;" class=" col-sm-10 form-control " value="{{old('servicios_id')}}"  id="select_servicios"  data-live-search="true">
                                            <option value="">-Selecione-</option>
                                            
                                            </select>
                                            <div class="btn_modal_cliente" id="btn_modal_cliente" style="display: none;">
                                                <a href="#" class="btn btn-info"   data-toggle="modal" data-target="#myModal"> Ver Cliente</a>
                                            </div>
                                            <div class="detalle_cliente" id="detalle_cliente"></div>
                                        </div>
                                </div>
                                    
                                
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="">Origen</label>
                                        <select value="{{old('origen_id')}}" name="origen_id" id="origen_id" class="form-control">
                                            <option value="">Seleccione Origen</option>
                                            @foreach ($origenes as $o)
                                                <option value="{{$o->id}}" {{old('origen_id')==$o->id?'selected':''}}>{{$o->nombre}}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>

                                
                                
                            </div>
                            <div class="row">
                                <div class="col-lg-4" id="div_nombre_solicitante">
                                    <div class="form-group">
                                        <label for="">Nombre Solicitante</label>
                                        <input type="text" name="nombre_solicitante" id="nombre_solicitante" class="form-control">

                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-4" id="div_nombre_solicitante">
                                    <div class="form-group">
                                        <label for="">Contacto Solicitante (Mail/Telefono)</label>
                                        <input type="text" name="contacto_solicitante" id="contacto_solicitante" class="form-control">

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="">Area</label>
                                        <select name="area_id" id="area_id" value="{{old('area_id')}}" class="form-control">
                                            <option value="">Seleccione Area</option>
                                            <!-- condicion if para que nivel 1 no pueda seleccionar logistica id=3) -->
                                            @foreach ($areas as $a)
                                                @if((@Auth::user()->nivel != 1) || ($a->id!=3))
                                                
                                                
                                                <option value="{{$a->id}}" {{old('area_id')==$a->id?'selected':''}}>{{$a->nombre}}</option>
                                               @endif
                                            @endforeach
                                        </select>

                                    </div>
                                </div>   
                            </div>
                            <div class="row">
                                <div class="col-lg-4 " id="tipo">
                                    <div class="form-group">
                                        <label for="">Tipo <span class="text-danger"> * Tipo de Ticket *</span></label>
                                        <select name="tipo_id" id="tipo_id" value="{{old('tipo_id')}}" class="form-control">
                                            <option value="">Seleccione Tipo</option>
                                           
                                        </select>

                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-lg-4 hidden">
                                    <div class="form-group">
                                        

                                        <label for="">Nivel</label>
                                        <select name="nivel_id" id="nivel_id" value="{{old('nivel_id')}}" class="form-control">
                                            <option value="">Seleccione Nivel</option>
                                            @foreach ($niveles as $n)
                                                <option value="{{$n->id}}" {{old('nivel_id')==$n->id?'selected':''}}>{{$n->nombre}}</option>
                                            @endforeach

                                        </select>

                                    </div>
                                </div>
                                
                               <div class="col-lg-4" style="visibility: hidden;">
                                    <div class="form-group">
                                        <label for="">Prioridad</label>
                                        <select name="prioridad_id" class="form-control" value="{{old('prioridad_id')}}">

                                            @foreach ($prioridades as $p)
                                                <option {{old('prioridad_id')==$p->id?'selected':''}} value="{{$p->id}}">{{$p->nombre}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 hidden" id="tecnico">
                                    <div class="form-group">
                                            <label for="">Técnico</label>
                                            <select value="{{old('tecnico_id')}}" name="tecnico_id" id="select_tecnicos" class="selectpicker form-control" data-live-search="true" >
                                                <option value="">Seleccione Técnico</option>
                                                @foreach ($tecnicos as $t)
                                                    <option value="{{$t->id}}" {{old('tecnico_id')==$t->id?'selected':''}}>{{$t->nombre}}</option>
                                                @endforeach
                                            </select>

                                    </div>
                                </div>
                                <div class="col-lg-4 hidden" id="estacion">
                                    <div class="form-group">
                                            <label for="">Estacion</label>
                                            <select value="{{old('estacion_id')}}" name="estacion_id" class="form-control">
                                                <option value="">Seleccione Estación</option>
                                                @foreach ($estaciones as $e)
                                                    <option value="{{$e->id}}" {{old('estacion_id')==$e->id?'selected':''}}>{{$e->nombre}}</option>
                                                @endforeach
                                            </select>

                                    </div>
                                </div>
                            </div>
                            
                           

                            <div class="row">
                               
                                <div class="col-lg-4 hidden" id="fecha">
                                    <div class="form-group">
                                        <label for="">Fecha Visita</label>
                                        <input type="date" class="form-control" name="fecha_visita" value="{{old('fecha_visita')}}">
                                    </div>
                                </div>
                                <div class="col-lg-4 hidden" id="hora">
                                    {{-- <div class="form-group">
                                        <label for="">Hora Visita</label>
                                        <input type="time" class="form-control" name="hora_visita" value="{{old('hora_visita')}}">
                                    </div> --}}
                                    <div class="form-group">
                                        <label for="">Horario</label>
                                        <select value="{{old('ticket_horarios_id')}}" class="col-sm-10 form-control" name="ticket_horarios_id" id="ticket_horario">
                                            <option value="">Seleccione Bloque</option>
                                            @foreach($ticket_horarios as $h)
                                        <option value="{{$h->id}}" {{old('ticket_horarios_id')==$h->id?'selected':''}}>{{ date('H:i', strtotime($h->hora_desde))}} - {{ date('H:i',strtotime($h->hora_hasta))}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                            </div>

                        


                            <div class="row">
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="">Descripción <small>(Máx. 1500 caracteres)</small></label>
                                        <textarea maxlength="1500" name="descripcion" value="{{old('descripcion')}}" id="" cols="30" rows="5" class="form-control">{{old('descripcion')}}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="    col-lg-6">
                                        <div class="form-group col-lg-3">
                                            <a data-toggle="modal" data-target="#myModal2"   class="btn btn-primary open-Modal2"> <i class="fa fa-upload" title="Adjuntar Imagen o Ficha"></i> Subir Adjunto</a>
                                        </div>
                                        <div class="form-group col-lg-3">
                                        <button  class="ladda-button btn btn-primary"  data-style="expand-left"  type="submit" onclick=""><i class="fa fa-save"></i> Crear</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                              <!-- ###################### subir archivos ########################## -->
               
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
                                                <button type="button" class="btn btn-white" data-dismiss="modal">Agregar</button>
                                                
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>

        

    </div>
                <!--  $#$########## MODALES #################   -->

                <div class="modal inmodal" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
                           <div class="modal-dialog">
                               <div class="modal-content animated bounceInRight">

                                   <div class="modal-header">
                                      <h2>  Información de cliente </h2>
                                   </div>
                                   <div class="modal-body" id="modal-body">
                                   </div>
                                </div>
                            </div>
                </div> 

              
      
        @endsection
<!-- tus funciones javascript locales -->
        @section('mijava')
            <script>
                $(document).ready(function() {
                    /* cargando tipos de tickes para filtrar segun area seleccionada */    
                    var tempArray = <?php echo json_encode($tipos); ?>;
                    var cont=0;
                    //console.log(tempArray);
                    tempArray.forEach(function(entry) {
                        if (tempArray[cont].area_id==1){
                            console.log(tempArray[cont]);
                             $("#tipo_id").append('<option value="'+tempArray[cont].id+'">'+tempArray[cont].nombre+'</option>');
                        }
                        
                        cont=cont+1;
                    });

                    /*marcando por defecto estado creado*/
                    $("#select_estado option[value='1']").prop('selected', true);
                    /*marcando por defecto estado creado*/

                    /*marcando por defecto origen llamado telefónico*/
                    $("#origen_id option[value='1']").prop('selected', true);
                    /*marcando por defecto origen llamado telefónico*/

                    /*marcando por defecto el area Area Tecnica*/
                    $("#area_id option[value='1']").prop('selected', true);
                    /*marcando por defecto el area Area Tecnica*/

                    /*marcando por defecto el tipo Solicitud Cliente*/
                   /* $("#tipo_id option[value='1']").prop('selected', true);*/
                    /*marcando por defecto el tipo Solicitud Cliente*/

                    /*marcando por defecto el nivel Nivel 1*/
                    $("#nivel_id option[value='1']").prop('selected',true);
                    /*marcando por defecto el nivel Nivel 1*/



                    var servicios_id = {!! json_encode(old('servicios_id')) !!};
                    var cliente_id = {!! json_encode(old('cliente_id')) !!};
                    var nivel_usuario = {!! json_encode(Auth::user()->nivel)!!};

                    
                    console.log('nivel usuario',nivel_usuario);

                    if(cliente_id){
                        var opcion = $('#select_cliente').find('option:selected');
                        var rut = opcion.attr("rut"); 
                        console.log('servicios_old',servicios_id,'rut',rut);
                        $.ajax({

                            url: '/inventarios/cargar_servicios/'+rut,
                            //type: $(dis).attr("method"),
                            dataType: "JSON",
                            //data: new FormData(this),
                            processData: false,
                            contentType: false,

                            //dataType: 'json',
                            success: function (data) {
                                console.log('servicios: '+data.servicios.length);
                                $("#select_servicios").empty();
                                for(var i=0; i<data.servicios.length; i++){
                                // console.log('servicios2: '+data.servicios);
                                    $("#select_servicios").append("<option value='"+data.servicios[i].Id+"'> "+data.servicios[i].Codigo +"  **   "+data.servicios[i].Conexion+"</option>")
                                }

                                $("#select_servicios option[value='"+servicios_id+"']").prop('selected', true);


                            },
                            error: function (data) {

                                swal("ERROR", "NO ha seleccionado ningun cliente", "error");


                            }
                        });
                    }

                    $("#area_id").change(function(){


                        var id = $(this).children("option:selected").val();
                         var conta=0;
                         $("#tipo_id").empty(); 
                         $("#tipo_id").append('<option value="">-Seleccione-</option>');  
                            tempArray.forEach(function(entry) {
                                if (tempArray[conta].area_id==id){
                                    console.log("holaa:"+tempArray[conta]);
                                    $("#tipo_id").append('<option value="'+tempArray[conta].id+'">'+tempArray[conta].nombre+'</option>');
                                     }
                        
                                conta=conta+1;
                    });
                            

                        if(id == 3){
                            /*seleccionando por defecto nivel Terreno cuando el area sea Torre Control*/
                            $("#nivel_id option[value='3']").prop('selected', true);
                            if(nivel_usuario != 1){
                                $("#fecha").removeClass("hidden");
                                $("#hora").removeClass("hidden");

                                $('#tipo').removeClass('hidden');
                                $('#tecnico').removeClass('hidden');
                                $('#estacion').removeClass('hidden');
                            }

                        }else{
                            $("#nivel_id option[value='1']").prop('selected', true);
                            $( "#fecha" ).addClass( "hidden" );
                            $( "#hora" ).addClass( "hidden" );

                            //$('#tipo').addClass('hidden');
                            $('#tecnico').addClass('hidden');
                            $('#estacion').addClass('hidden');
                        }

                        if(id==2){
                            $("#nivel_id option[value='2']").prop('selected', true);
                        }
                    })

                    $("#nivel_id").change(function(){
                        /*cargar tecnicos*/
                        var id = $(this).children("option:selected").val();
                        if(id == 3){
                            

                            /*seteando el area   Torre control cuando el nivel sea 3 (Terreno)*/
                            $("#area_id option[value='3']").prop('selected', true);
                            if(nivel_usuario != 1){
                                $("#fecha").removeClass("hidden");
                                $("#hora").removeClass("hidden");

                                $('#tipo').removeClass('hidden');
                                $('#tecnico').removeClass('hidden');
                                $('#estacion').removeClass('hidden');
                            }
                            

                        }/*else if(id == 1 || id == 2){*/
                        else{
                            $("#area_id option[value='1']").prop('selected', true);
                            $( "#fecha" ).addClass( "hidden" );
                            $( "#hora" ).addClass( "hidden" );

                           // $('#tipo').addClass('hidden');
                            $('#tecnico').addClass('hidden');
                            $('#estacion').addClass('hidden');

                        }

                        if(id == 2 || id == 3){
                            
                            $.ajax({

                                url: `/usuarios/nivel_usuario/${id}`,
                                dataType: "JSON",
                                processData: false,
                                contentType: false,
                                success: function (data) {
                                    console.log('tecnicos: '+data.tecnicos.length);
                                    $("#select_tecnicos").empty();
                                    data.tecnicos.forEach(t => {
                                        $("#select_tecnicos").append(`<option value="${t.id}">${t.nombre}</option>`);
                                    });

                                },
                                error: function (data) {

                                    //swal("ERROR", "NO ha seleccionado ningun cliente", "error");


                                }
                            });
                        }
                        //alert(id);
                    });
                    
                    $("#select_cliente").change(function(){

                        var rut = $(this).children("option:selected").attr('rut');
                          // $("#select_servicios").addClass( "selectpicker" );         
                        $.ajax({

                            url: "{{url('/inventarios/cargar_servicios')}}/"+rut,
                            //type: $(dis).attr("method"),
                            dataType: "JSON",
                            //data: new FormData(this),
                            processData: false,
                            contentType: false,

                            //dataType: 'json',
                            success: function (data) {
                                console.log('servicios: '+data.servicios.length);
                                console.log(data);
                                $("#detalle_cliente").html(data.servicios[0]);
                                $("#select_servicios").empty();
                                //$("#select_servicios").addClass("selectpicker"); 
                                $("#select_servicios").addClass("col-sm-10");
                                $("#select_servicios").addClass("form-control ");
                                var htm_cliente= "Cliente: " +data.servicios[0].Contacto+" </br>Codigo: "+ data.servicios[0].Codigo +  "</br>" ;
                                htm_cliente= htm_cliente +"Conexion : "+data.servicios[0].Conexion+"  -   "+data.servicios[0].Direccion+"</br>";
                                 htm_cliente= htm_cliente +"Tipo de Servicio : "+data.servicios[0].mantenedor_servicios.servicio+"</br>";
                                 htm_cliente= htm_cliente +"Creado : "+data.servicios[0].create_at+"</br>";
                                 htm_cliente= htm_cliente +"Latitud : "+data.servicios[0].Latitud+"  -   Longitud: "+data.servicios[0].Longitud+"</br>"
                                 htm_cliente= htm_cliente +"PosibleEstacion : "+data.servicios[0].PosibleEstacion+"</br>";
                                 htm_cliente= htm_cliente +"UrlGraficos : "+data.servicios[0].UrlGraficos+"</br>";
                                 htm_cliente= htm_cliente +"UsuarioPppoe : "+data.servicios[0].UsuarioPppoe+"</br>";

                                 htm_cliente= htm_cliente +"<hr></br>";
                                /* htm_cliente= htm_cliente +"Velocidad : "+data.servicios[0].arriendo_equipos.Velocidad+"</br>";
                                 htm_cliente= htm_cliente +"Plan : "+data.servicios[0].arriendo_equipos.Plan+"</br>"; */
                                 htm_cliente= htm_cliente +"Estado : "+data.servicios[0].estado_servicios.nombre+"</br>";
                                    
                                 htm_cliente= htm_cliente +"<hr></br>";

                                    if (data.servicios[0].ultima_factura !== null)
                                    {
                                     htm_cliente= htm_cliente +"Nro Ultima Factura : "+data.servicios[0].ultima_factura.NumeroDocumento+"</br>";
                                     htm_cliente= htm_cliente +"Fecha Facturacion : "+data.servicios[0].ultima_factura.FechaFacturacion+"</br>"; 
                                     htm_cliente= htm_cliente +"Fecha Vencimiento : "+data.servicios[0].ultima_factura.FechaVencimiento+"</br>";  
                                     htm_cliente= htm_cliente +"Url Factura : "+data.servicios[0].ultima_factura.UrlPdfBsale+"</br>";
                                       if (data.servicios[0].ultima_factura.pagos.length !== 0){
                                         htm_cliente= htm_cliente +"Fecha Pago : "+data.servicios[0].ultima_factura.pagos[0].FechaPago+"</br>"; 
                                          htm_cliente= htm_cliente +"Monto Pagado : "+data.servicios[0].ultima_factura.pagos[0].Monto+"</br>";

                                       }
                                         
                                        else{
                                            htm_cliente= htm_cliente +" <label class='text-danger'> Pagos : NO PAGADO</label></br>";
                                        }
                                     }         
                                           
                                        
                                  
                               

                                for(var i=0; i<data.servicios.length; i++){
                                 console.log('servicios2: '+data.servicios);
                                    $("#select_servicios").append("<option value='"+data.servicios[i].Id+"'> "+data.servicios[i].Codigo  +" - "+data.servicios[i].Descripcion+"  - "+data.servicios[i].Conexion+"  -   "+data.servicios[i].Direccion+ " " +data.servicios[i].estado_servicios.nombre+"</option>")
                                }
                                 //$("#select_servicios").addClass("selectpicker");
                                 $("#select_servicios").selectpicker('refresh');     
                                $("#modal-body").html(htm_cliente);
                                $("#btn_modal_cliente").css('display','block');

                                 

               },
                            error: function (data) {

                                swal("ERROR", "NO ha seleccionado ningun cliente", "error");


                            }
                        });

                    });



                    // $('.footable').footable();
                    // $('.footable2').footable();

                    /*$('.dataTables-example').DataTable({

                        pageLength: 25,
                        order: [[0, "desc"]],
                        responsive: true,
                        dom: '<"html5buttons"B>lTfgitp',
                        sum: 5,
                        buttons: [

                            {extend: 'excel', title: 'Documentos Pagados'},
                            {extend: 'pdf', title: 'Documentos Pagados'},


                        ],


                    });*/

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


            </script>
@endsection