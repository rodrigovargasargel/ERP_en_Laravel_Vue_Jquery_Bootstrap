<template>
    <div>
        
        <!-- <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Lista de Factibilidades</h5>

                    </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="">
                <thead>
                    <tr>
                        <th class="text-center" v-for="cabecera in cabeceras" :key="cabecera.titulo">{{cabecera.titulo}}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in factibilidades" :key="item.id">
                        <td v-for="cabecera in cabeceras" :key="cabecera.titulo">
                            
                           
                                <md-field v-if="cabecera.input == 'texto'">
                                <md-input v-model="item[cabecera.path]"></md-input>
                                </md-field>

                            <md-autocomplete v-if="cabecera.input == 'select'"
                                v-model="item[cabecera.path]"
                                :md-options="employees"
                                md-dense>
                            </md-autocomplete>
                        </td>
                    </tr>
                </tbody>
                </table>
            </div>
        </div>
        </div> -->
        <md-table v-model="searched" md-sort="name" md-sort-order="asc" md-card md-fixed-header>

            <md-table-toolbar>
                <div class="md-toolbar-section-start">
                <h1 class="md-title">Factibilidades</h1>
                </div>

                <md-field md-clearable class="md-toolbar-section-end">
                <md-input placeholder="Search by name..." v-model="search" @input="searchOnTable" />
                </md-field>
            </md-table-toolbar>

            <md-table-empty-state
                md-label="Sin Resultados"
                :md-description="`No user found for this '${search}' query. Try a different search term or create a new user.`">
                <!-- <md-button class="md-primary md-raised" @click="newUser">Create New User</md-button> -->
            </md-table-empty-state>

            <md-table-row slot="md-table-row" slot-scope="{ item }">
                <md-table-cell v-for="cab in cabeceras" :key="cab.titulo" :md-label="cab.titulo" :md-sort-by="cab.key" md-numeric>
                    <!-- <md-field v-if="cab.input == 'texto'">
                        <md-input v-model="item[cab.path]"></md-input>
                    </md-field> -->
                    <input type="text" v-if="cab.input=='texto'" v-model="item[cab.key]">
                    <!-- {{item[cab.path]}} -->
                    <select v-if="cab.input=='select'" v-model="item[cab.key]">
                        <option v-for="opc in estados" :key="opc.id" :value="opc.id">{{opc.estado}}</option>
                    </select>

                    <button v-if="cab.tipo == 'guardar'" class="btn btn-primary" @click="guardar(item)">guardare</button>
                </md-table-cell>
            </md-table-row>

        </md-table>
    </div>
    <!-- <md-switch v-model="boolean" class="md-primary">Boolean</md-switch> -->
</template>
<script>
const toLower = text => {
    return text.toString().toLowerCase()
  }

  const buscar = (items, term) => {
    if (term) {
      return items.filter(
          item => toLower(item.nombre).includes(toLower(term)) || toLower(item.rut_completo).includes(toLower(term))
        )
    }

    return items
  }
export default {
    
    data:()=>({
        cabeceras:[
            {titulo:'Nombre',tipo:'columna',path:'nombre',input:'texto',key:'nombre'},
            {titulo:'Rut',tipo:'columna',path:'rut_completo',input:'texto',key:'rut_completo'},
            {titulo:'Email',tipo:'columna',path:'email',input:'select',key:'email'},
            {titulo:'Teléfono',tipo:'columna',path:'telefono',input:'texto',key:'telefono'},
            {titulo:'Mensaje',tipo:'columna',path:'mensaje',input:'texto',key:'mensaje'},
            {titulo:'Estado',tipo:'columna',path:'estados_id',input:'select',key:'estados_id'},
            {titulo:'Guardar',tipo:'guardar'}
        ],
        factibilidades:[],
        estados:[],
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
        this.cargarFactibilidades();
    },
    methods:{
        searchOnTable () {
            this.searched = buscar(this.factibilidades, this.search)
        },
        async cargarEstados(){
            await this.axios.get('/estados').then((res)=>{
                this.estados = res.data.data;
                console.log('estados',this.estados);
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

        guardar(item){
            console.log('guardando item',item);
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
    }
}
</script>
<style lang="scss" scoped>
//   table {
//   border-collapse: collapse;
//   width: 100%;
// }

// table, th, td {
//   border: 1px solid black;
// }
// td{
//     height: 40px;
//     max-height: 40px;
//     padding-left: 5px;
//     padding-right: 5px;
//     padding-bottom: 5px;
// }
// .md-field{
//     margin: 0px;
// }
// th{
//     padding: 0px 0px;
//     min-width: 100px;
//     max-width: 100px;
//     height: 40px;
// }
</style>