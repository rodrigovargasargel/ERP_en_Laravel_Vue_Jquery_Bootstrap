<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServicioController extends Controller
{


	public function index(){
        $servicios = Servicio::OrderBy('FechaInstalacion')->get();
        return view('servicios.index',['servicios'=>$servicios]);
    }

    

}