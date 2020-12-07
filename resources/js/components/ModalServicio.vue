<template>
    <div>
        <!-- Modal -->
        <div class="modal fade" role="dialog"  id="modalServicio" tabindex="-1" aria-labelledby="myLargeModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="width: 100%;">
              <div class="modal-header">
                <div class="col-md-10">
                    <h4 class="modal-title" id="titulo">Información del Servicio</h4>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-blue" data-dismiss="modal">Cerrar</button>
                </div>
              </div>
              <div class="modal-body">
                  
                <div class="row">
                    <div class="panel">
                        <div class="callout callout-primary col-md-5">
                            <h4 class="text-center">Información Comercial</h4>
                                <table class="view-show table" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="text-right odd"> RUT : &nbsp;</td>
                                            <td class="Rut"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right odd"> Nombre : &nbsp;</td>
                                            <td class="rvNombreCliente"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right odd"> Direccion : &nbsp;</td>
                                            <td class="Direccion"></td>
                                        </tr>

                                        <tr>
                                            <td class="text-right odd"> Contacto Cliente: &nbsp;</td>
                                            <td class="Contacto"></td>
                                        </tr>

                                        <tr>
                                            <td class="text-right odd"> Fono Contacto : &nbsp;</td>
                                            <td class="Fono"></td>
                                        </tr>
                                        <hr>
                                        <tr>
                                            <td class="text-right odd"> Tipo de Servicio : &nbsp;</td>
                                            <td class="IdServicio" width="58%"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Plan : &nbsp;</td>
                                            <td class="plancitoh" ></td>
                                        </tr>

                                        <tr>
                                            <td class="text-right odd"> Valor: &nbsp;</td>
                                            <td class="Valor"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right odd"> Estado Servicio : &nbsp;</td>
                                            <td class="EstatusServicio" width="58%"></td>
                                        </tr>
                                        <hr>
                                        <tr>
                                            <td class="text-right odd"> Tipo de Cobro : &nbsp;</td>
                                            <td class="TipoFactura" width="58%"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right odd"> Último DTE : &nbsp;</td>
                                            <td class="ultimodte" width="58%"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right odd"> Fecha Último DTE : &nbsp;</td>
                                            <td class="fechaultimodte" width="58%"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right odd"> DTE Pagado : &nbsp;</td>
                                            <td class="dtepagado" width="58%"></td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                        <div class="callout callout-success col-md-6">
                            <h4 class="text-center">Información Técnica</h4>
                                <table class="view-show table">
                                    <tbody>
                                    <tr class="tipos serv-1 serv-2">
                                        <td width="42%" class="text-right odd"> Tecnico Asignado : &nbsp;</td>
                                        <td class="TecnicoAsignado" width="58%"></td>
                                    </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td width="42%" class="text-right odd"> Alias de Conexión : &nbsp;</td>
                                            <td class="Conexion" width="58%"></td>
                                        </tr>
                                        <tr class="tipos serv-6">
                                            <td width="42%" class="text-right odd"> Linea Telefónica : &nbsp;</td>
                                            <td class="tipo_moneda" width="58%"></td>
                                        </tr>
                                        <tr class="tipos serv-7">
                                            <td width="42%" class="text-right odd"> Nombre Servicio : &nbsp;</td>
                                            <td class="NombreServicioExtra" width="58%"></td>
                                        </tr>
                                        <tr class="tipos serv-4">
                                            <td width="42%" class="text-right odd"> Dirección IP Fija : &nbsp;</td>
                                            <td class="tipo_moneda" width="58%"></td>
                                        </tr>
                                        <tr class="tipos serv-3">
                                            <td width="42%" class="text-right odd"> Puerto TCP/UDP : &nbsp;</td>
                                            <td class="tipo_moneda" width="58%"></td>
                                        </tr>

                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Equipamiento : &nbsp;</td>
                                            <td class="Equipamiento"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Dirección (de la antena) : &nbsp;</td>
                                            <td class="Direccion"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Referencia : &nbsp;</td>
                                            <td class="Referencia"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Coordenadas : &nbsp;</td>
                                            <td class="Latitud"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd">Estacion Teórica : &nbsp;</td>
                                            <td class="PosibleEstacion"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Usuario PPPoE Teórico : &nbsp;</td>
                                            <td class="UsuarioPppoeTeorico"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right odd "> Fecha Comprometida : &nbsp;</td>
                                            <td class="FechaComprometidaInstalacion"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right odd"> Fecha Instalacion : &nbsp;</td>
                                            <td class="FechaInstalacion"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Estacion Final : &nbsp;</td>
                                            <td class="EstacionFinal"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Usuario PPPoE Final : &nbsp;</td>
                                            <td class="UsuarioPppoe"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Señal Final : &nbsp;</td>
                                            <td class="SenalFinal"></td>
                                        </tr>
                                        <tr class="tipos serv-1 serv-2">
                                            <td class="text-right odd"> Link Gráficos : &nbsp;</td>
                                            <td class="UrlGraficos"></td>
                                        </tr>
                                        <tr>
                                            <td width="42%" class="text-right odd"> Descripción : &nbsp;</td>
                                            <td class="Descripcion" width="58%"></td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                        </div>
                    </div>
                </div>
              </div>
              <div class="modal-footer">

              </div>
            </div>
          </div>
        </div>
    </div>
