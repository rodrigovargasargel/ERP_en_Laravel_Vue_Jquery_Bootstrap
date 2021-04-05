<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\servicio;
use App\view_formas_de_pago;
use App\view_promedio_dias_pagos;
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
        $tservicios=\App\Models\Servicio::query()->count();
        $servicios1=\App\Models\Servicio::query()->with('clientes')
            ->where('EstatusServicio','=',1)->get();
        $servicios_nuevos=\App\Models\Servicio::query()->with('clientes')
            ->where('EstatusServicio','=',1)
            ->where('FechaInstalacion','>=' ,'2021-01-01')->orderBy('FechaInstalacion','desc')->get();

        $servicios_corte=\App\Models\Servicio::query()->with('clientes')
            ->where('EstatusServicio','=',3) ->where('update_at','>=', '2021-01-01')->get();

        $servicios_fin=\App\Models\Servicio::query()->with('clientes')
            ->where('EstatusServicio','=',0)
            ->where('FechaInicioDesactivacion','>=' ,'2021-01-01')->orderBy('FechaInicioDesactivacion', 'desc')->get();
        $pendientes = Servicio::with('cliente')->where('EstatusServicio', 8)->orderBy('FechaComprometidaInstalacion')->get();

        //dd($servicios->count());


        //*************CLIENTES********************************



            $activos=0;
            $cc=0;
            $termino=0;
            $clientes1=Cliente::query()->where('fecha_creacion','>','2021-01-01')->get();
            $clientes=Cliente::all();
            $cont_clientes=$clientes->count();
            $clientes_nuevos=$clientes1->count();
            //dd('nuevos: '.$clientes_nuevos);
        if (@Auth::user()->area_id == 7){
            foreach($clientes as $cliente){
                $servicios=Servicio::query()->where('Rut','=',$cliente->rut)->get();
                if ($servicios->count() > 0){

                    $vuelta=0;
                    if ($servicios->count() > 1){
                        foreach ($servicios as $servicio){
                            $vuelta=$vuelta+1;
                            if ($servicio->EstatusServicio==1){
                                $activos=$activos+1;
                                break;
                            }
                            else{
                                if ($vuelta==$servicios->count()){
                                    if ($servicio->EstatusServicio==0)
                                        $termino=$termino+1;
                                    if ($servicio->EstatusServicio==3)
                                        $cc=$cc+1;
                                }

                            }

                        }
                    }
                    else{
                        // dd('hola: '. $servicios[0]->EstatusServicio);
                        if ($servicios[0]->EstatusServicio==1)
                            $activos=$activos+1;
                        if ($servicios[0]->EstatusServicio==0)
                            $termino=$termino+1;
                        if ($servicios[0]->EstatusServicio==3)
                            $cc=$cc+1;
                    }


                }

            }

        }


      //  $formas_de_pago=view_formas_de_pago::all();
        $promedio_dias_pago=view_promedio_dias_pagos::all();
        //  dd('activos = '.$activos .  'Corte C: '.$cc. ' Termino: '.$termino . ' TOtal : '.$cont_clientes);

       // return view('clientes.dashboard', ['nuevos'=>$clientes_nuevos, 'activos'=>$activos,'corte'=>$cc, 'termino'=>$termino, 'formas_de_pago'=>$formas_de_pago, 'promedios'=>$promedio_dias_pago]);



        return view('home', ['servicios'=>$servicios1, 'servicios_nuevos'=>$servicios_nuevos, 'servicios_corte'=>$servicios_corte,'servicios_fin'=>$servicios_fin,'tservicios'=>$tservicios,'pendientes'=>$pendientes, 'nuevos'=>$clientes_nuevos, 'activos'=>$activos,'corte'=>$cc, 'termino'=>$termino, 'total_clientes'=>$cont_clientes, 'promedios'=>$promedio_dias_pago]);
    }
}
