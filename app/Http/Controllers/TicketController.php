<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketOrigen;
use App\Models\TicketTipo;
use App\Models\TicketArea;
use App\Models\TicketEstado;
use App\Models\TicketNivel;
use App\Models\TicketPrioridad;
use App\Models\Cliente;
//use App\Models\Servicio;
use App\mantenedor_servicio;
use App\mantenedor_site;
use App\User;
use App\Models\Ticket;
use App\Models\TicketAuditoria;
use Auth;

use App\Mail\EmailAsignaTicket;
use Illuminate\Support\Facades\Mail;

use Validator;
class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tickets = Ticket::with(['ticket_origen'])->orderby('id','desc')->get();
        return view('tickets.lista',['tickets'=>$tickets]);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ticket_origen = TicketOrigen::all();
        $ticket_tipo = TicketTipo::all();
        $ticket_area = TicketArea::all();
        $ticket_prioridad = TicketPrioridad::all();
        $clientes = Cliente::all();
        $estaciones = mantenedor_site::all();
        $tecnicos = User::where('tipo_usuario',3)->orderBy('nombre')->get();
        $tickets_estados = TicketEstado::all();
        $ticket_niveles = TicketNivel::all();

        return view('tickets.crear',[
            'origenes'=> $ticket_origen,
            'tipos'=>$ticket_tipo,
            'areas'=>$ticket_area,
            'prioridades'=>$ticket_prioridad,
            'clientes'=>$clientes,
            'estaciones'=>$estaciones,
            'tecnicos'=>$tecnicos,
            'estados'=>$tickets_estados,
            'niveles'=>$ticket_niveles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //$request->flash();
        $inputs = $request->all();
        $inputs['usuarios_id'] = Auth::user()->id;
        //dd($inputs);
        $mensajes = [
            'origen_id.required'=>'El Origen es obligatorio',
            'tipo_id.required'=>'El Tipo es obligatorio',
            'area_id.required'=>'El Area es obligatoria',
            'estado_id.required'=>'El Estado es obligatorio'

        ];
        $validator = Validator::make($request->all(), [
            'origen_id' => 'required',
            'tipo_id' => 'required',
            'area_id' => 'required',
            'estado_id' => 'required'

        ],$mensajes);

        if ($validator->fails()) {
            //return redirect('/tickets/create')->withInput()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }

        try {
            $ticket = Ticket::create($inputs);
            $ticket_auditoria = TicketAuditoria::create([
                'comentario'=>'El usuario con id '.$ticket->usuarios_id.' ha Creado el Ticket con id '.$ticket->id,
                'evento_id'=>1,
                'tickets_id'=> $ticket->id,
                'usuarios_id'=>Auth::user()->id
            ]);

            // SI EL TICKET ESCALA A NIVEL SUPERIOR SE ENVIA TICKET
            //PARA DESACTIVAR ENVIO DE EMAIL PONER variable $envio EN FALSO
            $ticket->nivel_id = 2;
            $envio = false;
            $msge_email = 'Ticket Creado Correctamente';
            if ( $envio && isset($ticket->nivel_id) && (($ticket->nivel_id) > 1 ) && isset($ticket->tecnico_id)){
                $cc = 'rvargas@teledata.cl';
                $usuarios = User::select('email')->where('id', $ticket->tecnico_id)->get();
                Mail::to($usuarios)
                ->cc($cc)
                ->send(new EmailAsignaTicket($ticket, 1));  // el 1 es para tickets ... el 2 es cuando tiene OT
                if (Mail::failures()) {
                    $msge_email = " Ticket registrado correctamente, pero hubo error al enviar emails a persona asignada ... ";
                } else {
                    $emilio = $usuarios->first();
                    $msge_email = 'Ticket registrado correctamente. E-mail enviado a '.$emilio->email;
                }
            }

            return redirect()->back()->withInput(array('msg' => $msge_email));
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors($th->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        TicketAuditoria::grabaAuditoria( 2, $id, "Ticket ".$id." modificado (alguna info adicional importante) ");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**retorna la vista de tickets en un calendario */
    public function calendario(){
        return view('tickets.calendario');
    }

    /**retorna todos los tickets que tengan fecha visita seteada */
    public function tickets_fecha_evento(){
        //dd('algo');
        $tickets = Ticket::whereNotNull('fecha_visita')->get();
        //dd($tickets);
        return response()->json([
            'data'=>$tickets->toArray()
        ], 200);
    }

    public function tickets_calendario(){
        dd('algo');
        return view('otro');
    }
}
