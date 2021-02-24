<template>
    <div>
        <div class="row">
            <div class="col-md-12">
            <button class="btn btn-success" @click="crear()">Nuevo</button>
            </div>
        </div>
        <vue-cal
        class="calendario"
        :on-event-click="clickEvento"
        @cell-dblclick="crearTicket($event)"
        :events="eventitos"
        locale="es"
        :time-from="8 * 60" 
        :time-to="19.5 * 60"
        :time-step="30"
        :disable-views="['years', 'year']" 
        />
        

        <!-- Modal -->
        <div class="modal fade sombra" id="modal_comentario" tabindex="-1" role="dialog" aria-labelledby="titulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ancho" role="document">
            <div class="modal-content">
                <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active"><a href="#ticket" aria-controls="ticket" role="tab" data-toggle="tab">Ticket</a></li>
                        <li role="presentation" id="tab_comentarios"><a href="#comentarios" aria-controls="comentarios" role="tab" data-toggle="tab">Comentarios</a></li>
                    </ul>
                    <md-progress-bar md-mode="indeterminate" v-if="loader"></md-progress-bar>
            <!-- <div class="modal-header">
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div> -->
            <div class="modal-body">



                <div>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active" id="ticket">

                            <div v-if="alert_actualizar" :class="`alert alert-${estilo_alert}`" role="alert">
                                <button type="button" class="close" aria-label="Close" @click="alert_actualizar = !alert_actualizar"><span aria-hidden="true">&times;</span></button>
                                <p>{{mensaje}}</p>
                                <ul v-if="errores.length > 0">
                                    <li v-for="error in errores" :key="error.key">{{error}}</li>
                                </ul>
                            </div>


                            <!-- <div class="row m-1" style="margin-top:10px;">
                                <div class="col-lg-1">
                                    <div class="form-group">
                                        <label for=""><i class="glyphicon glyphicon-user"></i> Cliente</label>
                                    </div>
                                    
                                </div>
                                <div class="col-lg-5">
                                    <p>{{evento_seleccionado.cliente}}</p>
                                </div>
                                <div class="col-lg-1">
                                    <div class="form-group">
                                        <label for=""><i class="glyphicon glyphicon-hdd"></i> OT</label>
                                    </div>
                                    
                                </div>
                                <div class="col-lg-5">
                                    <p v-for=" ot in evento_seleccionado.ots" :key="ot.id">{{ot.ticket_id}}</p>
                                </div>
                            </div> -->

                            <div class="row m-1">
                                <div class="col-md-6">
                                    <label for=""><i class="glyphicon glyphicon-user"></i> Cliente</label>
                                    <p>{{evento_seleccionado.cliente}}</p>
                                </div>
                                <div class="col-md-6">
                                    <label for=""><i class="glyphicon glyphicon-file"></i> OT</label>
                                    <p v-for=" ot in evento_seleccionado.ots" :key="ot.id"><a :href="`/ots/${ot.id}`" target="_blank" style="color:green;">{{ot.ticket_id}}</a></p>
                                </div>
                            </div>


                            <div class="row m-1">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Estado</label>
                                        <select class="form-control" v-model="evento_seleccionado.estado_id" disabled>
                                            <option :value="e.id" v-for="e in ticket_estados" :key="e.id">{{e.nombre}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Técnico Asignado</label>
                                        <select class="form-control" v-model="evento_seleccionado.tecnico_id">
                                            <option :value="t.id" v-for="t in tecnicos" :key="t.id">{{t.nombre}}</option>
                                        </select>
                                    </div>
                                </div>
                                
                                
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                            <label for="">Fecha Visita</label>
                                            <input type="date" class="form-control" v-model="evento_seleccionado.fecha_visita">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- <div class="form-group">
                                            <label for="">Hora Visita</label>
                                            <input type="time" class="form-control" v-model="evento_seleccionado.hora_visita">
                                    </div> -->
                                    <div class="form-group">
                                        <label for="">Bloque Horario</label>
                                        <select class="form-control" v-model="evento_seleccionado.ticket_horarios_id">
                                            <option :value="th.id" v-for="th in ticket_horarios" :key="th.id">{{`${moment(`2020-01-01 ${th.hora_desde}`).format('HH:mm')} - ${moment(`2020-01-01 ${th.hora_hasta}`).format('HH:mm')}`}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                            <label for="">Comentario Modificación</label>
                                            <textarea class="form-control" v-model="evento_seleccionado.comentario" name="" id="" cols="30" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <button class="btn btn-redondeado" @click="guardar()"><i class="glyphicon glyphicon-floppy-disk"></i> Guardar</button>
                                </div>
                            </div>
                            
                        </div>

                        <div role="tabpanel" class="tab-pane" id="comentarios">

                            <!-- panel de comentarios -->        
                            <div class="panel_comentarios" id="panel_comentarios">

                                    <!-- comentario del ticket principal (descripcion) -->
                                    <md-card>
                                        <md-card-header>
                                            <md-avatar>
                                            <img :src="image_src" alt="Avatar">
                                            </md-avatar>

                                            <div class="md-title">{{evento_seleccionado.usuario}}</div>
                                            <div class="md-subhead">{{moment(evento_seleccionado.created_at).format('DD/MM/YYYY HH:mm')}}</div>
                                        </md-card-header>

                                        <md-card-content>
                                            {{evento_seleccionado.descripcion}}
                                        </md-card-content>
                                        
                                    </md-card>
                                    <!-- comentario del ticket principal (descripcion) -->

                                
                                    <md-card v-for="item in comentarios_modal" :key="item.id">
                                        <md-card-header>
                                            <md-avatar>
                                            <img :src="image_src" alt="Avatar">
                                            </md-avatar>

                                            <div class="md-title">{{item.usuario.nombre}}</div>
                                            <div class="md-subhead">{{moment(item.created_at).format('DD/MM/YYYY HH:mm')}}</div>
                                        </md-card-header>

                                        <!-- <md-card-media>
                                            <img src="" alt="People">
                                        </md-card-media> -->

                                        <md-card-content>
                                            {{item.comentario}}
                                        </md-card-content>
                                        
                                        <md-card-content v-if="item.correo">
                                            
                                            <md-chip v-for="dest in item.correo.destinatarios" :key="dest.id" class="md-accent chip-verde">
                                                {{`@${dest.usuario}`}}
                                            </md-chip>
                                        </md-card-content>

                                        <!-- <md-card-actions>
                                            
                                            <md-button>Action</md-button>
                                            <md-button>Action</md-button>
                                        </md-card-actions> -->
                                        
                                    </md-card>
                                    
                            </div>
                            <div class="row m-1">
                                <textarea name="" placeholder="Comentario..." id="" cols="30" rows="2" class="form-control" v-model="comentario"></textarea>
                            </div>
                            <div class="row m-1">
                                <div class="panel panel-default">
                                    <div class="panel-body">
                                        <button type="button" class="btn float-right btn-redondeado" @click="comentar(evento_seleccionado)">Comentar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>




                

                
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-blue" data-dismiss="modal">Cerrar</button>
                <!-- <button type="button" class="btn btn-primary" @click="guardar()">Guardar</button> -->
            </div>
            </div>
        </div>
        </div>




        <!-- Modal Crear Editar Ticket -->
        <!-- Modal -->
        <div class="modal fade sombra" id="modal_crear_editar" tabindex="-1" role="dialog" aria-labelledby="titulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ancho" role="document">
            <div class="modal-content">
                <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active"><a href="#ticket_crear_editar" aria-controls="ticket" role="tab" data-toggle="tab">Ticket</a></li>
<!--                         <li role="presentation" id="tab_comentarios"><a href="#comentarios_crear_editar" aria-controls="comentarios" role="tab" data-toggle="tab">Comentarios</a></li>
 -->                    </ul>
                    <md-progress-bar md-mode="indeterminate" v-if="loader"></md-progress-bar>
            <!-- <div class="modal-header">
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div> -->
            <div class="modal-body">



                <div>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active" id="ticket_crear_editar">

                            

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                            <label for="">Fecha Visita</label>
                                            <input type="date" class="form-control" v-model="evento_seleccionado.fecha_visita">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- <div class="form-group">
                                            <label for="">Hora Visita</label>
                                            <input type="time" class="form-control" v-model="evento_seleccionado.hora_visita">
                                    </div> -->
                                    <div class="form-group">
                                        <label for="">Bloque Horario</label>
                                        <select class="form-control" v-model="evento_seleccionado.ticket_horarios_id">
                                            <option :value="th.id" v-for="th in ticket_horarios" :key="th.id">{{`${moment(`2020-01-01 ${th.hora_desde}`).format('HH:mm')} - ${moment(`2020-01-01 ${th.hora_hasta}`).format('HH:mm')}`}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            


                            <div class="row m-1">
                                <!-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Estado</label>
                                        <select class="form-control" v-model="evento_seleccionado.estado_id" disabled>
                                            <option :value="e.id" v-for="e in ticket_estados" :key="e.id">{{e.nombre}}</option>
                                        </select>
                                    </div>
                                </div> -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Técnico Asignado</label>
                                        <select class="form-control" v-model="evento_seleccionado.tecnico_id">
                                            <option :value="t.id" v-for="t in tecnicos" :key="t.id">{{t.nombre}}</option>
                                        </select>
                                    </div>
                                </div>
                                
                                
                            </div>

                            

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                            <label for="">Comentario</label>
                                            <textarea class="form-control" v-model="evento_seleccionado.comentario" name="" id="" cols="30" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <button class="btn btn-redondeado" @click="crear_editar()"><i class="glyphicon glyphicon-floppy-disk"></i> Guardar</button>
                                </div>
                            </div>
                            
                        </div>

                        <div role="tabpanel" class="tab-pane" id="comentarios_crear_editar">

                            <!-- panel de comentarios -->        
                            <div class="panel_comentarios" id="panel_comentarios_crear_editar">

                                    <!-- comentario del ticket principal (descripcion) -->
                                    <md-card>
                                        <md-card-header>
                                            <md-avatar>
                                            <img :src="image_src" alt="Avatar">
                                            </md-avatar>

                                            <div class="md-title">{{evento_seleccionado.usuario}}</div>
                                            <div class="md-subhead">{{moment(evento_seleccionado.created_at).format('DD/MM/YYYY HH:mm')}}</div>
                                        </md-card-header>

                                        <md-card-content>
                                            {{evento_seleccionado.descripcion}}
                                        </md-card-content>
                                        
                                    </md-card>
                                    <!-- comentario del ticket principal (descripcion) -->

                                
                                    <md-card v-for="item in comentarios_modal" :key="item.id">
                                        <md-card-header>
                                            <md-avatar>
                                            <img :src="image_src" alt="Avatar">
                                            </md-avatar>

                                            <div class="md-title">{{item.usuario.nombre}}</div>
                                            <div class="md-subhead">{{moment(item.created_at).format('DD/MM/YYYY HH:mm')}}</div>
                                        </md-card-header>

                                        <!-- <md-card-media>
                                            <img src="" alt="People">
                                        </md-card-media> -->

                                        <md-card-content>
                                            {{item.comentario}}
                                        </md-card-content>
                                        
                                        <md-card-content v-if="item.correo">
                                            
                                            <md-chip v-for="dest in item.correo.destinatarios" :key="dest.id" class="md-accent chip-verde">
                                                {{`@${dest.usuario}`}}
                                            </md-chip>
                                        </md-card-content>

                                        <!-- <md-card-actions>
                                            
                                            <md-button>Action</md-button>
                                            <md-button>Action</md-button>
                                        </md-card-actions> -->
                                        
                                    </md-card>
                                    
                            </div>
                            <div class="row m-1">
                                <textarea name="" placeholder="Comentario..." id="" cols="30" rows="2" class="form-control" v-model="comentario"></textarea>
                            </div>
                            <div class="row m-1">
                                <div class="panel panel-default">
                                    <div class="panel-body">
                                        <button type="button" class="btn float-right btn-redondeado" @click="comentar(evento_seleccionado)">Comentar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>




                

                
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-blue" data-dismiss="modal">Cerrar</button>
                <!-- <button type="button" class="btn btn-primary" @click="guardar()">Guardar</button> -->
            </div>
            </div>
        </div>
        </div>
    </div>
</template>
<script>
import VueCal from 'vue-cal';
import 'vue-cal/dist/vuecal.css';
import 'vue-cal/dist/i18n/es.js'
export default {
    data:()=>({
        events:[
            {
                start: '2020-08-09 14:00',
                end: '2020-08-09 17:00',
                title: 'Prueba',
                content: `<i class="glyphicon glyphicon-eye-open" style="cursor:pointer;" onclick="comentar(25)"> </i>`,
                class: 'visita',
                deletable: false,
                resizable: false,
                draggable: false,
                id:1,
                cliente:'Pedro Pérez'
            },
        ],
        tickets:[],
        ticket_estados:[],
        ticket_horarios:[],
        tecnicos:[],
        eventos:[],
        evento_seleccionado:{},
        comentarios_modal:[],
        errores:[],
        mensaje:'',
        alert_actualizar:false,
        estilo_alert:'success',
        image_src: '/img/av1.png',
        comentario:'',
        loader:false
    }),
    created(){

    },
    mounted() {
        //$('#modal_comentario').modal('show');
        this.cargarTicketEstados();
        this.cargarTecnicos();
        this.cargarTickets();
        this.cargarTicketHorarios();
        $('#tab_comentarios').on('click',function(){
            //console.log('yes');
            $('#panel_comentarios').animate({scrollTop: 100000 + $('#panel_comentarios').height()});
        })
        
    },
    methods:{
        clickEvento (event, e) {
            this.evento_seleccionado = event;
            this.comentarios_modal = event.comentarios;
            if(event.ticket_calendario == 1){
                $('#modal_crear_editar').modal('show');
            }else{
                $('#modal_comentario').modal('show');
            }
            //$('#panel_comentarios').animate({scrollTop: 100000 + $('#panel_comentarios').height()});
            
            console.log('evento clickeado',this.evento_seleccionado);
            //this.showDialog = true

            // Prevent navigating to narrower view (default vue-cal behavior).
            //e.stopPropagation()
        },
        /* crearTicket(event){
            console.log('doble click',event);
            $('#modal_crear_editar').modal('show');
        }, */

        crear(){
            this.evento_seleccionado = {id:null};
            $('#modal_crear_editar').modal('show');
        }, 
        async comentar(event){
            //console.log('comentando',event);
            this.loader = true;
            if(this.comentario != ''){
                let body = {
                    comentario:this.comentario
                }
                await this.axios.post(`/ticket/${event.id}/comentar`,body).then((res)=>{
                    this.comentarios_modal = res.data.data;
                    $('#panel_comentarios').animate({scrollTop: 100000 + $('#panel_comentarios').height()});
                    this.comentario = '';
                    this.loader = false;
                    //console.log('comentarios',res.data);
                }).catch((e)=>{
                    console.log('error',e);
                    this.loader = false;
                });
            }
            
            
        },
        async cargarTickets(){
            await this.axios.get(`/eventos/calendario`).then((res)=>{
                this.tickets = res.data.data;
                this.formatearEventos();
                //console.log('tickets',res.data);
            }).catch((e)=>{
                console.log('error',e);
            });
        },
        async cargarTicketHorarios(){
            await this.axios.get(`/ticket_horarios`).then((res)=>{
                this.ticket_horarios = res.data.data;
                //console.log('horarios',res.data);
            }).catch((e)=>{
                console.log('error',e);
            });
        },

        async formatearEventos(){
            this.eventos = [];
            await this.tickets.forEach((ticket) => {
                
                if(ticket.ticket_horario){

                    let cliente = ticket.clientes?ticket.clientes.nombre:'';
                    let servicio = ticket.servicios?ticket.servicios.Codigo:'';
                    let tecnico = ticket.tecnico? ticket.tecnico.nombre:'';
                    let ots = ``;
                    ticket.ticket_ot.forEach(ot => {
                        ots +=`<p>OT: <a href="/ots/${ot.id}" target="_blank" style="color:green;"><b>${ot.ticket_id}</b></a></p>`;
                    });
                    this.eventos.push({
                        id:ticket.id,
                        cliente:ticket.clientes?ticket.clientes.nombre:'Sin Técnico Asignado',
                        servicio:servicio,
                        start:this.moment(`${ticket.fecha_visita} ${ticket.ticket_horario.hora_desde}`).format('YYYY-MM-DD HH:mm'),
                        end:this.moment(`${ticket.fecha_visita} ${ticket.ticket_horario.hora_hasta}`).format('YYYY-MM-DD HH:mm'),
                        title:`<button onclick="verDetalle(${ticket.idid})" type="button" class="btn btn-naranjo" data-dismiss="modal"><i class="glyphicon glyphicon-eye-open" style="cursor:pointer;color:#fff;" ></i></button>`,
                        class:'ticket',
                        content: `
                        <p><i class="glyphicon glyphicon-user"></i> ${cliente}</p>
                        ${ots}
                        <p style="margin:4px;">Téc: ${tecnico}</p>
                        `,
                        estado_id:ticket.estado_id,
                        tecnico_id:ticket.tecnico_id,
                        ticket_horarios_id:ticket.ticket_horarios_id,
                        fecha_visita:ticket.fecha_visita,
                        hora_visita:ticket.hora_visita,
                        comentarios:ticket.comentarios_tickets,
                        ots:ticket.ticket_ot,
                        descripcion:ticket.descripcion,
                        usuario:ticket.usuario.nombre,
                        fecha_ticket:ticket.created_at,
                        ticket_calendario:ticket.ticket_calendario,
                        comentario:ticket.descripcion
                    });
                }
                
            });
            //console.log('eventos',this.eventos);
        },

        async cargarTicketEstados(){
            await this.axios.get(`/ticket_estado`).then((res)=>{
                this.ticket_estados = res.data.data;
            }).catch((e)=>{
                console.log('error',e);
            });
        },

        async cargarTecnicos(){
            await this.axios.get(`/usuarios/nivel_usuario/${3}`).then((res)=>{
                this.tecnicos = res.data.tecnicos;
            }).catch((e)=>{
                console.log('error',e);
            });
        },
        actualizarTicketCalendario(ticket){
            let index = this.eventos.findIndex(ev => ev.id == ticket.id);

            let cliente = ticket.clientes?ticket.clientes.nombre:null;
            let servicio = ticket.servicios?ticket.servicios.Codigo:null;
            let tecnico = ticket.tecnico? ticket.tecnico.nombre:null;
            let ots = ``;
            ticket.ticket_ot.forEach(ot => {
                ots +=`<p>OT: <a href="/ots/${ot.id}" target="_blank" style="color:green;"><b>${ot.ticket_id}</b></a></p>`;
            });
            let evento = {
                id:ticket.id,
                cliente:ticket.clientes?ticket.clientes.nombre:'Sin Técnico Asignado',
                servicio:servicio,
                start:this.moment(`${ticket.fecha_visita} ${ticket.ticket_horario.hora_desde}`).format('YYYY-MM-DD HH:mm'),
                end:this.moment(`${ticket.fecha_visita} ${ticket.ticket_horario.hora_hasta}`).format('YYYY-MM-DD HH:mm'),
                title:`<button onclick="verDetalle(${ticket.id})" type="button" class="btn btn-naranjo" data-dismiss="modal"><i class="glyphicon glyphicon-eye-open" style="cursor:pointer;color:#fff;" ></i></button>`,
                class:'ticket',
                content: `
                <p><i class="glyphicon glyphicon-user"></i> ${cliente}</p>
                ${ots}
                <p style="margin:4px;">Téc: ${tecnico}</p>
                `,
                estado_id:ticket.estado_id,
                tecnico_id:ticket.tecnico_id,
                ticket_horarios_id:ticket.ticket_horarios_id,
                fecha_visita:ticket.fecha_visita,
                hora_visita:ticket.hora_visita,
                comentarios:ticket.comentarios_tickets,
                ots:ticket.ticket_ot,
                descripcion:ticket.descripcion,
                usuario:ticket.usuario.nombre,
                fecha_ticket:ticket.created_at
            };
            this.evento_seleccionado.comentario = '';
            this.comentarios_modal = ticket.comentarios_tickets;
            this.$set(this.eventos, index, evento);
            //this.eventos.$set(index, evento);
            
        },
        async guardar(){
            this.loader = true;
            this.errores = [];
            this.mensaje = '';
            let body = {
                estado_id:this.evento_seleccionado.estado_id,
                tecnico_id:this.evento_seleccionado.tecnico_id,
                fecha_visita:this.evento_seleccionado.fecha_visita,
                ticket_horarios_id:this.evento_seleccionado.ticket_horarios_id,
                comentario:this.evento_seleccionado.comentario
            };
            let url = `/ticket/${this.evento_seleccionado.id}/actualizar`;
            await this.axios.put(url,body).then((res)=>{

                if(res.data.success == true){
                    this.mensaje = res.data.message;
                    this.estilo_alert = 'success';
                    this.actualizarTicketCalendario(res.data.data);
                }else{
                    this.errores = res.data.errors;
                    this.estilo_alert = 'danger';
                }
                
                this.alert_actualizar = true;
                this.loader = false;
            }).catch((e)=>{
                console.log('error',e);
                this.loader = false;
            });
        },
        async crear_editar(){
            console.log('crear o editar ticket',this.evento_seleccionado);
            let body = {
                id:this.evento_seleccionado.id,
                tecnico_id:this.evento_seleccionado.tecnico_id,
                fecha_visita:this.evento_seleccionado.fecha_visita,
                ticket_horarios_id:this.evento_seleccionado.ticket_horarios_id,
                comentario:this.evento_seleccionado.comentario
            };
            let url = `/ticket_calendario`;
            await this.axios.post(url,body).then((res)=>{
                let idx = this.tickets.findIndex(t=>t.id==res.data.data.id);
                if(idx>0){
                    this.$set(this.tickets,idx,res.data.data);
                }
                else{
                    this.tickets.push(res.data.data);
                }
                console.log('respuesta',res);
                $('#modal_crear_editar').modal('hide');
            }).catch((e)=>{
                console.log('error',e);
                $('#modal_crear_editar').modal('hide');
            });
        }
    },
    components: { 
        'vue-cal': VueCal 
    },
    computed:{
        eventitos(){
            let array = [];
            this.tickets.forEach((ticket) => {
                
                if(ticket.ticket_horario){

                    let cliente = ticket.clientes?ticket.clientes.nombre:'';
                    let servicio = ticket.servicios?ticket.servicios.Codigo:'';
                    let tecnico = ticket.tecnico? ticket.tecnico.nombre:'';
                    let ots = ``;
                    ticket.ticket_ot.forEach(ot => {
                        ots +=`<p>OT: <a href="/ots/${ot.id}" target="_blank" style="color:green;"><b>${ot.ticket_id}</b></a></p>`;
                    });
                    array.push({
                        id:ticket.id,
                        cliente:ticket.clientes?ticket.clientes.nombre:'Sin Técnico Asignado',
                        servicio:servicio,
                        start:this.moment(`${ticket.fecha_visita} ${ticket.ticket_horario.hora_desde}`).format('YYYY-MM-DD HH:mm'),
                        end:this.moment(`${ticket.fecha_visita} ${ticket.ticket_horario.hora_hasta}`).format('YYYY-MM-DD HH:mm'),
                        title:`<button onclick="verDetalle(${ticket.idid})" type="button" class="btn btn-naranjo" data-dismiss="modal"><i class="glyphicon glyphicon-eye-open" style="cursor:pointer;color:#fff;" ></i></button>`,
                        class:'ticket',
                        content: `
                        <p><i class="glyphicon glyphicon-user"></i> ${cliente}</p>
                        ${ots}
                        <p style="margin:4px;">Téc: ${tecnico}</p>
                        `,
                        estado_id:ticket.estado_id,
                        tecnico_id:ticket.tecnico_id,
                        ticket_horarios_id:ticket.ticket_horarios_id,
                        fecha_visita:ticket.fecha_visita,
                        hora_visita:ticket.hora_visita,
                        comentarios:ticket.comentarios_tickets,
                        ots:ticket.ticket_ot,
                        descripcion:ticket.descripcion,
                        usuario:ticket.usuario.nombre,
                        fecha_ticket:ticket.created_at,
                        ticket_calendario:ticket.ticket_calendario,
                        comentario:ticket.descripcion
                    });
                }
                
            });

            return array;
        }
    }
    
}
</script>
<style>
body, html {
    font-family: Roboto,Helvetica,Arial,sans-serif;
}
    .vuecal__now-line {display: none}

    .vuecal__event.visita {background-color: #FFAB91;border: 1px solid rgb(235, 82, 82);color: #fff;}
    .vuecal__event.ticket{
        background-color: #BBDEFB;
        border: 1px solid #82bceb;
        border-radius: 5px;
        color: #000;
    }
    .vuecal__title-bar {
        background-color:#2196F3;
        color:#fff;
    }
    .vuecal__menu {
        background-color: #1E88E5;
        color:#fff;
    }

    .vuecal__cell-events-count {
        margin-top: 3px;
        height: 24px;
        width: 24px;
        line-height: 24px;
        color: #fff;
        background-color: #1a73e8;
        border-radius: 50%;
    }

    .vuecal__cell--selected {
        background-color: #ECEFF1;
    }

    .vuecal__cell--today{
        background-color: #E3F2FD;
    }
    /* .vuecal__time-cell {
        height: 50px;
    } */
    .vuecal__event-time{
        display: none;
    }

    .sombra{
        border-radius: 8px;
        box-shadow: 0 24px 38px 3px rgba(0,0,0,0.14),0 9px 46px 8px rgba(0,0,0,0.12),0 11px 15px -7px rgba(0,0,0,0.2);
    }

    .modal-backdrop {
   background-color: rgba(250, 250, 250, 0.1);
}

.ancho{
    width: 400px;
}

/**estilos modal */
.modal-content {
    background-color: #F5F5F5;
    border: 1px solid rgba(6, 6, 6, 0.15);
    width: 700px;
}

.modal-dialog{
       margin:0 auto;
       display:table;
       position: absolute;
       left: 0;
       right:0;
       top: 10%; 
       /*border: 1px solid rgba(6, 6, 6, 0.15);*/
       -webkit-transform:translateY(-50%);
       -moz-transform:translateY(-50%);
       -ms-transform:translateY(-50%);
       -o-transform:translateY(-50%);
       transform:translateY(-50%);
}

/**estilos comentario */
textarea.form-control {
    height: auto;
    border-radius: 10px;
    resize: none;
}
.panel{
    background-color: #F5F5F5;
}
.btn-redondeado{
    background-color: #4cb651;
    color: #fff;
    border-radius: 10px;
    padding: 0.5 em;
}
.btn-naranjo{
    background-color: #BF360C;
    width: 100%;
    border-bottom-left-radius: 0%;
    border-bottom-right-radius: 0%;
}
.btn-naranjo:hover{
    background-color: #FF8A65;
    width: 100%;
    border-bottom-left-radius: 0%;
    border-bottom-right-radius: 0%;

}
/**estilos comentario */

/**panel comentarios */
.panel_comentarios{
    width: 100%; 
    height: 380px;
    overflow: auto;
    /* overflow-y: scroll; */
    padding-left:1em;
    padding-right:1em;
    border: 1px solid #F5F5F5;
    margin-bottom: 1em;
    border: solid 1px #607D8B;
}

.center{
    text-align: center;
}
.modal-dialog{
    width:80%;
}
/**panel comentarios */


/**pantallas menores a 1080px */
@media screen and (max-height: 1080px) {
  .calendario {
    height: 800px;
  }
}
@media screen and (max-height: 768px) {
  .calendario {
    height: 500px;
  }
}
</style>