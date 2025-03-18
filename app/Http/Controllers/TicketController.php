<?php

namespace App\Http\Controllers;

use App\Models\ticket_archivo;
use App\Models\TicketOt;
use App\view_tickets;
use Illuminate\Http\Request;
use App\Models\TicketOrigen;
use App\Models\TicketTipo;
use App\Models\TicketArea;
use App\Models\TicketEstado;
use App\Models\TicketComentario;
use App\Models\TicketNivel;
use App\Models\TicketPrioridad;
use App\Models\TicketHorario;
use App\Models\Cliente;
//use App\Models\Servicio;
use App\mantenedor_servicio;
use App\mantenedor_site;
use App\User;
use App\Models\Ticket;
use App\Models\TicketAuditoria;
use App\Models\Checklist;
use App\Models\ChecklistRespuesta;
use App\Models\TicketChecklist;
use App\view_tickets_ot_tecnico;

use Auth;
use DB;

use App\Models\MotivoCorreo;
use App\Mail\EmailAsignaTicket;
use Illuminate\Support\Facades\Mail;

use Validator;
class TicketController extends Controller
{
    private $enviar_email = true ;  //  DEJAR TRUE PARA ENVIAR CORREOS
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       // $tickets = Ticket::with(['ticket_origen'])->with('usuario')->with('comentarios_tickets')->with('archivos')->orderby('id','desc')->get();
       //dd($tickets);
        $tickets2= view_tickets::query()->where('estado','<>', 'Cerrado')->get();
       // dd($tickets2);
        $clientes = Cliente::all();
        $areas = TicketArea::all();
        return view('tickets.lista2',['tickets'=>$tickets2, 'areas'=>$areas, 'clientes'=>$clientes  ]);

    }

    public function show(Request $request)
    {
        /* $ticket = Ticket::find($id);
         $ticket_checklist = TicketChecklist::where('tickets_id',$ticket->id)->pluck('id');
         $respuestas = DB::table('checklist_respuestas')->whereIn('checklists_id',$ticket_checklist)->get();
         //dd($ticket_checklist,$respuestas);
         $checklists = Checklist::with(['secciones','secciones.parametros'])->get();
         //dd($checklists);
         return view('tickets.detalle',['ticket'=>$ticket,'checklists'=>$checklists,'respuestas'=>$respuestas]);*/

         // if($request->submit == "TraerTickets")    

         $clientes = Cliente::all();    
                            
        $areas = TicketArea::all();
        $area_old=$request->area;

         if ($request->cliente !=0) {
         $tickets= view_tickets::query()->where('rut','=',$request->cliente)->get();
         $cliente_old=$request->cliente ;
          $area_old=0;
         }
         else{

            if ($request->area !=0) {


                $tickets= view_tickets::query()->where('area_id','=',$request->area)->get();
                }   
               
                else  
                {                    
                    

                   
                        $tickets= view_tickets::query()->get();
                        $area_old=0;
                 }
             

            

         
           $cliente_old =0;
         } 

         
         
        // dd($tickets);
        return view('tickets.lista2',['tickets'=>$tickets, 'areas'=>$areas, 'area_old'=>$area_old, 'clientes'=>$clientes, 'cliente_old'=>$cliente_old ]);
    }



    /* public function show(Request $request)
    {
        if ($request->area !=0)
        $tickets = Ticket::with(['ticket_origen'])->with('usuario')->with('archivos')->where('area_id','=',$request->area)->orderby('id','desc')->get();
        else
            $tickets = Ticket::with(['ticket_origen'])->with('usuario')->with('archivos')->orderby('id','desc')->get();
        $areas = TicketArea::all();
        $area_old=$request->area;


       // dd($tickets);
        return view('tickets.lista',['tickets'=>$tickets, 'areas'=>$areas, 'area_old'=>$area_old]);

    } */

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ticket_origen = TicketOrigen::all();
        $ticket_tipo = TicketTipo::query()->where('id','>','1')->get();
        $ticket_area = TicketArea::all();
        $ticket_prioridad = TicketPrioridad::all();
        $clientes = Cliente::all();
        $estaciones = mantenedor_site::query()->orderBy('nombre')->get();
        $tecnicos = User::where('tipo_usuario',3)->where('estado',1)->orderBy('nombre')->get();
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //$request->flash();
        //$inputs = \Illuminate\Http\Request::capture();
        //$inputs->replace($request->except(['archivo']));
        $inputs = $request->except(['archivo']);
        $inputs2 = $request->all();
       // dd($inputs);
        $inputs['estado_id'] = 1; //por defecto estado creado
        $inputs['usuarios_id'] = Auth::user()->id;
        
        if($inputs['ticket_horarios_id'] != null){
            $ticket_horario = TicketHorario::find($inputs['ticket_horarios_id']);
            $inputs['hora_visita'] = $ticket_horario->hora_desde;
        }
        //dd($inputs);
        $mensajes = [
            'origen_id.required'=>'El Origen es obligatorio',
            'tipo_id.required'=>'El Tipo de visita es obligatorio',
            'area_id.required'=>'El Area es obligatoria',
            'estado_id.required'=>'El Estado es obligatorio',
            'descripcion.required'=>'La Descripción es obligatoria'

        ];
        $validator = Validator::make($inputs, [
            'origen_id' => 'required',
            'area_id' => 'required',
            'estado_id' => 'required',
            'descripcion'=>'required'

        ],$mensajes);

       // dd($inputs['area_id']);

        if(($inputs['area_id'] == 3)||($inputs['area_id'] == 1)||($inputs['area_id'] == 2)||($inputs['area_id'] == 7)){

              $validator = Validator::make($inputs, [
                  'tipo_id' => 'required'

              ],$mensajes);
        }
        else{
            $inputs['tipo_id']="";
        }

        if ($validator->fails()) {
            //return redirect('/tickets/create')->withInput()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }

        try {
            $ticket = Ticket::create($inputs);
            $ticket_auditoria = TicketAuditoria::create([
                'comentario'=>'El usuario '.Auth::user()->nombre.' ha Creado el Ticket con id '.$ticket->id,
                'evento_id'=>1,
                'tickets_id'=> $ticket->id,
                'usuarios_id'=>Auth::user()->id
            ]);

            // ENVIO DE EMAIL
            //PARA DESACTIVAR ENVIO DE EMAIL PONER variable $envio EN FALSO
            $destino_email = 'tkt-area-tec1';
            if ($ticket->area_id == 2) $destino_email = 'tkt-area-tec2';
            if ($ticket->area_id == 3) $destino_email = 'tkt-area-logist';
            if ($ticket->area_id == 7) $destino_email = 'tkt-area-comerc';
            if ($ticket->area_id == 8) $destino_email = 'tkt-area-admin';

            $emilios = MotivoCorreo::with('correo_usuarios.usuarios')->where('nombre', $destino_email)->first();
            $user_crea = User::find(Auth::user()->id);
            $msge_email = 'Ticket Creado Correctamente';
            if ( isset($emilios->correo_usuarios) && $this->enviar_email ) { // siempre se envia email && isset($ticket->nivel_id) && (($ticket->nivel_id) > 1 ) && isset($ticket->tecnico_id)){
                $users_ids = $emilios->correo_usuarios->pluck('usuarios_id')->toArray();
                $cc = Auth::user()->email;
                if (strlen($user_crea->email) > 5 ) {
                    $cc = $user_crea->email;
                }
                $usuarios = User::select('email')->whereIn('id', $users_ids)->get();
                Mail::to($usuarios)->cc($cc)->send(new EmailAsignaTicket($ticket, 1));  // el 1 es para tickets ... el 2 es cuando tiene OT
                if (Mail::failures()) {
                    $msge_email = " Ticket registrado correctamente, pero hubo error al enviar emails a persona asignada ... ";
                } else {
                    $msge_email = 'Ticket registrado correctamente. E-mail enviado a '.$usuarios->implode('email', ', ');
                }
            }

            // ######### subida de archivos ################
              // dd($request->archivo);
              //if (($inputs2["archivo"]->count() != null) || ($inputs2["archivo"]->count() != "")) 
            
                  if (($request->archivo != null) || ($request->archivo != ""))      
              {
                  foreach ($request->archivo  as $photo) {
                    //dd($photo   );
                    $filename = $photo->store('public/archivos');
                    $path = str_replace('public/', '/', $filename);
                    $sql2 = New ticket_archivo();
                    $sql2->ticket_id = $ticket->id;
                    $sql2->path = $path;
                    $sql2->save();

                }
            }
                

            return redirect()->route('tickets.index')->withInput(array('msg' => $msge_email));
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



    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ticket_origen = TicketOrigen::all();
        $ticket_tipo = TicketTipo::query()->where('id','>','1')->get();
        $ticket_area = TicketArea::all();
        $ticket_prioridad = TicketPrioridad::all();
        $ticket_prioridad = TicketPrioridad::all();
        $clientes = Cliente::all();
        $estaciones = mantenedor_site::all();
        $tecnicos = [];
        $ticket = Ticket::find($id);

        $tiene_ot=TicketOt::query()->where('ticket_id','=',$id)->first();

        //dd($tiene_ot);
        if ($tiene_ot != null){
            $tickets_estados = TicketEstado::where('id', "!=", 8)->get();
        } else {
            $tickets_estados = TicketEstado::all();
        }

        $ticket_niveles = TicketNivel::all();
        $ticket_horarios = TicketHorario::all();
        
        
        $tecnicos = User::where('tipo_usuario','3')->where('estado',1)->orderBy('nombre')->get();
        

        return view('tickets.editar',[
            'origenes'=> $ticket_origen,
            'tipos'=>$ticket_tipo,
            'areas'=>$ticket_area,
            'prioridades'=>$ticket_prioridad,
            'clientes'=>$clientes,
            'estaciones'=>$estaciones,
            'tecnicos'=>$tecnicos,
            'estados'=>$tickets_estados,
            'niveles'=>$ticket_niveles,
            'ticket'=>$ticket,
            'ticket_horarios'=>$ticket_horarios
        ]);
        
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
        $hoy = date('Y-m-d H:i:s');
        $inputs = $request->all();
        //$inputs['usuarios_id'] = Auth::user()->id;
        //dd($inputs);
        $mensajes = [
            'origen_id.required'=>'El Origen es obligatorio',
            'tipo_id.required'=>'El Tipo es obligatorio',
            'area_id.required'=>'El Area es obligatoria',
            'estado_id.required'=>'El Estado es obligatorio',
            //'descripcion.required'=>'La Descripción es obligatoria'
            'comentario.required' => 'Debe proporcionar un comentario de modificación'

        ];
        $validator = Validator::make($request->all(), [
            'origen_id' => 'required',

            'area_id' => 'required',
            'estado_id' => 'required',
            'comentario' => 'required'
            //'descripcion'=>'required'

        ],$mensajes);

        if(($inputs['area_id'] == 3)||($inputs['area_id'] == 1)||($inputs['area_id'] == 2)||($inputs['area_id'] == 7)){

            $validator = Validator::make($inputs, [
                'tipo_id' => 'required'

            ],$mensajes);
        }
        else{
            $inputs['tipo_id']="";
        }

        if ($validator->fails()) {
            //return redirect('/tickets/create')->withInput()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }

        try {
            $ticket = Ticket::find($id);
            $modificaciones = " ";
            if($ticket->origen_id != $inputs['origen_id']){
                $ticket->origen_id = $inputs['origen_id'];
                $modificaciones.= ", origen ";
            }
            if($ticket->tipo_id != $inputs['tipo_id']){
                $ticket->tipo_id = $inputs['tipo_id'];
                $modificaciones.= ", tipo ticket";
            }
            if($ticket->nivel_id != $inputs['nivel_id']){
                $ticket->nivel_id = $inputs['nivel_id'];
                $modificaciones.= ", nivel";
            }
            if($ticket->area_id != $inputs['area_id']){
                $ticket->area_id = $inputs['area_id'];
                $modificaciones.= ", area " ;
            }
            if($ticket->cliente_id != $inputs['cliente_id']){
                $ticket->cliente_id = $inputs['cliente_id'];
                $modificaciones.= ", cliente";

            }
            if(isset($inputs['servicios_id']) && ($ticket->servicios_id != $inputs['servicios_id'])){
                $ticket->servicios_id = $inputs['servicios_id'];
                $modificaciones.= ", servicios";

            }
            /* if($ticket->prioridad_id != $inputs['prioridad_id']){
                $ticket->prioridad_id = $inputs['prioridad_id'];
                $modificaciones.= ", prioridad";
            } */
            if($ticket->tecnico_id != $inputs['tecnico_id']){
                $ticket->tecnico_id = $inputs['tecnico_id'];
                $modificaciones.= ", tecnico asignado";
            }
            if($ticket->estacion_id != $inputs['estacion_id']){
                $ticket->estacion_id = $inputs['estacion_id'];
                $modificaciones.= ", estacion";
            }
            if($ticket->fecha_visita != $inputs['fecha_visita']){
                $ticket->fecha_visita = $inputs['fecha_visita'];
                $modificaciones.= ", fecha visita";
            }
            if($ticket->ticket_horarios_id != $inputs['ticket_horarios_id']){
                $ticket->ticket_horarios_id = $inputs['ticket_horarios_id'];
                $modificaciones.= ", hora visita ";
            }
            if($ticket->estado_id != $inputs['estado_id']){
                $ticket->estado_id = $inputs['estado_id'];
                $modificaciones.= ", estado ticket";
            }
            if($ticket->descripcion != $inputs['descripcion']){
                $ticket->descripcion = $inputs['descripcion'];
                $modificaciones.= ", descripcion";
            }
            if($ticket->nombre_solicitante != $inputs['nombre_solicitante']){
                $ticket->nombre_solicitante = $inputs['nombre_solicitante'];
                $modificaciones.= ", nombre solicitante";
            }
            if($ticket->contacto_solicitante != $inputs['contacto_solicitante']){
                $ticket->contacto_solicitante = $inputs['contacto_solicitante'];
                $modificaciones.= ", contacto solicitante";
            }

            /**agregando comentario de motivo de modificación */
            if($inputs['comentario']!=null){
                $modificaciones.= ", Comentario";
                $ticket->fecha_evento=$hoy;
                $comentario = TicketComentario::create([
                    'usuarios_id' => Auth::user()->id,
                    'comentario' => $inputs['comentario'],
                    'tickets_id' => $ticket->id



                ]);

            }

            $ticket_auditoria = TicketAuditoria::create([
                'comentario'=>'El usuario '.Auth::user()->nombre.' ha editado el Ticket con id '.$ticket->id.' en los campos'.$modificaciones,
                'evento_id'=>2,
                'tickets_id'=> $ticket->id,
                'usuarios_id'=>Auth::user()->id
            ]);
            $ticket->save(); 



            $msge_email = 'No se encontraron modificaciones en ticket ' . $ticket->id; // ENVIO CORREO SI HAY CAMBIOS
            if ($modificaciones != " ") {
                $msge_email = 'Ticket modificado Correctamente';
                $destino_email = 'tkt-area-tec1';
                if ($ticket->area_id == 2) $destino_email = 'tkt-area-tec2';
                if ($ticket->area_id == 3) $destino_email = 'tkt-area-logist';
                if ($ticket->area_id == 4) $destino_email = 'tkt-area-comerc';
                if ($ticket->area_id == 8) $destino_email = 'tkt-area-admin';


                $ticket->rvcomentario=$inputs['comentario'];
                $ticket->usuariomodifica=Auth::user()->nombre;
                $emilios = MotivoCorreo::with('correo_usuarios.usuarios')->where('nombre', $destino_email)->first();
                $user_crea = User::find(Auth::user()->id);
                if ( isset($emilios->correo_usuarios) && $this->enviar_email ) {
                    $users_ids = $emilios->correo_usuarios->pluck('usuarios_id')->toArray();
                    $cc =Auth::user()->email;
                    if (strlen($user_crea->email) > 5 ) $cc = $user_crea->email;

                    $usuarios = User::select('email')->whereIn('id', $users_ids)->get();
                    Mail::to($usuarios)->cc($cc)->send(new EmailAsignaTicket($ticket, 3, $modificaciones));  // el 1 es para tickets ... el 2 es cuando tiene OT ... el 3 para modificaiones
                    if (Mail::failures()) {
                        $msge_email = " Ticket modificado correctamente (".$modificaciones."), pero hubo error al enviar emails a usuarios ... ";
                    } else {
                        $msge_email = 'Ticket modificado correctamente. E-mail enviado a '.$usuarios->implode('email', ', ');
                    }
                }
            }

            return redirect()->route('tickets.index')->withInput(array('msg' => $msge_email));
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors($th->getMessage())->withInput();
        }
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

    /**retorna todos los tickets de nivel 3 o ticket que hayan sido creados desde el calendario*/
    public function tickets_fecha_evento(){
        //dd('algo');
        $tickets = Ticket::with(['clientes','servicios','ticket_estado','ticket_horario','tecnico','comentarios_tickets.usuario','ticket_ot','usuario'])
                        ->where('nivel_id',3)
                        ->where('estado_id',3)
                        ->orWhere('ticket_calendario',1)
                        ->get();
        //dd($tickets);
        return response()->json([
            'data'=>$tickets->toArray()
        ], 200);
    }

    public function tickets_calendario(){
        dd('algo');
        return view('otro');
    }

    /**actualiza los datos de un ticket desde el calendario */
    public function actualizar(Request $request,$id){
        $inputs = $request->all();
        //$inputs['usuarios_id'] = Auth::user()->id;
        //dd($inputs);
        $mensajes = [
            //'origen_id.required'=>'El Origen es obligatorio',
            //'tipo_id.required'=>'El Tipo es obligatorio',
            //'area_id.required'=>'El Area es obligatoria',
            'estado_id.required'=>'El Estado es obligatorio',
            'tecnico_id.required'=>'El Tecnico es obligatorio',
            'fecha_visita.required'=>'La Fecha de Visita es obligatoria',
            'ticket_horarios_id.required'=>'El Bloque Horario es Obligatorio',
            'comentario' => 'Debe Agregar un Comentario de Modificación'
            //'descripcion.required'=>'La Descripción es obligatoria'

        ];
        $validator = Validator::make($request->all(), [
            //'origen_id' => 'required',
            //'tipo_id' => 'required',
            //'area_id' => 'required',
            'estado_id' => 'required',
            'tecnico_id' => 'required',
            'fecha_visita' => 'required',
            'ticket_horarios_id' => 'required',
            'comentario'=>  'required'
            //'descripcion'=>'required'

        ],$mensajes);

        if ($validator->fails()) {
            //return redirect('/tickets/create')->withInput()->withErrors($validator);
            $errores = $validator->getMessageBag()->toArray();
            $err = collect();
            foreach ($errores as $key => $value) {
                //dd($value);
                foreach ($value as $key => $e) {
                    $err->push($e);
                }
            }
            //dd($validator->getMessageBag()->toArray());
            return response()->json([
                'success' => false,
                'errors' => $err->toArray()
            ], 200);
        }

        try {
            $ticket = Ticket::find($id);
            $modificaciones = " ";
            /* if($ticket->origen_id != $inputs['origen_id']){
                $ticket->origen_id = $inputs['origen_id'];
                $modificaciones.= ", origen_id";
            }
            if($ticket->tipo_id != $inputs['tipo_id']){
                $ticket->tipo_id = $inputs['tipo_id'];
                $modificaciones.= ", tipo_id";
            }
            if($ticket->nivel_id != $inputs['nivel_id']){
                $ticket->nivel_id = $inputs['nivel_id'];
                $modificaciones.= ", nivel_id";
            }
            if($ticket->area_id != $inputs['area_id']){
                $ticket->area_id = $inputs['area_id'];
                $modificaciones.= ", area_id";
            }
            if($ticket->cliente_id != $inputs['cliente_id']){
                $ticket->cliente_id = $inputs['cliente_id'];
                $modificaciones.= ", cliente_id";

            }
            if($ticket->servicios_id != $inputs['servicios_id']){
                $ticket->servicios_id = $inputs['servicios_id'];
                $modificaciones.= ", servicios_id";

            }
            if($ticket->prioridad_id != $inputs['prioridad_id']){
                $ticket->prioridad_id = $inputs['prioridad_id'];
                $modificaciones.= ", prioridad_id";
            } */
            if($ticket->tecnico_id != $inputs['tecnico_id']){
                $ticket->tecnico_id = $inputs['tecnico_id'];
                $modificaciones.= ", tecnico asignado";
            }
            /* if($ticket->estacion_id != $inputs['estacion_id']){
                $ticket->estacion_id = $inputs['estacion_id'];
                $modificaciones.= ", estacion_id";
            } */
            if($ticket->fecha_visita != $inputs['fecha_visita']){
                $ticket->fecha_visita = $inputs['fecha_visita'];
                $modificaciones.= ", fecha visita";
            }
            if($ticket->ticket_horarios_id != $inputs['ticket_horarios_id']){
                $ticket->ticket_horarios_id = $inputs['ticket_horarios_id'];
                $modificaciones.= ", bloque horario";
            }
            if($ticket->estado_id != $inputs['estado_id']){
                $ticket->estado_id = $inputs['estado_id'];
                $modificaciones.= ", estado ticket";
            }
            /* if($ticket->descripcion != $inputs['descripcion']){
                $ticket->descripcion = $inputs['descripcion'];
                $modificaciones.= ", descripcion";
            } */
            $ticket_auditoria = TicketAuditoria::create([
                'comentario'=>'El usuario '.Auth::user()->nombre.' ha editado el Ticket con id '.$ticket->id.' en los campos'.$modificaciones,
                'evento_id'=>2,
                'tickets_id'=> $ticket->id,
                'usuarios_id'=>Auth::user()->id
            ]);
            $ticket->save();

            $msge_email = 'No se encontraron modificaciones en ticket'; // ENVIO CORREO SI HAY CAMBIOS
            if ($modificaciones != " ") {
                $msge_email = 'Ticket modificado Correctamente';
                $destino_email = 'tkt-area-tecnic';
                if ($ticket->area_id == 2) $destino_email = 'tkt-area-comerc';
                if ($ticket->area_id == 3) $destino_email = 'tkt-area-logist';

                $emilios = MotivoCorreo::with('correo_usuarios.usuarios')->where('nombre', $destino_email)->first();
                $user_crea = User::find(Auth::user()->id);
                if ( isset($emilios->correo_usuarios) && $this->enviar_email ) {
                    $users_ids = $emilios->correo_usuarios->pluck('usuarios_id')->toArray();
                    $cc = 'teledatadte@teledata.cl';
                    if (strlen($user_crea->email) > 5 ) $cc = $user_crea->email;

                    $usuarios = User::select('email')->whereIn('id', $users_ids)->get();
                    Mail::to($usuarios)->cc($cc)->send(new EmailAsignaTicket($ticket, 3, $modificaciones));  // el 1 es para tickets ... el 2 es cuando tiene OT ... el 3 para modificaiones
                    if (Mail::failures()) {
                        $msge_email = " Ticket modificado correctamente (".$modificaciones."), pero hubo error al enviar emails a usuarios ... ";
                    } else {
                        $msge_email = 'Ticket modificado correctamente. E-mail enviado a '.$usuarios->implode('email', ', ');
                    }
                }
            }

            //COMENTARIO DE MODIFICACION
            $ticket_comentario = TicketComentario::create([
                'usuarios_id' => Auth::user()->id,
                'comentario' => $request->comentario,
                'tickets_id' => $id
            ]);
            //COMENTARIO DE MODIFICACION


            $ticket = Ticket::with(['clientes','servicios','ticket_estado','ticket_horario','tecnico','comentarios_tickets.usuario','ticket_ot','usuario'])->find($id);

            return response()->json([
                'success'=>true,
                'message'=>'Ticket Actualizado',  // aqui puedes poner $msge_email 
                'data'=>$ticket->toArray()
            ], 200);
            return redirect()->route('tickets.index');
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'errors' => $th->getMessage()
            ], 200);
        }
    }

    public function resumen_historico($id){
        $ticket = Ticket::find($id);
        $ids_comentarios = $ticket->comentarios_tickets->pluck('id');
        $comentarios = TicketComentario::with(['usuario'])->whereIn('id',$ids_comentarios)->get();
        //dd($comentarios);
        $ids_audi = $ticket->ticket_auditorias->pluck('id');
        $auditorias  = TicketAuditoria::with(['usuario','ticket_auditoria_evento'])->whereIn('id',$ids_audi)->get();
        return response()->json([
            'comentarios' => $comentarios->count()>0?$comentarios->toArray():[],
            'auditorias' => $auditorias->count()>0?$auditorias->toArray():[]
        ], 200);

    }

    public function checklist(Request $request,$id){
        $inputs = $request->all();
        //dd($inputs);
        $checkeo = TicketChecklist::where('tickets_id',$id)->where('ticket_checklists_id',$inputs['checklists_id'])->first();
        if($checkeo == null){
            $checkeo = TicketChecklist::create([
                'tickets_id' => $id,
                'ticket_checklists_id' => $inputs['checklists_id']
            ]);
        }
        /**indica el checklist a llenar o actualizar */
        $checklist = Checklist::find($inputs['checklists_id']);
        foreach ($checklist->secciones as $key => $seccion) {
            //dd($seccion->parametros);
            foreach ($seccion->parametros as $key => $par) {
                $secc_par = DB::table('seccion_checklist_has_parametro')
                ->where('parametro_id',$par->id)
                ->where('seccion_checklist_id',$seccion->id)
                ->first();

                if($request->has(''.$secc_par->id.'') || $request->hasFile(''.$secc_par->id.'')){
                    if($inputs[''.$secc_par->id.''] != null && $inputs[''.$secc_par->id.''] != 'undefined'){

                        $respuesta = ChecklistRespuesta::where('checklists_id',$checkeo->id)
                        ->where('seccion_checklist_has_parametro_id',$secc_par->id)
                        ->first();
                        if($respuesta == null){
                            $respuesta = ChecklistRespuesta::create([
                                'checklists_id' => $checkeo->id,
                                'seccion_checklist_has_parametro_id' => $secc_par->id
                            ]);
                        }
                        
                        
                        if($par->tipo == 'archivo'){
                            
                                $file = $request->file(''.$secc_par->id.'');
        
                                //you also need to keep file extension as well
                                //$name = $file->getClientOriginalName().'.'.$file->getClientOriginalExtension();
                                $name = $file->getClientOriginalName();
                                //using the array instead of object
                                $image['filePath'] = $name;
                                $file->move(public_path().'/archivos/tickets/', $name);
                                
                                $respuesta->respuesta_texto = $name;
                            
                        }
    
                        if($par->tipo == 'texto' ){
                            $respuesta->respuesta_texto = $inputs[''.$secc_par->id.''];
                        }
                        if($par->tipo == 'numero' ){
                            $respuesta->respuesta_numerica = $inputs[''.$secc_par->id.''];
                        }

                        if($par->tipo == 'radio' ){
                            $respuesta->respuesta_numerica = $inputs[''.$secc_par->id.''];
                        }

                        $respuesta->save();
    
                    }
                }

                

                
                //dd($par->pivot_id);
                //dd('prueba',$par->pivot_id);
                
                //dd($par->pivot->id);
            }
        }
        return response()->json([
            'data' => $checkeo,
            'success' => true
        ], 200);
        //dd($request->all());
    }

    public function  subir_archivos(Request $request)
    {
        // dd('hola');
        $request->validate([
            //  'archivo'=>'required',
            'id_report' => 'required',
        ]);

        $id_report = $request->id_report;
        $hoy = date('Y-m-d H:i:s');
        // dd($request->archivo);
        if (($request->archivo != null) || ($request->archivo != "")) {
            foreach ($request->archivo as $photo) {
                $filename = $photo->store('public/archivos');
                $path = str_replace('public/', '/', $filename);
                $sql2 = New ticket_archivo();
                $sql2->ticket_id = $id_report;
                $sql2->path = $path;
                $sql2->save();

            }
            return response()
                ->json(["Success" => "True"]);

        } else {
            return response()
                ->json(["Success" => "False"]);
        }
    }

    public function bloques_horarios(){
        $ticket_horarios = TicketHorario::all();
        return response()->json(['data' => $ticket_horarios->toArray()], 200);
    }

    /**Agrega un comentario al ticket (usado en calendario)*/
    public function agregar_comentario(Request $request, $ticket_id){
        $inputs = $request->all();

        $comentario = TicketComentario::create([
            'usuarios_id' => Auth::user()->id,
            'comentario' => $inputs['comentario'],
            'tickets_id' => $ticket_id
        ]);

        $comentarios = TicketComentario::with(['usuario'])->where('tickets_id',$ticket_id)->orderBy('created_at')->get();
        return response()->json(['data' => $comentarios->toArray()], 200);
    }

    public function crear_actualizar_ticket_calendario(Request $request){
        $inputs = $request->all();
        $mensajes = [
            'fecha_visita.required'=>'La Fecha es obligatoria',
            'tecnico_id.required'=>'El Técnico es obligatorio',
            'ticket_horarios_id.required'=>'El Bloque Horario es Obligatorio',
            'comentario.required' => 'Debe proporcionar un comentario'

        ];
        $validator = Validator::make($request->all(), [
            'fecha_visita' => 'required',
            'tecnico_id' => 'required',
            'ticket_horarios_id' => 'required',
            'comentario' => 'required'

        ],$mensajes);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->all()
            ], 500);
        }
        $ticket = Ticket::find($inputs['id']);
        if($ticket){
            $ticket->fecha_visita = $inputs['fecha_visita'];
            $ticket->tecnico_id = $inputs['tecnico_id'];
            $ticket->ticket_horarios_id = $inputs['ticket_horarios_id'];
            $ticket->descripcion = $inputs['comentario'];
            $ticket->save();
        }else{
            $ticket = Ticket::create([
                'fecha_visita' => $inputs['fecha_visita'],
                'tecnico_id' => $inputs['tecnico_id'],
                'ticket_horarios_id' => $inputs['ticket_horarios_id'],
                'descripcion' => $inputs['comentario'],
                'usuarios_id' => Auth::user()->id,
                'ticket_calendario' => 1
            ]);
        }
        

        $ticket = Ticket::with(['clientes','servicios','ticket_estado','ticket_horario','tecnico','comentarios_tickets.usuario','ticket_ot','usuario'])->find($ticket->id);
        return response()->json([
            'data'=>$ticket
        ], 200);
    }

    public function dashboard(){

       $tickets = view_tickets::query()
        ->select('area', 'estado as estado_ticket', DB::raw('count(*) as cantidad'))
        ->groupBy('area', 'estado_ticket')
        ->get();

    // Inicializar las variables para almacenar las áreas y los tickets
    $areas = [];
    $estadoTickets = [];
    $matriz = [];

    // Variables para totales
    $totalTickets = 0;
    $totalCerrados = 0;
    $totalOtros = 0;

    // Organizar los datos
    foreach ($tickets as $ticket) {
        $area = $ticket->area;
        $estado_ticket = $ticket->estado_ticket;
        $cantidad = $ticket->cantidad;

        // Almacenar las áreas y estado_ticket únicos
        if (!in_array($area, $areas)) {
            $areas[] = $area;
        }
        if (!in_array($estado_ticket, $estadoTickets)) {
            $estadoTickets[] = $estado_ticket;
        }

        // Crear la matriz, indexando por estado_ticket y área
        $matriz[$estado_ticket][$area] = $cantidad;

        // Calcular los totales
        $totalTickets += $cantidad;

        if (strtolower($estado_ticket) == 'cerrado') {
            $totalCerrados += $cantidad;
        } else {
            $totalOtros += $cantidad;
        }
    }

    $tecnicos=User::query()->where('tipo_usuario','=','3')->where('estado','=','1')->get();

    // Pasar las áreas, estadoTickets, matriz y totales a la vista
    return view('tickets.dashboard2', compact('areas', 'estadoTickets', 'matriz', 'totalTickets', 'totalCerrados', 'totalOtros', 'tecnicos'));

    }

    // Controlador para obtener los datos filtrados por técnico mediante AJAX
public function obtenerDatosPorTecnico(Request $request)
{
    $tecnicoSeleccionado = $request->input('tecnico', '');

    // Consulta de tickets filtrada por técnico
    $tickets = view_tickets_ot_tecnico::query()
        ->select('mes', 'estado', 'cantidad')
        ->where('tecnico_id', $tecnicoSeleccionado)
        ->where('ano','2024')
        ->orderBy('mes')
        ->get();

           // dd($tickets);

    // Inicializar las variables para almacenar los estados y meses
    $meses = [];
    $estados = [];
    $matriz = [];

    // Organizar los datos
    foreach ($tickets as $ticket) {
        $mes = $ticket->mes;
        $estado = $ticket->estado;
        $cantidad = $ticket->cantidad;

        // Almacenar los meses y estados únicos
        if (!in_array($mes, $meses)) {
            $meses[] = $mes;
        }
        if (!in_array($estado, $estados)) {
            $estados[] = $estado;
        }

        // Crear la matriz, indexando por mes y estado
        $matriz[$mes][$estado] = $cantidad;
    }

    // Retornar los datos necesarios en formato JSON
    return response()->json([
        'mes' => $meses,
        'estado' => $estados,
        'matriz' => $matriz,
    ]);
}
}    


