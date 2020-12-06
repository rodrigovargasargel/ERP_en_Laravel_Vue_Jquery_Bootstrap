@extends('layouts.app')
@section('title')
   Detalle Ticket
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
                    <strong>Detalle Ticket</strong>
                </li>
            </ol>
        </div>

    </div>
    {{-- @if(old('msg'))
    <div class="alert alert-success">
        {{old('msg')}}
    </div>
    @endif --}}
    <div class="wrapper wrapper-content animated fadeInRight">

        <!-- row formulario ejemplo -->
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">

                    <div class="ibox-title">
                    <h5>Detalle Ticket N° {{$ticket->id}}<small> </small></h5>

                    </div>

                    

                    <div class="ibox-content">
                        
                        <div class="row">
                            <div class="col-md-12" id="tabs_checklist">
                                
                            </div>
                        </div>

                        

                        <div id="test"></div>
                        <div id="tabs_contenido"></div>
                    </div>
                </div>
            </div>
        </div>

        

    </div>
        @endsection
<!-- tus funciones javascript locales -->
        @section('mijava')
        
            <script>
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var checklists = {!! json_encode($checklists->toArray()) !!};
                var ticket = {!! json_encode($ticket->toArray())!!};
                var respuestas = {!! json_encode($respuestas->toArray())!!};
                console.log('respuestas',respuestas);
                function armarChecklist(){
                    let tabs = `<ul class="nav nav-tabs" role="tablist">`;
                    let tab_contenido = `<div class="tab-content">`;
                    checklists.forEach((check,index) => {
                        tabs += `<li role="presentation" class="${check.id == 1?'active':''}"><a href="#${check.id}" aria-controls="${check.id}" role="tab" data-toggle="tab">${check.nombre}</a></li>`;
                        let secciones = ``;
                        check.secciones.forEach(seccion => {
                            let tabla = `<table class="table table-bordered"><tbody><tr><td style="background-color:#CFD8DC;">${seccion.nombre}</td>`;
                            seccion.parametros.forEach(p => {
                                let input = ``;
                                if(p.tipo == 'texto'){
                                    let resp = respuestas.find(item=>{
                                        return item.seccion_checklist_has_parametro_id == p.pivot.id
                                    });
                                    console.log('res',resp);
                                    input += `<input style="width:100%;" type="text" id="${p.pivot.id}" value="${resp?resp.respuesta_texto:''}"/>`;
                                }
                                if(p.tipo == 'numero'){
                                    let resp = respuestas.find(item=>{
                                        return item.seccion_checklist_has_parametro_id == p.pivot.id
                                    });
                                    input += `<input style="width:100%;" type="number" id="${p.pivot.id}" value="${resp?resp.respuesta_numerica:''}"/>`
                                }
                                if(p.tipo == 'radio'){
                                    let resp = respuestas.find(item=>{
                                        return item.seccion_checklist_has_parametro_id == p.pivot.id
                                    });
                                    let valor = null;
                                    if(resp){
                                        valor = resp.respuesta_numerica;
                                    }
                                    input = ` <label class="radio-inline"><input type="radio" name="${p.pivot.id}" ${valor == 1?'checked':null} value="1">Si</label>
                                            <label class="radio-inline"><input type="radio" name="${p.pivot.id}" ${valor == 0?'checked':null} value="0">No</label> `
                                }
                                if(p.tipo == 'archivo'){
                                    input = `<input type="file" id="${p.pivot.id}" name="${p.pivot.id}">`;
                                }
                                tabla +=    `<td>
                                                <table class="table table-bordered">
                                                    
                                                            <tr><td>${p.nombre}</td></tr>
                                                            <tr><td>${input}</td></tr>
                                                    
                                                </table>
                                            </td>`;
                            });
                            tabla += `</table>`;
                            secciones += tabla;
                        });
                        
                        //let inputs = `<table></table>`;
                        let boton = `<div class="row">
                        <div class="col-md-12">
                        <button class="btn btn-success" onclick="guardarChecklist(${check.id},${index})">Guardar</button>
                        </div>
                        </div>`;
                        tab_contenido += `
                        
                              <div role="tabpanel" class="tab-pane ${check.id == 1?'active':''}" id="${check.id}">${secciones}${boton}</div>
                              
                        `;

                        
                    });
                    tabs += `</ul>`;
                    tab_contenido += `</div>`;

                    
                    //$('#tabs_checklist').html(tabs);
                    $('#tabs_contenido').html(tab_contenido);
                    $('#test').html(tabs);
                }

                armarChecklist();

    function guardarChecklist(id,index){
        let checklist = checklists[index];
        let body = [];
        var form_data = new FormData();
        form_data.append('checklists_id',checklist.id);
        checklist.secciones.forEach(seccion => {
            seccion.parametros.forEach(par => {
                
                if(par.tipo == 'texto' || par.tipo == 'numero'){
                    let valor = $(`#${par.pivot.id}`).val();
                    form_data.append(`${par.pivot.id}`,valor)
                    /* body.push({
                        seccion_parametro_id:par.pivot.id,
                        parametro_id:par.id,
                        valor:valor
                    });  */
                }

                if(par.tipo == 'radio'){
                    let valor = $(`input[type='radio'][name='${par.pivot.id}']:checked`).val();
                    form_data.append(`${par.pivot.id}`,valor)
                }

                if(par.tipo == 'archivo'){
                    var file_data = $(`#${par.pivot.id}`).prop('files')[0];
                    form_data.append(`${par.pivot.id}`, file_data);
                }
                
            });
        });
        enviarPeticion(form_data);
        console.log('form-data',form_data);
        console.log('guardar checklist',id);
        console.log('check',checklists[index]); 
    }

    function enviarPeticion(form_data){
        
        $.ajax({
                url         : `{{url("/ticket/checklist")}}/${ticket.id}`,
                dataType    : 'json',           // what to expect back from the PHP script, if anything
                cache       : false,
                contentType : false,
                processData : false,
                data        : form_data,                         
                type        : 'post',
                success     : function(output){
                    alert(output);              // display response from the PHP script, if any
                }
         });
    }
                //console.log('checklists',checklists);
                $(document).ready(function() {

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
                    $("#tipo_id option[value='1']").prop('selected', true);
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
                                    $("#select_servicios").append("<option value='"+data.servicios[i].Id+"'>"+data.servicios[i].Codigo+"</option>")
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

                            $('#tipo').addClass('hidden');
                            $('#tecnico').addClass('hidden');
                            $('#estacion').addClass('hidden');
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

                            $('#tipo').addClass('hidden');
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
                                    $("#select_servicios").append("<option value='"+data.servicios[i].Id+"'>"+data.servicios[i].Codigo+"</option>")
                                }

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


                });


            </script>
@endsection