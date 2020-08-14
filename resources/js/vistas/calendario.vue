<template>
    <div>
        <vue-cal
        class="calendario"
        :on-event-click="clickEvento"
        @cell-dblclick="crearTicket($event)"
        :events="eventos"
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
            <div class="modal-header">
                <h4 class="modal-title" id="titulo">Detalle Ticket</h4>
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button> -->
            </div>
            <div class="modal-body">
                <div class="row m-1">
                    <div class="col-lg-1">
                        <i class="glyphicon glyphicon-user"></i> 
                    </div>
                    <div class="col-lg-5">
                        <p>{{evento_seleccionado.cliente}}</p>
                    </div>
                    <div class="col-lg-1">
                        <i class="glyphicon glyphicon-time"></i>
                    </div>
                    <div class="col-lg-5">
                        <p>{{evento_seleccionado.start | formatearHora}} - {{evento_seleccionado.end | formatearHora}}</p>
                    </div>
                </div>

                <div class="row m-1">
                    <textarea name="" placeholder="Comentario..." id="" cols="30" rows="3" class="form-control"></textarea>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-blue" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" @click="guardar()">Crear</button>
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
        eventos:[{
            start:'2020-08-13 15:00',
            end: '2020-08-13 17:00'
        }],
        evento_seleccionado:{}
    }),
    mounted() {
        //$('#modal_comentario').modal('show');
        this.cargarTickets();
    },
    methods:{
        clickEvento (event, e) {
            this.evento_seleccionado = event
            //$('#modal_comentario').modal('show');
            console.log('evento clickeado',this.evento_seleccionado);
            //this.showDialog = true

            // Prevent navigating to narrower view (default vue-cal behavior).
            //e.stopPropagation()
        },
        crearTicket(event){
            console.log('doble click',event)
        },
        comentar(event){
            console.log('comentando',event);
        },
        async cargarTickets(){
            await this.axios.get(`/eventos/calendario`).then((res)=>{
                this.tickets = res.data.data;
                this.formatearEventos();
                console.log('tickets',res.data);
            }).catch((e)=>{
                console.log('error',e);
            });
        },

        async formatearEventos(){
            this.eventos = [];
            await this.tickets.forEach(ticket => {
                this.eventos.push({
                    cliente:ticket.clientes?ticket.clientes.nombre:null,
                    start:this.moment(`${ticket.fecha_visita} ${ticket.hora_visita}`).format('YYYY-MM-DD HH:mm'),
                    end:this.moment(`${ticket.fecha_visita} ${ticket.hora_visita}`).add(1,'hours').format('YYYY-MM-DD HH:mm'),
                    class:'ticket',
                    content: `<i class="glyphicon glyphicon-eye-open" style="cursor:pointer;color:#fff;" onclick="comentar(${ticket.id})"></i>`,
                })
            });
            console.log('eventos',this.eventos);
        }
    },
    components: { 
        'vue-cal': VueCal 
    },
    
}
</script>
<style>
body, html {
    font-family: Roboto,Helvetica,Arial,sans-serif;
}
    .vuecal__now-line {display: none}

    .vuecal__event.visita {background-color: #FFAB91;border: 1px solid rgb(235, 82, 82);color: #fff;}
    .vuecal__event.ticket{
        background-color: #81C784;
        border: 1px solid #66BB6A;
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

textarea.form-control {
    height: auto;
    border-radius: 10px;
    resize: none;
}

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