</template>
<script>
export default {
    data:()=>({
        item:{comentarios:{}},
        nuevo_comentario:'',
        index:null,
        modo_edicion:null,
        progreso:false,
        usuarios:[],
        comentarios:[],
        destinatarios:[],
        image_src: '/img/av1.png',
    }),
    beforeDestroy() {
        Event.$off('mostrar_servicios');
    },
    mounted(){
        this.$parent.$on('mostrar_servicios',async(item,index,modo_edicion,usuarios)=>{
            this.comentarios = [];
            this.item = item;
            this.index = index;
            this.modo_edicion = modo_edicion;
            this.usuarios = usuarios;
            await this.cargarServicios();
            $('#modalServicio').modal('show');
            $('#panel_servicios').animate({scrollTop: 100000 + $('#panel_servicios').height()});
            // $('#panel_servicios').animate({scrollBottom: 100000 + $('#panel_servicios').height()});

        });

        
    },
    methods: {

        async cargarServicios(){
            this.progreso = true;
            let url = `/servicios/${this.item.servicios.Id}`;
            let tipoServ = `${this.item.servicios.IdServicio}`;
            this.axios.get(url).then((res)=>{
                console.log(res.data)
                console.log('pagos: '+res.data.Ultima2);
                Object.keys(res.data).forEach( key => $('.'+key).html(res.data[key]) )

                if((res.data.Ultima2 === null)) //si tiene pagada su factura
                {
                    var pago="<span class='text-danger'>No</span>"

                    $('.dtepagado').html(pago);
                } else {
                    var pago="<span class='text-info'>Pagado el "+res.data.Ultima2["FechaPago"]+"</span>";

                    $('.dtepagado').html(pago);
                }
                if (res.data.Ultima === null){  // si tiene factura
                     $('.ultimodte').html('No Tiene');
                     $('.fechaultimodte').html("No Tiene");
                } else {
                    $('.ultimodte').html('<a style="color:black" href="'+res.data.Ultima["UrlPdfBsale"]+'" target="_blank"><i  class="fa fa-file-pdf-o" style="color:black"></i>  '+res.data.Ultima["NumeroDocumento"]+'</a>');
                    $('.fechaultimodte').html(res.data.Ultima["FechaFacturacion"]);
                }
                $('.rvNombreCliente').html(res.data.cliente_nombre);
                $('.tipos').hide();
                $('.serv-'+tipoServ).show();

                this.progreso = false;
                $('#panel_servicios').animate({scrollTop: 100000 + $('#panel_servicios').height()});
            }).catch((error)=>{
                console.log('error',error);
                this.progreso = false;
            });
        },
    },
}
</script>
<style src="vue-multiselect/dist/vue-multiselect.min.css"></style>
<style>
/* .md-overlay{
    z-index: 7;
}
.md-dialog{
    width:800px;
} */
.nuevo_comentario{
    width: 100%;
    border: 1px solid #F5F5F5;
    padding: 0.5em;
}
.panel_servicios{
    width: 100%; 
    height: 380px;
    overflow: auto;
    /* overflow-y: scroll; */
    padding-left:1em;
    padding-right:1em;
    border: 1px solid #F5F5F5;
}

.center{
    text-align: center;
}
.modal-dialog{
    width:90%;
}

.input-container {
  display: -ms-flexbox; /* IE10 */
  display: flex;
  width: 100%;
  /* margin-bottom: 15px; */
}

.icon {
  padding: 10px;
  background: #4CAF50;
  color: white;
  min-width: 50px;
  text-align: center;
}

.input-field {
  width: 100%;
  padding: 10px;
  outline: none;
}

.padding-4{
    padding: 4px 4px;
}
/* .btn{
        padding: 4px 4px;
} */

.btn:hover{
  background: #3e8141;
  color: white;
}

.btn-blue{
    background: #0277BD;
    color: white;
}
.btn-blue:hover{
    background: #01579B;
    color: white;
}

.highlight{
    font-weight: 900;
    color: tomato;
}

.chip-verde{
background-color: #41b883 !important;
color: #fff !important;
}
</style>