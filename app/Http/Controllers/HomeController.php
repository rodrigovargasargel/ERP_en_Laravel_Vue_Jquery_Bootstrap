<?php

namespace App\Http\Controllers;

use App\servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
session_start();

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $_SESSION['idUsuario']=Auth::user()->id;
        $servicios=\App\Models\Servicio::query()->with('clientes')
            ->where('EstatusServicio','=',1)
            ->where('FechaInstalacion','>=' ,'2020-05-01');
        //dd($servicios->count());
        return view('home', ['servicios'=>$servicios]);
    }
}
