<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\clase_cliente;              //eliminar esto
use App\mantenedor_tipo_cliente;    //eliminar esto
use App\methods;                    //eliminar esto

    //header('Content-type: application/json');

    class ClienteController extends Controller
    {
        /*** Display a listing of the resource.
         *
         *  @return \Illuminate\Http\Response
         */
        public function index(){
            $clientes = Cliente::OrderBy('nombre')->get();
            return view('clientes.index',['clientes'=>$clientes]);
        }






        public function getClientes()
        {
            $clientes = DB::table('personaempresa')->select('id', DB::raw("CONCAT(rut, '-', dv) AS rut"), 'nombre', 'correo', 'telefono',DB::raw('(SELECT COUNT(s.id) FROM servicios s WHERE s.Rut = personaempresa.Rut) AS servicios'))->get();
            return DataTables::of($clientes)->editColumn('servicios', function ($clientes) {
                    return $clientes->servicios.' <i class="fa fa-eye verServiciosCliente" attr="'.$clientes->rut.'" data-nombre="'.$clientes->nombre.'" aria-hidden="true" title="Ver Servicios"></i> ';
                            
                })
                ->addColumn('action', function ($clientes) { //<i class="glyphicon glyphicon-zoom-in"><i class="glyphicon glyphicon-edit">
                    return ' <a class="fa fa-pencil-square-o update-personaempresa" attr="'.$clientes->id.'" id="update" aria-hidden="true" title="Editar"></a> &nbsp;
                            <a class="fa fa-eye update-personaempresa" id="view-'.$clientes->id.'" attr="'.$clientes->id.'" aria-hidden="true" title="Visualizar"></a> &nbsp;
                            <a class="fa fa-phone abre-modal-contactos" id="contactos-'.$clientes->id.'" attr="'.$clientes->id.'" data-nombre="'.$clientes->nombre.'" aria-hidden="true" title="Contactos"></a> &nbsp;
                            <a class="fa fa-book dashboard" id="dashboard-'.$clientes->id.'" attr="'.$clientes->id.'" data-dashboard="'.$clientes->nombre.'" aria-hidden="true" title="Resumen Cliente" href="'.route('cliente_resumen',$clientes->id).'"></a>';
                            
                })
                ->rawColumns(['servicios', 'action'])
                ->make(true);
        }



        //Código antiguo 

    	public function storeClase($Nombre, $LimiteFacturas){

            $response_array = array();

            $Nombre = isset($Nombre) ? trim($Nombre) : "";
            $LimiteFacturas = $LimiteFacturas ? trim($LimiteFacturas) : "0";

            if(!empty($Nombre)){

                $this->Nombre=$Nombre;
                $this->LimiteFacturas=$LimiteFacturas;

                $query = "INSERT INTO clase_clientes(nombre, limite_facturas) VALUES ('$this->Nombre','$this->LimiteFacturas')";
                $run = new Method;
                $id = $run->insert($query);

                if($id){

                    $array = array('id'=> $id, 'nombre' => $this->Nombre, 'limite_facturas' => $this->LimiteFacturas);

                    $response_array['array'] = $array;
                    $response_array['status'] = 1; 
                }else{
                    $response_array['status'] = 0; 
                }
            }else{
                $response_array['status'] = 2; 
            }

            echo json_encode($response_array);

    	} 


        function updateClase($Nombre, $LimiteFacturas, $Id){

            $response_array = array();

            $Nombre = isset($Nombre) ? trim($Nombre) : "";
            $LimiteFacturas = $LimiteFacturas ? trim($LimiteFacturas) : "0";
            $Id = isset($Id) ? trim($Id) : "";

            if(!empty($Nombre) && !empty($Id)){

                $this->Nombre=$Nombre;
                $this->LimiteFacturas=$LimiteFacturas;
                $this->Id=$Id;

                $query = "UPDATE `clase_clientes` set `nombre` = '$this->Nombre', `limite_facturas` = '$this->LimiteFacturas' where `id` = '$this->Id'";
                $run = new Method;
                $data = $run->update($query);

                if($data){

                    $array = array('nombre' => $this->Nombre, 'limite_facturas' => $this->LimiteFacturas, 'id' => $this->Id);

                    $response_array['array'] = $array;
                    $response_array['status'] = 1; 

                }else{
                    $response_array['status'] = 0; 
                }
            }else{
                $response_array['status'] = 2; 
            }

            echo json_encode($response_array);
        }

        function deleteClase($Id){

            $response_array = array();

            $Id = isset($Id) ? trim($Id) : "";

            if(!empty($Id)){

                $this->Id=$Id;

                $query = "DELETE from `clase_clientes` where `id` = '$this->Id'";
                $run = new Method;
                $data = $run->delete($query);
                $response_array['status'] = 1; 
              
            }else{
                $response_array['status'] = 2; 
            }

            echo json_encode($response_array);
        }

        function showClase($id=null){

            $clase_cliente= clase_cliente::query()->get();
            $tipo_cliente= mantenedor_tipo_cliente::query()->get();

            //return view('clientes.index',['clase_cliente'=>$clase_cliente, 'tipo_cliente'=>$tipo_cliente]);
            return view('clientes.listaCliente',['Rut'=>$id]);
           // echo json_encode($response_array);

        }

        function createClase(){

            //return view('clientes.index',['clase_cliente'=>$clase_cliente, 'tipo_cliente'=>$tipo_cliente]);
            return view('clientes.create');
           // echo json_encode($response_array);

        }

        
        function serviciosClase(){

            //return view('clientes.index',['clase_cliente'=>$clase_cliente, 'tipo_cliente'=>$tipo_cliente]);
            return view('clientes.servicios');
           // echo json_encode($response_array);

        }

        public function resumenCliente($id){  // después configurarlo para que reciba la instancia del cliente
            return view('clientes.resumenCliente', ['id_cliente' => $id]);
        }

        /*SELECT id AS 'Id', CONCAT(rut, '-', dv) AS 'Rut', nombre AS 'Nombre', correo AS 'Correo', telefono AS 'Teléfono', ( SELECT COUNT(id) FROM servicios WHERE Rut = personaempresa.Rut ) AS Servicios FROM personaempresa ORDER BY nombre*/

       

        public function arriendoEquipos(){
            $velocidad = isset($_POST['Velocidad']) ? trim($_POST['Velocidad']) : "";
            $plan = isset($_POST['Plan']) ? trim($_POST['Plan']) : "";
            return view('clientesServicios.arriendoEquipos', ['Velocidad' => $velocidad, 'Plan' => $plan]);
        }

        public function traficoGenerado(){ 
            return view('clientesServicios.traficoGenerado');
        }
        public function otroServicio(){ 
            return view('clientesServicios.otroServicio');
        }
        public function servicioInternet(){ 
            $velocidad = isset($_POST['Velocidad']) ? trim($_POST['Velocidad']) : "";
            $plan = isset($_POST['Plan']) ? trim($_POST['Plan']) : "";
            return view('clientesServicios.servicioInternet', ['Velocidad' => $velocidad, 'Plan' => $plan]);
        }
        public function mensualidadIPFija(){ 
            return view('clientesServicios.mensualidadIPFija');
        }
        public function mantencionRed(){ 
            return view('clientesServicios.mantencionRed');
        }
        public function mensualidadPuertoPublicos(){ 
            return view('clientesServicios.mensualidadPuertoPublicos');
        }
        

    }

