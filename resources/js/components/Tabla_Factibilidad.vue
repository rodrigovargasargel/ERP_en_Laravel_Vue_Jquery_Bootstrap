<template>
    <div>
        
          <input placeholder="Buscar..." v-model="search" @input="searchOnTable"/>
        
            <div class="container-tabla">
                <table class="">
                <thead>
                    <tr>
                        <th class="text-center" v-for="cabecera in cabeceras" :key="cabecera.titulo">{{cabecera.titulo}}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in searched" :key="item.id">
                        <td v-for="cabecera in cabeceras" :key="cabecera.titulo" class="text-center">
                            
                           
                                <!-- <md-field v-if="cabecera.input == 'texto'">
                                <md-input v-model="item[cabecera.path]"></md-input>
                                </md-field>

                            <md-autocomplete v-if="cabecera.input == 'select'"
                                v-model="item[cabecera.path]"
                                :md-options="employees"
                                md-dense>
                            </md-autocomplete> -->
                            <input type="text" class="form-control" v-if="cabecera.input=='texto'" v-model="item[cabecera.key]">
                    <!-- {{item[cab.path]}} -->
                    <select v-if="cabecera.input=='select'" class="form-control" v-model="item[cabecera.key]">
                        <option value="">{{`Sin ${cabecera.titulo}`}}</option>
                        <option v-for="opc in cabecera.opciones" :key="opc.id" :value="opc.id">{{opc[cabecera.path_opcion]}}</option>
                    </select>

                    <!-- <button v-if="cab.tipo == 'guardar'" class="btn btn-success" @click="guardar(item)">guardar</button> -->
                    <md-button v-if="cabecera.tipo == 'guardar'" @click="guardar(item)" class="md-icon-button md-primary">
                        <md-icon>save</md-icon>
                    </md-button>
                        </td>
                    </tr>
                </tbody>
                </table>
            </div>
        
        




        
        <!-- <md-table v-model="searched" md-sort="name" md-sort-order="asc" md-card md-fixed-header>

            <md-table-toolbar>
                <div class="md-toolbar-section-start">
                <h1 class="md-title">Factibilidades</h1>
                </div>

                <md-field md-clearable class="md-toolbar-section-end">
                <md-input placeholder="" v-model="search" @input="searchOnTable" />
                </md-field>
            </md-table-toolbar>

            <md-table-empty-state
                md-label="Sin Resultados"
                :md-description="`Se esta cargando la información`">
            </md-table-empty-state>

            
            
            <md-table-row slot="md-table-row" slot-scope="{ item }">
                <md-table-cell v-for="cab in cabeceras" :key="cab.titulo" :md-label="cab.titulo" :md-sort-by="cab.key">
                    
                    <input type="text" v-if="cab.input=='texto'" v-model="item[cab.key]">
                   
                    <select v-if="cab.input=='select'" v-model="item[cab.key]">
                        <option v-for="opc in estados" :key="opc.id" :value="opc.id">{{opc.estado}}</option>
                    </select>

<<<<<<< HEAD
                   
                    <md-button v-if="cab.tipo == 'guardar'" @click="guardar(item)" class="md-icon-button md-primary">
                        <md-icon>save</md-icon>
                    </md-button>
=======
                    <button v-if="cab.tipo == 'guardar'" class="btn btn-primary" @click="guardar(item)">guardare</button>
>>>>>>> master
                </md-table-cell>
            </md-table-row>

        </md-table> -->
    </div>
</template>
<script>
import MenuIcon from 'vue-material-design-icons/Menu.vue';
const toLower = text => {
    return text.toString().toLowerCase()
  }

  const buscar = (items, term) => {
    if (term) {
      return items.filter(
          item => toLower(item.nombre).includes(toLower(term)) || toLower(item.rut_completo).includes(toLower(term)) || toLower(item.estado?item.estado.estado:"").includes(toLower(term))
        )
    }

    return items
  }
