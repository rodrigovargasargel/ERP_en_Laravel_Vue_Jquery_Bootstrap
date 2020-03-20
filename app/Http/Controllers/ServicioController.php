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
        $select_clientes = $clientes->where('tipoClientes.id','!=', 3)->pluck('nombre','rut','id')->all();
        $grupos = GrupoServicio::orderBy('Nombre')->get();
        $tipo_cobro = TipoFactura::orderBy('descripcion')->get();
        $tipo_servicio = TipoServicio::orderBy('servicio')->get()->pluck('servicio','IdServicio')->all();


        return view('servicios.create', ['select_clientes'=>$select_clientes, 'grupos'=>$grupos, 'tipo_cobro'=>$tipo_cobro, 'tipo_servicio'=>$tipo_servicio]);
    }

}