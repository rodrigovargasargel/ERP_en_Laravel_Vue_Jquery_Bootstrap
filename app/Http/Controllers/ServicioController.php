<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\Cliente;
use App\Models\Servicio;
use App\Models\TipoFactura;
use App\Models\TipoServicio;
use App\Models\GrupoServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServicioController extends Controller
{


	public function index(){
        $servicios = Servicio::OrderBy('FechaInstalacion')->get();
        return view('servicios.index',['servicios'=>$servicios]);
    }

    public function create(){
        $clientes = Cliente::with('tipoClientes')->orderBy('nombre')->get();
        $select_clientes = $clientes->where('tipoClientes.id','!=', 3)->map(function($cliente){
                                return $cliente->only(['id', 'rut', 'nombre']);
                            });
        $grupos = GrupoServicio::orderBy('Nombre')->get();
        $tipo_cobro = TipoFactura::orderBy('descripcion')->get();
        $tipo_servicio = TipoServicio::orderBy('servicio')->get()->pluck('servicio','IdServicio')->all();


        return view('servicios.create', ['select_clientes'=>$select_clientes, 'grupos'=>$grupos, 'tipo_cobro'=>$tipo_cobro, 'tipo_servicio'=>$tipo_servicio]);
    }

    public function store(Request $request){
        $request->validate([
            'tipo_cliente'=>'required',
            'tipo_pago_bsale_id'=>'required',
            'rut'=>'required',
            'dv'=>'required',
            'clase_cliente'=>'required',
            'nombre'=>'required',
            'direccion'=>'required',
            'giro'=>'required',
            'region'=>'required',
            'ciudad'=>'required',
            'contacto'=>'required',
            'telefono'=>'required',
            'correo'=>'required|email',
        ]);

        //'Rut', 'Grupo', 'TipoFactura', 'Valor', 'Descuento', 'IdServicio', 'Codigo', 'Descripcion', 'EstatusInstalacion', 'FechaInstalacion', 'InstaladoPor', 'Comentario', 'UsuarioPppoe', 'Conexion', 'IdUsuarioSession', 'Direccion', 'Latitud', 'Longitud', 'Referencia', 'Contacto', 'Fono', 'FechaComprometidaInstalacion', 'PosibleEstacion', 'Equipamiento', 'SenalTeorica','IdUsuarioAsignado','SenalFinal', 'EstacionFinal', 'EstatusFacturacion', 'CostoInstalacion', 'FacturarSinInstalacion', 'CostoInstalacionDescuento', 'UsuarioPppoeTeorico', 'FechaFacturacion', 'FechaInicioDesactivacion', 'FechaFinalDesactivacion', 'FechaUltimoCobro', 'NombreServicioExtra', 'EstatusServicio', 'tipo_moneda', 'create_at', 'update_at', 'CostoInstalacionBackup', 'descuentoTemporal'

        $model = Cliente::create($request->all());

        return redirect()->route('servicios.index')->with('success', 'Cliente creado correctamente.');
    }

}