export default {
    
    data:()=>({
        cabeceras:[
            {titulo:'Nombre',tipo:'columna',path:'nombre',input:'texto',key:'nombre'},
            {titulo:'Rut',tipo:'columna',path:'rut_completo',input:'texto',key:'rut_completo'},
            {titulo:'Email',tipo:'columna',path:'email',input:'texto',key:'email'},
            {titulo:'Teléfono',tipo:'columna',path:'telefono',input:'texto',key:'telefono'},
            {titulo:'Mensaje',tipo:'columna',path:'mensaje',input:'texto',key:'mensaje'},
            {titulo:'Ubicación',tipo:'columna',path:'ubicacion',input:'texto',key:'ubicacion'},
            {titulo:'Latitud',tipo:'columna',path:'latitud',input:'texto',key:'latitud'},
            {titulo:'Longitud',tipo:'columna',path:'longitud',input:'texto',key:'longitud'},
            {titulo:'Distancia',tipo:'columna',path:'distancia',input:'texto',key:'distancia'},
            {titulo:'Torre',tipo:'columna',path:'mantenedor_site_id',input:'select',key:'mantenedor_site_id',opciones:[],path_opcion:'nombre'},
            {titulo:'Estado',tipo:'columna',path:'estados_id',input:'select',key:'estados_id',opciones:[],path_opcion:'estado'},
            {titulo:'Plan',tipo:'columna',path:'planes_id',input:'select',key:'planes_id',opciones:[],path_opcion:'nombre'},
            {titulo:'Guardar',tipo:'guardar'}
        ],
        factibilidades:[],
        estados:[],
        planes:[],
        search:'',
        searched:[],
        select:[
            {id:'1',valor:'uno'},
            {id:'2',valor:'dos'},
            {id:'8',valor:'ochio'}
        ]
    }),
    mounted(){
        this.cargarEstados();
        this.cargarTorres();
        this.cargarPlanes();
        this.cargarFactibilidades();
    },
    methods:{
        searchOnTable () {
            this.searched = buscar(this.factibilidades, this.search)
            console.log('searched',this.searched);
        },
        async cargarEstados(){
            await this.axios.get('/estados').then((res)=>{
                this.estados = res.data.data;
                this.cabeceras[10].opciones = this.estados;
                console.log('estados',this.estados);
            }).catch((error)=>{
                console.log('error',error);
            });
        },
        async cargarTorres(){
            await this.axios.get('/torres').then((res)=>{
                this.torres = res.data.data;
                this.cabeceras[9].opciones = this.torres;
                console.log('torres',this.torres);
            }).catch((error)=>{
                console.log('error',error);
            });
        },
        async cargarPlanes(){
            await this.axios.get('/planes').then((res)=>{
                this.planes = res.data.data;
                this.cabeceras[11].opciones = this.planes;
                console.log('planes',this.planes);
            }).catch((error)=>{
                console.log('error',error);
            });
        },
        async cargarFactibilidades(){
            await this.axios.get('/contacto_factibilidad').then((res)=>{
                this.factibilidades = res.data.data;
                //formula a usar para los select
                // this.factibilidades[0]['email'] = 1;
                this.searched = this.factibilidades;
                console.log('factibilidades',this.factibilidades);
            }).catch((error)=>{
                console.log('error',error);
            })
        },

        async guardar(item){
            console.log('guardando item',item);
            let body = {};
            // let keys = Object.keys(item);
            // keys.forEach(k => {
            //     body[k]=item[k];
            // });
            await this.axios.put(`/contacto_factibilidad/${item.id}`,item).then((res)=>{
                console.log('item actualizado');
            }).catch((error)=>{
                console.log('error',error);
            });
            // console.log('keys',keys);
            // console.log('body',body);
            console.log('body_2',item);
        },

        valor_key(item,path){

            let value = item;
            let stack = path.split('.');
            let history = [];
            let peek;

            while (value[stack[0]]) {
                if (peek) {
                    history.push(peek);
                }
                peek = stack.shift();
                value = value[peek];
            }

            if (stack.length > 0) {
                history.push(peek);
                value = "";
            }

            return value;
            return valor;
        }
    },
    components:{
        MenuIcon
    }
}
</script>
<style>
.md-table-cell-container{
    padding: 6px 6px;
}
.md-theme-default a:not(.md-button) {
    color: #fff;
    color: var(--md-theme-default-primary-on-background, #fff);
}
th {
  background: white;
  position: sticky;
  padding: 0.5em 0.4em;
  top: 0;
  z-index:6;
  min-width: 150px;
  height:40px;
  /* border: 1px solid #000; */
  box-shadow: 0 2px 2px 0px rgba(56, 55, 55, 0.4);
}

td{
    padding: 0.4em;
}

tr:nth-child(even) {
  /* background-color: #f2f2f2; */
  border-top:1px solid #F5F5F5;
  border-bottom: 1px solid #F5F5F5;
}

.container-tabla{
    overflow-x:auto;
    max-height:500px;
    margin-top:1em;
    border:1px solid #B0BEC5;
}
  /* table {
  border-collapse: collapse;
  width: 100%;
}

table, th, td {
  border: 1px solid black;
}
td{
    height: 40px;
    max-height: 40px;
    padding-left: 5px;
    padding-right: 5px;
    padding-bottom: 5px;
}
.md-field{
    margin: 0px;
}
th{
    padding: 0px 0px;
    min-width: 100px;
    max-width: 100px;
    height: 40px;
} */

/**estilos de tabla */


a:hover, a:focus {
    text-decoration: none;
}
.nav-header a {
    color: #DFE4ED;
}
a {
    cursor: pointer;
    text-decoration:none;
    background-color: transparent;
}

</style>