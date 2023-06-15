<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Ticket;
use App\servicio;
use App\view_formas_de_pago;
use App\view_promedio_dias_pagos;
use Illuminate\Http\Request;

use App\Models\ViewTicketsOts;
use Auth;
use DB;

use App\Models\ticket_archivo;
use App\Models\TicketOt;
use App\view_tickets;
use App\mantenedor_site;
use App\Models\TicketOrigen;
use App\Models\TicketTipo;
use App\Models\TicketArea;
use App\Models\TicketEstado;
use App\Models\TicketComentario;
use App\Models\TicketNivel;
use App\Models\TicketPrioridad;
use App\Models\TicketHorario;
use App\User;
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
       // if (Auth::user()->nivel !=1)
       // {
           
           if ((Auth::user()->nivel ==1) &&(Auth::user()->tipo_usuario !=3)){

                $ticket_origen = TicketOrigen::all();
                $ticket_tipo = TicketTipo::all();
                $ticket_area = TicketArea::all();
                $ticket_prioridad = TicketPrioridad::all();
                $clientes = Cliente::all();
                $estaciones = mantenedor_site::query()->orderBy('nombre')->get();
                $tecnicos = User::where('tipo_usuario',3)->orderBy('nombre')->get();
                $tickets_estados = TicketEstado::all();
                $ticket_niveles = TicketNivel::all();
                $ticket_horarios = TicketHorario::all();

                    return view('tickets.crear',[
                        'origenes'=> $ticket_origen,
                        'tipos'=>$ticket_tipo,
                        'areas'=>$ticket_area,
                        'prioridades'=>$ticket_prioridad,
                        'clientes'=>$clientes,
                        'estaciones'=>$estaciones,
                        'tecnicos'=>$tecnicos,
                        'estados'=>$tickets_estados,
                        'niveles'=>$ticket_niveles,
                        'ticket_horarios' => $ticket_horarios
                    ]);
           }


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

                $tikets_creados=DB::table('view_tickets')->select(DB::raw('MONTH(created_at) AS mes' ), DB::raw('DAY(created_at) AS dia' ), DB::raw('COUNT(*) as cantidad' ))

                    ->where (DB::raw('YEAR(created_at)'),'=',2022)
                    ->whereBetween (DB::raw('created_at'),  [DB::raw('CURDATE() - INTERVAL 30 DAY'  ), DB::raw('CURDATE()')])
                    ->groupBy(DB::raw('DAY(created_at)'))
                    ->OrderBy('view_tickets.id', 'asc')->get();

                $tikets_gestionados=DB::table('ticket_auditoria')->select(DB::raw('MONTH(created_at) AS mes' ), DB::raw('DAY(updated_at) AS dia' ), DB::raw('COUNT(*) as cantidad' ))

                    ->where (DB::raw('YEAR(updated_at)'),'=',2022)
                    ->where (DB::raw('evento_id'),'=',2)
                    ->whereBetween (DB::raw('created_at'),  [DB::raw('CURDATE() - INTERVAL 30 DAY'  ), DB::raw('CURDATE()')])
                    ->groupBy(DB::raw('DAY(updated_at)'))
                    ->OrderBy('ticket_auditoria.id', 'asc')->get();

                $contador_tickets=DB::table('tickets')->select(DB::raw('ticket_estado.nombre as estado' ) , DB::raw('count(*) as cantidad '))
                    ->where(DB::raw('YEAR(created_at)'),'>=',2021)
                    ->join('ticket_estado', 'tickets.estado_id', '=', 'ticket_estado.id')
                    ->groupBy(DB::raw('estado_id'))
                    ->OrderBy('cantidad', 'desc')->get();
                $tot_ticket=Ticket::query()->where('created_at','>=','2021-01-01')->get();
                /*$tot_tickets_creados=Ticket::query()->where('estado_id', '=','1')->get();
                $tot_ticket_agendados=Ticket::query()->where('estado_id', '=','3')->get();
                $tot_ticket_cerrados=Ticket::query()->where('estado_id', '=','8')->get();*/


                //dd($tikets_creados);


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



               return view('home', ['servicios'=>$servicios1, 'servicios_nuevos'=>$servicios_nuevos, 'servicios_corte'=>$servicios_corte,'servicios_fin'=>$servicios_fin,'tservicios'=>$tservicios,'pendientes'=>$pendientes, 'nuevos'=>$clientes_nuevos, 'activos'=>$activos,'corte'=>$cc, 'termino'=>$termino, 'total_clientes'=>$cont_clientes, 'promedios'=>$promedio_dias_pago ,'tickets_creados'=>$tikets_creados, 'tickets_gestionados'=>$tikets_gestionados, 'contador_tickets'=>$contador_tickets,'tot_ticket'=>$tot_ticket->count() ]);
              

              /* }
              else {

                    
                    return redirect()->action('TicketOtController@dataOts');
                     
                                  
              }  */
    }
}
