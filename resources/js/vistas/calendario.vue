<template>
    <div>
        <vue-cal 
        style="height: 100%" 
        :on-event-click="clickEvento"
        @cell-dblclick="crearTicket($event)"
        :events="events"
        locale="es"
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
                console.log('tickets',res.data);
            }).catch((e)=>{
                console.log('error',e);
            });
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
</style>