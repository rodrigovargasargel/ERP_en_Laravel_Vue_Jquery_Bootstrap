<?php

namespace App\Http\Controllers;

use DataTables;
use Barryvdh\DomPDF\Facade as PDF;

use App\User;
use App\producto;
use App\Models\Cliente;
use App\Models\Ticket;
use App\Models\TicketOt;
use App\Models\MotivoCorreo;
use App\Models\TicketCierre;
use App\Models\TicketEstado;
use App\Models\TicketHorario;
use App\Models\TicketOtEquipo;
use App\Models\TicketOtDetalle;
use App\Models\TicketAuditoria;
use App\Models\TicketComentario;
use App\Models\TicketOtImagen;
use App\Models\ViewTicketsOts;
use App\factura;
use App\existencia;
use App\mantenedor_site;
use App\mantenedor_bodega;
use Illuminate\Support\Collection as RV_coleccion;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Mail\EmailAsignaTicket;
use App\Mail\EmailCierreOt;
use App\Mail\EmailCobroOt;
use Illuminate\Support\Facades\Mail;

use App\rpt_ots;

class TicketOtController extends Controller
{

    public function __construct()
    {
        $this->enviar_email = env('ENVIAR_EMAIL', true); 
    }
     /**
     * Display a listing of tickets.
     *
     * @return \Illuminate\Http\Response
     */
    public function tickets()
    {
        $data = Ticket::with(['ticket_estado'])->latest()->paginate(20);
        return view('ticket_ot.tickets',compact('data'))
            ->with('i', (request()->input('page', 1) - 1) * 20);
    }


    public function ver_factura($id)
    {
        $factura = factura::find($id);
        return redirect($factura->UrlPdfBsale);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $coleccion_detalle="";
       // if ((Auth::user()->tipo_usuario <= 2)){
        $bodegas = mantenedor_bodega::query()->where('principal', '>',1)->get(); // 2 = tecnico, 1=cliene 0 =pricipal 3 = rma y transicion
       // }  else {
       //     $bodegas = mantenedor_bodega::query()->where('personal_id', Auth::user()->id)->where('principal','!=','3')->get();
       // }
        $cliente = Cliente::query()->orderBy('nombre','asc')->get();
        //dd($cliente);
            //*** CARGA INVENTARIOS ***** //
        if (isset($bodegas[0]->id)) {
            $consulta = existencia::with('producto')->where("bodega_id","=",$bodegas[0]->id)->orderBy('id','desc')->get();
        } else {
            $consulta = existencia::with('producto')->where("bodega_id","=",NULL)->orderBy('id','desc')->get();
        }
        //dd($consulta->count());
        if($consulta->count() > 0 ) {
            for($i=0; $i < $consulta->count(); $i++)
            {
                $producto = collect($consulta[$i]->producto);
                $tipo = collect($consulta[$i]->producto->tipo_producto);
                $marca = collect($consulta[$i]->producto->marca);
                $modelo = collect($consulta[$i]->producto->modelo);
                //  $mac=collect($consulta[$i]->producto->detalle_mac);
                $coleccion_detalle = RV_coleccion::make($consulta, $producto,  $tipo, $marca, $modelo);
            }
        } else {
            $coleccion_detalle='No hay Productos en esta bodega';
        }
        // 0 = central, 1=cliente 3 = rma y transicion, 2 = tecnico
        $bodegas2 = mantenedor_bodega::query()->where('principal','=','3')->get();
        $estaciones = mantenedor_site::query()->get();

        /*if (Auth::user()->tipo_usuario == 3){
            $tecnico = Auth::user()->id;
            $id_ticks = Ticket::select('id')->where('tecnico_id', $tecnico)->pluck('id')->toArray();
            */  
            /*$data = TicketOt::with(['ticket_ot_detalle', 'ticket_ot_equipo'])
                        ->whereIn('ticket_id', $id_ticks)
                        ->latest('ticket_ot.created_at')->paginate(50);*/
        /*    $data = ViewTicketsOts::whereIn('ticket_id', $id_ticks)->get();

        } else {*/
            /*$data = TicketOt::with(['ticket_ot_detalle', 'ticket_ot_equipo'])->latest()->paginate(200);*/
        /*    $data = ViewTicketsOts::latest('created_at')->get();
        }
        $ids_tks = $data->pluck('id')->toArray();
        $ticket_img = TicketOtImagen::select('ticket_ot_id','tipo_imagen')
                        ->whereIn('ticket_ot_id', $ids_tks)->get();*/

        return view('ticket_ot.index',['bodega_origen' => $bodegas,'bodega_destino' => $bodegas2,  //'data' => $data,, 'ticket_img' => $ticket_img
            'existencias' => $coleccion_detalle, 'clientes' => $cliente, 'estaciones' => $estaciones]);
    }


    public function dataOts()
    {
        $nivel_usr = @Auth::user()->nivel;
        $area_usr = @Auth::user()->area_id;

        if (Auth::user()->tipo_usuario == 3){
            $tecnico = Auth::user()->id;
            $id_ticks = Ticket::select('id')->where('tecnico_id', $tecnico)->pluck('id')->toArray();
            $data = ViewTicketsOts::whereIn('ticket_id', $id_ticks)->orderByDesc('created_at')->get();
        } else {
            $data = ViewTicketsOts::orderByDesc('created_at')->get();
        }

        return DataTables::of($data)
            ->editColumn('ticket_id', function ($t) {
                return $t->ticket_id.' <a class="fa fa-eye" href="'.route('ots.show', $t->id).'" target=”_blank” title="VER"></a>';
            })
            ->editColumn('detalles', function ($d) {
                return ' <i class="detalle fa fa-eye" tkt="'.$d->ticket_id.'" attr="'.$d->id.'"> '.$d->detalles. '</i> ';
            })
            ->editColumn('Conexion', function ($x) {
                if (($x->Conexion == "") || ($x->Conexion == NULL)) {
                    return $x->Codigo;
                } else {
                    return $x->Conexion;
                }
            })
            ->editColumn('cobrable', function ($c) use($nivel_usr, $area_usr){
                $to_ret = '<span class="ladda-button"></span>';
                if($c->notificado === 1){
                    $to_ret = '<span class="badge badge-info"> notificado</span>';
                    $to_ret .= '<span><small> <a href="'.url("/ots_ver_factura",$c->nro_documento).'" title="ver documento" target="_blank"><i class="fa fa-file-pdf-o"></i>'.@$c->NumeroDocumento.'</a></small></span>';
                    $to_ret .= '<br><span class="badge badge-info"> '. $c->valor.'</span> ';
                    return $to_ret;
                } else if($c->facturado === 1){
                    if (($area_usr == 7) || ($area_usr == 8))  {
                        if(($c->nro_documento != NULL) && ($c->nro_documento != '')){
                            $to_ret .= '<a href="#"  title="Enviar Documento al Cliente"  onclick="enviar_documento('.$c->nro_documento.')" class="badge badge-success" > <i class="fa fa-send-o"></i></a>'. ' N°' .@$c->NumeroDocumento;
                        }else{
                            $to_ret .= '<select onchange="change_facturado('.$c->id.')" name="facturado" id="facturado_'.$c->id.'" class="form-control facturado">';
                            $to_ret .= ' <option value="0" > no facturado </option>';
                            $to_ret .= ' <option value="1" selected> facturado </option></select>';
                        }
                        $to_ret .= '<br><span class="badge badge-info"> '. $c->valor .'</span> ';
                    } else {
                        $to_ret = '<span class="badge badge-info"> facturado </span> ';
                        $to_ret .= '<br><span class="badge badge-info"> '. $c->valor .'</span> ';
                    }
                    return $to_ret;
                } else if($c->cobrable === 1){
                    if (($c->valor > 0) && (($area_usr == 7) || ($area_usr == 8)))  {
                        $to_ret .= '<select onchange="change_facturado('.$c->id.')" name="facturado" id="facturado_'.$c->id.'" class="form-control facturado">';
                        $to_ret .= ' <option value="0" selected> no facturado </option>';
                        $to_ret .= ' <option value="1"> facturado </option></select>';
                    }
                    if ($nivel_usr == 2) {
                        $to_ret .= '<select onchange="change_cobrar('.$c->id.')" name="cobrable" id="cobrar_'.$c->id.'" class="form-control cobrable">';
                        $to_ret .= ' <option value="0" > no cobrar </option>';
                        $to_ret .= ' <option value="1" selected> cobrable </option></select>';
                        $to_ret .= '<br><span class="badge badge-success"> '. $c->valor .'</span> ';
                    } elseif ($nivel_usr == 3) {
                        //$to_ret .= ' <span class="badge badge-success"> cobrable </span> ';
                        $to_ret .= '<select onchange="change_cobrar('.$c->id.')" name="cobrable" id="cobrar_'.$c->id.'" class="form-control cobrable">';
                        $to_ret .= ' <option value="0" > no cobrar </option>';
                        $to_ret .= ' <option value="1" selected> cobrable </option></select>';
                        $to_ret .= '<br> <input id="valor_'.$c->id.'" type="text" name="valor_cobro" class="form-control" onchange="valor_cobro('.$c->id.')" value="'.$c->valor.'">';
                    } else {
                        $to_ret .= ' <span class="badge badge-success">cobrable</span> ';
                        $to_ret .= '<br><span class="badge badge-success"> '. $c->valor .'</span> ';
                    }
                    return $to_ret;

                } else {
                    if (($nivel_usr == 2) || ($nivel_usr == 3)) {
                        $to_ret .= '<select onchange="change_cobrar('.$c->id.')" name="cobrable" id="cobrar_'.$c->id.'" class="form-control cobrable">';
                        $to_ret .= ' <option value="0" selected > no cobrar </option>';
                        $to_ret .= ' <option value="1" > cobrable </option></select>';
                        $to_ret .= '<br><span class="badge badge-success"> '. $c->valor .'</span> ';
                    } else {
                        $to_ret = '<span class="badge badge-success"> no cobrar</span> ';
                    }

                    return $to_ret;
                }
            })
            ->editColumn('equipos', function ($e) {
                return ' <i class="equipos fa fa-eye" tkt="'.$e->ticket_id.'" attr="'.$e->id.'"> '. $e->equipos .'</i> |
                <span class="btn-xs fa fa-forward text-info" ot="'.$e->id.'" tkt="'.$e->ticket_id.'" 
                tecnico="'.$e->tecnico_id.'" cliente="'.$e->cliente_id.'" serv="'.$e->servicios_id.'" title="Entrega de Equipos"></span>';
            })
            ->addColumn('opciones', function ($a)  {
                $to_return = "";
                $lat_serv  = $a->Latitud;
                $long_serv = $a->Longitud;
                $lat_fact  = $a->latitud2;
                $long_fact = $a->longitud2;
                if (($lat_serv != null) && ($lat_serv != ''))
                    $to_return .= '<a class="btn-sm fa fa-globe"  href="https://www.google.es/maps?q='.$lat_serv.','.$long_serv.'" target=”_blank” title=" VER COORDENADAS"></a>';
                elseif (($lat_fact != null) && ($lat_fact != ''))
                    $to_return .= '<a class="btn-sm fa fa-globe" href="https://www.google.es/maps?q='.$lat_fact.','.$lat_fact.'" target=”_blank” title="VER COORDENADAS"></a>';

                $to_return .= '<a href="#" onclick="cargarComentarios(\''.$a->ticket_id.'\', \''.$a->crea.'\', \''.$a->cliente.
                    '\', \''.$a->area.'\')"><i class="fa fa-comment   text-danger" title="Comentarios"></i>  </a>';
                if ($a->estado_id < 8)
                    $to_return .= '<a class="btn-sm fa fa-edit" href="'.route('ots.edit', $a->ticket_id).'" title="EDITAR"></a>';
                if ($a->estado_id != 8)
                    $to_return .= '<a class="btn-sm fa fa-cog cierre'.$a->id.'" attr="'.$a->ticket_id.'" ot="'.$a->id.'" estado="'.$a->estado_id.'" title="CERRAR OT"></a>';
                if ($a->estado_id > 3){
                    $to_return .= '<a class="btn-sm fa fa-cloud-upload upload-foto upload'.$a->id.'" attr="'.$a->ticket_id.'" imgs="'.$a->tipo_imagen.'" ot="'.$a->id.'" estado="'.$a->estado_id.'" title="SUBIR FOTO"></a>';
                }
                if($a->imagenes > 0)
                    $to_return .= '<a class="btn-sm fa fa-file-image-o images" href="'.route('ots.imagenes', $a->id).'" target=”_blank”  title="IMAGENES OT"></a>';
                else
                    $to_return .= '<a class="btn-sm fa fa-file-image-o images hidden image'.$a->id.'" href="'.route('ots.imagenes', $a->id).'" target=”_blank”  title="IMAGENES OT"></a>';
                
                // aca poner los estados y nivel o area que pueden generar guías ...
                if(($a->ot_gd == NULL) || ($a->ot_gd == '')){
                    $to_return .= '<a class="btn-sm fa fa-truck" href="'.route('guia.guia_desde_ot', $a->id).'" title="GENERAR GUIA DE DESPACHO"></a>';
                } else {
                    $to_return .= '<a class="btn-sm fa fa-file" href="'.route('guia.guia_desde_ot', $a->id).'" title="VER GUIA DE DESPACHO"></a>'; //mostrar_guia_ot
                }

                    return $to_return;
            })
            ->rawColumns(['ticket_id', 'detalles','equipos','cobrable','opciones'])->make(true);
        
    }


    public function create_from_ticket($id)
    {
        $ticket = Ticket::find($id);
        $ticket->longitud = @$ticket->servicios->Longitud;
        $ticket->latitud = @$ticket->servicios->Latitud;
        $estados = TicketEstado::select('id', 'nombre')->where('es_ot', 1)->where('nombre', 'Creado')->orderBy('nombre')->get();
        $tecnicos = User::select('id', 'nombre')->where('tipo_usuario', 3)->where('estado','1')->orderBy('nombre')->get();

        $trabajos_ot = TicketOtDetalle::select('nombre')->distinct()->orderBy('nombre')->get();
        $equipos = producto::with(['modelo', 'marca'])->select('id', 'mantenedor_marca_id', 'mantenedor_modelo_id', 'codigo_barra', 'descripcion')->get();

        $horarios = TicketHorario::select('id', 'hora_desde', 'hora_hasta')->get();
        return view('ticket_ot.create', compact('ticket', 'estados', 'equipos', 'tecnicos', 'trabajos_ot', 'horarios'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate([
            'ticket_id' => 'required',
            'fecha_visita' => 'required',
            'tecnico' => 'required',
            'nombre' => 'required',
            'equipo' => 'required',
            'cantidad' => 'required',
        ]);

        //valido que haya al menos 1 trabajo y 1 equipo
        $token1 = false;
        foreach ($request->nombre as $value) {    ///****  VALIDO QUE HAYAN TRABAJOS
            if (($value != null) && (trim($value) != "")) {
                 $token1 = true;
            }
        }
        $token2 = false;
        for ($i = 0; $i < 15 ; $i++) {     ///****  VALIDO QUE HAYAN EQUIPOS
            if (($request->equipo[$i] != null) && (trim($request->equipo[$i] ) != "") && 
               ($request->cantidad[$i] != null) && (trim($request->cantidad[$i] ) != "")) {
                 $token2 = true;
            }
        }                           ///****  SI NO HAY ALGUNO DEVUELVO ERRORES
        if (!$token1) request()->validate(['trabajos' => 'required']);
        //if (!$token2) request()->validate(['equipos_a_utilizar' => 'required']);

            ///****  GRABO EL NOMBRE
        $estado = 1;
        if (isset($request->tecnico) && ($request->tecnico != null)){
            $estado = 2;
            if (isset($request->fecha_visita)){
                $estado = 3;
            }
        }

        $new_ot = TicketOt::create([   'ticket_id' => $request->ticket_id,
                                       'usuario_id' => Auth::user()->id,
                                       'estado_id' => $estado,
                                       'descripcion' => $request->descripcion,
                                       'instruccion_especial'=>$request->instruccion_especial, ]);

        TicketComentario::create([  'usuarios_id' => Auth::user()->id,
                                    'comentario' => $request->descripcion,
                                    'fecha'     => date('Y-m-d H:i:s'),
                                    'tickets_id' => $request->ticket_id
                                ]);

        $trabajos = $this->grabarTrabajos($request, $new_ot);

        $equipos = $this->grabarEquipos($request, $new_ot);

        TicketAuditoria::grabaAuditoria( 1, $request->ticket_id, "Creación OT ".$request->ticket_id." con ".$trabajos." trabajos y ".$equipos." equipos." );
        //reviso si hay q actualizar el ticket
        $tokencito = false;
        $ticket = Ticket::find($request->ticket_id);
        if ($ticket->estado_id < $estado) {
            $ticket->estado_id = $estado; $tokencito = true;
        }        
        if ($ticket->tecnico_id != $request->tecnico ) {
            $ticket->tecnico_id = $request->tecnico; $tokencito = true;
        }
        if ($ticket->fecha_visita != $request->fecha_visita ) {
            $ticket->fecha_visita = $request->fecha_visita; $tokencito = true;
        }
        if ($ticket->ticket_horarios_id != $request->ticket_horarios_id ) {
            $ticket->ticket_horarios_id = $request->ticket_horarios_id; $tokencito = true;
        }
        if ($tokencito) $ticket->save();

        $msge_email = 'OT registrada correctamente.';
        
        if (isset($ticket->tecnico_id) && $this->enviar_email){
            $cc_user = User::select('email')->where('id', Auth::user()->id)->first();
            $cc = 'rvargas@teledata.cl';  // dejar email de envío si no hay email del que está logueado
            if (isset($cc_user->email)) $cc = $cc_user->email;

            $usuarios = User::select('email')->where('id', $ticket->tecnico_id)->get();
            Mail::to($usuarios)
            ->cc($cc)

            ->send(new EmailAsignaTicket($ticket, 2));
            if (Mail::failures()) {
                $msge_email = " OT registrada correctamente, pero hubo error al enviar emails a persona asignada en OT... ";
            } else {
                $emilio = $usuarios->first();
                $msge_email = 'OT registrada correctamente. E-mail enviado a '.$emilio->email;
            }
        }

        return redirect()->route('ots.index')->with('success', $msge_email);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = TicketOt::where('id', $id)->first();
        $ot_detalle = TicketOtDetalle::where('ticket_ot_id', $id)->get();
        $ot_equipos = TicketOtEquipo::where('ticket_ot_id', $id)->get();

        $pdf = PDF::loadView('ticket_ot.pdf_ot', compact('data', 'ot_detalle', 'ot_equipos' ));

        return $pdf->stream();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = TicketOt::where('ticket_id', $id)->first();
        $ticket = Ticket::find($id);
        $ticket->longitud = @$ticket->servicios->Longitud;
        $ticket->latitud = @$ticket->servicios->Latitud;
        $estados = TicketEstado::select('id', 'nombre')->where('es_ot', 1)->orderBy('id')->get();
        $equipos = producto::with(['modelo', 'marca'])->select('id','codigo_barra','descripcion', 'mantenedor_marca_id', 'mantenedor_modelo_id')->get();
        $tecnicos = User::select('id', 'nombre')->where('tipo_usuario', 3)->where('estado',1)->orderBy('nombre')->get();
        $trabajos_ot = TicketOtDetalle::select('nombre')->distinct()->orderBy('nombre')->get();
        $ot_detalle = TicketOtDetalle::where('ticket_ot_id', $data->id)->get();
        $ot_equipos = TicketOtEquipo::where('ticket_ot_id', $data->id)->get();
        $horarios = TicketHorario::select('id', 'hora_desde', 'hora_hasta')->get();

        return view('ticket_ot.edit', compact('data', 'ticket', 'estados', 'equipos', 'tecnicos', 'trabajos_ot', 'ot_detalle', 'ot_equipos', 'horarios'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TicketOt $ot)
    {
        request()->validate([
            'ticket_id' => 'required',
            'fecha_visita' => 'required',
            'tecnico' => 'required',
            'nombre' => 'required',
            'equipo' => 'required',
            'cantidad' => 'required',
            'descripcion' => 'required',  
            'comentario'=>'required'          
        ]);

        //valido que haya al menos 1 trabajo y 1 equipo
        $token1 = false;
        foreach ($request->nombre as $value) {    ///****  VALIDO QUE HAYAN TRABAJOS
            if (($value != null) && (trim($value) != "")) {
                $token1 = true;
            }
        }
        $token2 = false;
        for ($i = 0; $i < 15 ; $i++) {     ///****  VALIDO QUE HAYAN EQUIPOS
            if (isset($request->equipo[$i])) {
                if (($request->equipo[$i] != null) && (trim($request->equipo[$i] ) != "") &&
                   ($request->cantidad[$i] != null) && (trim($request->cantidad[$i] ) != "")) {
                    $token2 = true;
                }
            }
        }                           ///****  SI NO HAY ALGUNO DEVUELVO ERRORES
        if (!$token1) request()->validate(['trabajos' => 'required']);
        //if (!$token2) request()->validate(['equipos_a_utilizar' => 'required']);

        if ( isset($request->descripcion) && ($request->descripcion != "") && ($request->descripcion != $ot->descripcion) ) {
            TicketComentario::create([  'usuarios_id' => Auth::user()->id,
                                        'comentario' => $ot->descripcion,
                                        'fecha'     => date('Y-m-d H:i:s'),
                                        'tickets_id' => $ot->ticket_id
                                    ]);
        }

            ///****  GRABO EL NOMBRE
        $estado = 1; // si tiene técnico y fecha reviso que se actualice el estado
        if (isset($request->tecnico) && ($request->tecnico != null)){
            $estado = 2;
            if (isset($request->fecha_visita)){
                $estado = 3;
            }
        }
        if  ($request->estado_id > $estado)  {
            $estado = $request->estado_id;
        }
        $upd_ot = TicketOt::find($ot->id)->update([   'usuario_id' => Auth::user()->id,
                                                       'estado_id' => $estado,
                                                       'descripcion' => $request->descripcion, 
                                                       
                                                       'instruccion_especial'=>$request->instruccion_especial,
                                                      
                                                   ]);

        //reviso si hay q actualizar el ticket
        $tokencito = false;
        $ticket = Ticket::find($ot->ticket_id);
        if ($ticket->estado_id < $estado) {
            $ticket->estado_id = $estado; $tokencito = true;
        }
        if ($ticket->tecnico_id != $request->tecnico ) {
            $ticket->tecnico_id = $request->tecnico; $tokencito = true;
        }
        if ($ticket->fecha_visita != $request->fecha_visita ) {
            $ticket->fecha_visita = $request->fecha_visita; $tokencito = true;
        }
        if ($ticket->ticket_horarios_id != $request->ticket_horarios_id ) {
            $ticket->ticket_horarios_id = $request->ticket_horarios_id; $tokencito = true;
        }
        if ($tokencito) $ticket->save();

        $trabajos = $this->grabarTrabajos($request, $ot);

        $equipos = $this->grabarEquipos($request, $ot);

        if (isset($request->comentario) &&  ($request->comentario != "") ) {
            TicketComentario::create([  'usuarios_id' => Auth::user()->id,
                                        'comentario' => $request->comentario,
                                        'fecha'     => date('Y-m-d H:i:s'),
                                        'tickets_id' => $ot->ticket_id
                                    ]);
        }



        //auditoría
        $upd_ot = TicketOt::find($ot->id);
        TicketAuditoria::grabaAuditoria( 2, $request->ticket_id, "Modificada OT ".$request->ticket_id." estado:".$upd_ot->ticket_estado->nombre." con ".$trabajos." trabajos creados o modificados y ".$equipos." equipos creados o modificados. Técnico:".$upd_ot->tickets->tecnico->nombre.". Fecha visita:".$upd_ot->tickets->fecha_visita.". Instruccion Especial:".$request->instruccion_especial  );

        return redirect()->route('ots.index')->with('success','OT actualizada correctamente.');
    }


    public function cierre_ot(Request $request, TicketOt $ot)
    {
        request()->validate([
            'fecha_salida' => 'required',
            'hora_salida' => 'required',
            'fecha_llegada' => 'required',
            'hora_llegada' => 'required',
            'observaciones' => 'required',
            'ticket_id' => 'required',
        ]);
        //logica de cerrar ot y ticket
        
        $user_cierre = User::find(Auth::user()->id);

        $cierre = TicketCierre::where('ticket_id', $request->ticket_id)->first();
        if ( !isset($cierre->id) )
            $cierre = new TicketCierre;
        $cierre->ticket_id = $request->ticket_id;
        $cierre->fecha_salida = $request->fecha_salida;
        $cierre->hora_salida = $request->hora_salida;
        $cierre->fecha_llegada = $request->fecha_llegada;
        $cierre->hora_llegada = $request->hora_llegada;
        $cierre->fase = $request->fase;
        $cierre->neutro = $request->neutro;
        $cierre->tierra = $request->tierra;
        $cierre->observaciones = $request->observaciones;
        $cierre->usuario_id = $user_cierre->id;
        $cierre->save();

        $estadito = "Cerrado";
        // TICKET EJECUTADO   (si no se ha cerrado)
        $ticket = Ticket::find( $request->ticket_id );
        //if ($ticket->estado_id != 8) {
            $ticket->update([ 'estado_id' => 8]);
            $la_ot = TicketOt::where('ticket_id',$request->ticket_id)->first();
            $la_ot->update([ 'estado_id' => 8]);
            //$estadito = "Ejecutado";
        //}
        



        //GRABAR EL COMENTARIO
        TicketComentario::create([  'usuarios_id' => $user_cierre->id,
                                    'comentario' => $request->observaciones,
                                    'fecha'     => date('Y-m-d H:i:s'),
                                    'tickets_id' => $request->ticket_id
                                ]);

        // SUBIR LOS FILES
        $form = $request->all();
        $no_permitidos = 0 ;
       /* foreach(TicketOtImagen::tipoImagenLista() as $key => $tipo){
            if (isset($form['archivos'.$key])) {
                foreach ($form['archivos'.$key] as $file) {
                    $extension = $file->extension();
                    $permitidas = ['jpeg', 'jpg', 'png', 'pdf'];
                    if ( in_array($extension, $permitidas) ) {
                        $filename = $file->store('public/ots-images');
                        $path = str_replace('public/', '/', $filename);
                        TicketOtImagen::create([
                            'ticket_ot_id' => $form['ot_id'],
                            'tipo_imagen' => $key,
                            'usuarios_id' => $user_cierre->id,
                            'path' => $path,
                            'extension' => $file->extension(),
                            'nombre' => $file->getClientOriginalName(),
                            'observaciones' => null
                        ]);
                    } else { 
                        // EXTENSION NO PERMITIDA
                        $no_permitidos ++;
                    }
                }
            }
        }  */

        $msge['estado']  = "OK";
        $msge['msge']  = " OT y Ticket en estado ".$estadito;

        //envio de email por cierre    ///  finalmente aqui aun no se cerrará
        $emilios = MotivoCorreo::with('correo_usuarios.usuarios')->where('nombre', 'cierre-ticket')->first();

        
        if ( isset($emilios->correo_usuarios) && $this->enviar_email ){  //&& $enviar_email 
            $users_ids = $emilios->correo_usuarios->pluck('usuarios_id')->toArray();
            $cc = 'teledatadte@teledata.cl';
            if (strlen($user_cierre->email) > 5 ) {
                $cc = $user_cierre->email;
            }
            $usuarios = User::select('email')->whereIn('id', $users_ids)->get();
            Mail::to($usuarios)->cc($cc)->send(new EmailCierreOt($ticket, 2));
            if (Mail::failures()) {
                $msge['msge'] = " OT y Ticket en estado ".$estadito.", pero hubo error al enviar emails ... ";
            } else {
                $msge['msge'] = " OT y Ticket en estado ".$estadito.". Se envió correo a: ".$usuarios->implode('email', ', ');
            }
        }
        TicketAuditoria::grabaAuditoria( 2, $request->ticket_id, "OT y Ticket Nro. ".$ticket->id ." en estado ".$estadito );
        return json_encode($msge);
    }


    public function cerrar_ot(Request $request, TicketOt $ot)
    {
        request()->validate([
            'obs_cierre_ot' => 'required',
            'ot_id' => 'required',
            'ticket_id' => 'required',
        ]);
        //logica de cerrar ot y ticket
        
        $user_cierre = User::find(Auth::user()->id);

        $cierre = TicketCierre::where('ticket_id', $request->ticket_id)->first();
        if ( isset($cierre->id) ){
            // CIERRE DEL TICKET
            $ticket = Ticket::find( $request->ticket_id )->update([ 'estado_id' => 8]);
            $ticket = Ticket::find( $request->ticket_id );
            // CIERRE DE LA OT
            $la_ot = TicketOt::where('ticket_id',$request->ticket_id)->first()->update([ 'estado_id' => 8]);
            //GRABAR EL COMENTARIO
            TicketComentario::create([  'usuarios_id' => $user_cierre->id,
                                        'comentario' => $request->obs_cierre_ot,
                                        'fecha'     => date('Y-m-d H:i:s'),
                                        'tickets_id' => $request->ticket_id
                                    ]);

            //envio de email por cierre
            $emilios = MotivoCorreo::with('correo_usuarios.usuarios')->where('nombre', 'cierre-ticket')->first();

            $msge['estado']  = "OK";
            $msge['msge']  = " Se cerró OT y Ticket. No se envió correo de aviso de cierre. ";
            /*if ( isset($emilios->correo_usuarios) && $this->enviar_email ){  //&& $enviar_email 
                $users_ids = $emilios->correo_usuarios->pluck('usuarios_id')->toArray();
                $cc = 'teledatadte@teledata.cl';
                if (strlen($user_cierre->email) > 5 ) {
                    $cc = $user_cierre->email;
                }
                $usuarios = User::select('email')->whereIn('id', $users_ids)->get();
                Mail::to($usuarios)->cc($cc)->send(new EmailCierreOt($ticket, 2));
                if (Mail::failures()) {
                    $msge['msge'] = " se cerró OT y Ticket, pero hubo error al enviar emails ... ";
                } else {
                    $msge['msge'] = " se cerró OT y Ticket. Se envió correo a: ".$usuarios->implode('email', ', ');
                }
            }*/
            TicketAuditoria::grabaAuditoria( 2, $request->ticket_id, "Cierre OT y Ticket nro. ".$ticket->id );
        }else {
            $msge['estado']  = "OK";
            $msge['msge']  = " Ticket aún no se ha Ejecutado, ( no se puede cerrar ) ";
        }

        
        return json_encode($msge);
    }


    public function grabarTrabajos($request, $ot){
        $trabajos = 0;
        for ($i = 0; $i < 10 ; $i++) {      ///****  GRABO LOS TRABAJOS
            if (isset($request->nombre[$i])){
                if ( !is_null($request->nombre[$i]) && (trim($request->nombre[$i]) != "") ) {
                    if ( isset($request->ot_detalle[$i]) ) {
                        $det = TicketOtDetalle::find($request->ot_detalle[$i])
                                ->update([      'nombre' => $request->nombre[$i],
                                            'usuario_id' => Auth::user()->id ]);
                    } else {
                        $det = TicketOtDetalle::create([  'ticket_ot_id' => $ot->id,
                                                                'nombre' => $request->nombre[$i],
                                                            'usuario_id' => Auth::user()->id
                                                           ]);
                    }
                    $trabajos++;
                } else { // si no hay datos, pero antes habia, los elimino
                    if ( isset($request->ot_detalle[$i]) ) { 
                        $eq = TicketOtDetalle::find($request->ot_detalle[$i])->delete();
                    }
                }
            }
        }
        return $trabajos;
    }

    public function grabarEquipos($request, $ot){
        $equipos = 0;
        for ($i = 0; $i < 15 ; $i++) {
            ///****  GRABO LOS EQUIPOS
            if (isset($request->equipo[$i])){
                if ( !is_null($request->equipo[$i]) && (trim($request->equipo[$i] ) != "") &&
                   !is_null($request->cantidad[$i]) && (trim($request->cantidad[$i] ) != "")) {
                    if ( isset($request->ot_equipos[$i]) ) {
                        $eq = TicketOtEquipo::find($request->ot_equipos[$i])
                                    ->update([   'equipo_id' => $request->equipo[$i],
                                                  'cantidad' => $request->cantidad[$i],
                                                'usuario_id' => Auth::user()->id ]);
                    } else {
                        $eq = TicketOtEquipo::create([ 'ticket_ot_id' => $ot->id,
                                                       'equipo_id'    => $request->equipo[$i],
                                                       'cantidad'     => $request->cantidad[$i],
                                                       'usuario_id'   => Auth::user()->id
                                                    ]);
                    }
                    $equipos++;
                } else { // si no hay datos, pero antes habia, los elimino
                    if ( isset($request->ot_equipos[$i]) ) {
                        $eq = TicketOtEquipo::find($request->ot_equipos[$i])->delete();
                    }
                }
            }
        }
        return $equipos;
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

    public function elimina_trabajo(Request $request){
        $status = TicketOtDetalle::destroy($request->id);
        return response()->json(["success" => $status]);
    }

    public function elimina_equipo(Request $request){
        $status = TicketOtEquipo::destroy($request->id);
        return response()->json(["success" => $status]);
    }

    public function trabajos($id)
    {
        $trabajos = TicketOtDetalle::select('nombre', 'estado')->where('ticket_ot_id', $id)->orderBy('nombre')->get();
        return DataTables::of($trabajos)->editColumn('estado', function ($t) {
                        if ($t->estado == 1) {
                            return "Completado";
                        } else {
                            return "Pendiente";
                        }
            })->make(true);
    }

    public function equipos($id)
    {
        $equipos = TicketOtEquipo::select('id', 'equipo_id', 'cantidad', 'entregado')->where('ticket_ot_id', $id)->get();
        return DataTables::of($equipos)
                    ->editColumn('equipo_id', function ($t) {
                        return @$t->equipos->marca->nombre." " .@$t->equipos->modelo->nombre;
                })->editColumn('entregado', function ($t) {
                    if ($t->entregado == 1) {
                        return '<input class="toggle-check chk-entregar" type="checkbox" checked data-toggle="toggle" data-on="Entregado" data-off="Pendiente" data-onstyle="success" data-offstyle="danger" onchange="check_entrega(this)" attr="'.$t->id.'">';
                    } else {
                        return '<input class="toggle-check chk-entregar" type="checkbox" data-toggle="toggle" data-on="Entregado" data-off="Pendiente" data-onstyle="success" data-offstyle="danger" onchange="check_entrega(this)" attr="'.$t->id.'">';
                    }
                })->rawColumns(['entregado'])->make(true);
    }

    public function check_equipos(Request $request)
    {
        if (isset($request->id) && isset($request->statuss) && is_numeric($request->id) &&
            (($request->statuss == 1) || ($request->statuss == 0))  ) {
            TicketOtEquipo::where('id', $request->id)->update(['entregado' => $request->statuss]);
            return response()->json([ 'success' => true, 'mensaje' => "Actualizada entrega de equipo" ], 200);
        }
        return response()->json([ 'success' => false, 'mensaje' => "No se recibieron datos correctos" ], 200);
    }

    public function comentarios($id)
    {
        $comentarios = TicketComentario::with('usuario')->select( 'usuarios_id', 'comentario', 'fecha')->where('tickets_id', $id);
        $comentarios = TicketAuditoria::selectRaw("'Sistema' AS usuarios_id, comentario, created_at AS fecha")->where('tickets_id', $id)->union($comentarios)->orderBy('fecha')->get();
        //dd($comentarios);
        return DataTables::of($comentarios)->editColumn('fecha', function ($t) {
                        return @date("Y-m-d H:i", @strtotime($t->fecha));
                })->editColumn('usuarios_id', function ($t) {
                    if ($t->usuarios_id != 'Sistema') {
                        return @$t->usuario->nombre. " (" . @$t->usuario->area->nombre . ")";
                    } else {
                        return 'Sistema';
                    }
                        
                })->make(true);
    }


    public function imagenes_ot(TicketOt $ot)
    {
        $imagenes = TicketOtImagen::select('id','nombre','tipo_imagen', 'path', 'extension', 'nombre')->where('ticket_ot_id', $ot->id)->get();
        $ticket = Ticket::find($ot->ticket_id);
        return view('ticket_ot.modal_imagenes', compact('imagenes', 'ot', 'ticket'));
    }

    public function imagenes_ot_del($id)
    {
        if(TicketOtImagen::where('id',$id)->delete()){
            $mensaje="Se ha eliminado la imagen exitosamente.";
            $success=true;
        }
        else{

            $mensaje="Error al intentar eliminar la imagen!";
            $success=false;

        };

        return response()
            ->json(["Success"=>$success, "msg"=>$mensaje]);
    }

    public function datos_cierre(Ticket $ticket){

        $cierre = TicketCierre::where("ticket_id", $ticket->id)->first();

        if(isset($cierre->id)) {
            return response()
                ->json(["success" => true, 'datos' => $cierre]);
        } else {
            $cierre = 'No hay datos de cierre para esta OT';
            return response()
                ->json(["success" => false, 'datos' => $cierre]);
        }
    }

    public function subir_fotos(Request $request){  // RV: metodo corresponde a la subida de fotos de OT
         //dd('hola');
        //dd($request->);
        $msg = "";
        $cont = 0;
        if (($request->arr_fotos != null) || ($request->arr_fotos != "")) {
            foreach ($request->arr_fotos as $photo) {
                //dd($photo);
                $extension = $photo->extension();
                $filename = $photo->store('public/archivos');
                
                $path = str_replace('public/', '/', $filename);

                //  TODO traer todos los campos del insert desde el front

                TicketOtImagen::create([
                        'ticket_ot_id' =>$request->num_ot,
                        'tipo_imagen' => $request->id_tipo,
                        'usuarios_id' => @Auth::user()->id,
                        'path' => $path,
                        'extension' => $extension,
                        'nombre' => '0',
                        'observaciones' => null
                    ]);
                $cont++;
            }

            $msg = "OK ".$cont." Imagen(es) Guardada(s)";

        } else {
            $msg = "ERROR, no hay imagenes";
            return response()->json([ 'success' => true, 'mensaje' => $msg ], 400);
        }

        return response()->json([ 'success' => true, 'mensaje' => $msg ], 200);
    }

    public function grabar_valor(Request $request)
    {
        request()->validate([
            'id_ot' => 'required',
            'valor' => 'required',
        ]);
        
        $user_actual = User::find(Auth::user()->id);
        $la_ot = TicketOt::where('id', $request->id_ot)->first();
        if ( isset($la_ot->id) ){
            // GRABA VALORIZADO
            $la_ot->valor = $request->valor ;
            $la_ot->save();
            //GRABAR EL COMENTARIO
            TicketComentario::create([  'usuarios_id' => Auth::user()->id,
                                        'comentario'  => ' Orden de Trabajo '. $la_ot->ticket_id. ' valorizada en ' . $request->valor,
                                        'fecha'       => date('Y-m-d H:i:s'),
                                        'tickets_id'  => $la_ot->ticket_id
                                    ]);
            TicketAuditoria::grabaAuditoria( 2, $la_ot->ticket_id, "OT valorizada por ".$user_actual->nombre );
            $msge['estado']  = "OK";
            $msge['msge']  = " Se grabó valorizado. ";
            //envio de email para areas 7 y 8
            $usuarios = User::select('email')->whereRaw('((area_id = 7) OR (area_id = 8))')->get();
            if ( ($usuarios != null) && $this->enviar_email ){  //&& $enviar_email 
                $cc = 'teledatadte@teledata.cl';
                if (strlen($user_actual->email) > 5 ) {
                    $cc = $user_actual->email;
                }
                $ticket = Ticket::find($la_ot->ticket_id);
                Mail::to($usuarios)->cc($cc)->send(new EmailCobroOt($ticket, 2));
                if (Mail::failures()) {
                    $msge['msge'] = " se valorizó OT, pero hubo error al enviar emails ... ";
                } else {
                    $msge['msge'] = " se valorizó OT. Se envió correo a: ".$usuarios->implode('email', ', ');
                }
            }
            
            
        }else {
            $msge['estado']  = "OK";
            $msge['msge']  = " error. No se encuantra OT ";
        }

        return json_encode($msge);
    }


    public function grabar_cobrable(Request $request)
    {
        request()->validate([
            'id_ot' => 'required',
            'cobrar' => 'required',
        ]);
        $cobrable = 0; $cobrar = "NO";
        if($request->cobrar === "1"){
            $cobrable = 1;
            $cobrar = "SI";
        }
        
        $user_actual = User::find(Auth::user()->id);
        $la_ot = TicketOt::where('id', $request->id_ot)->first();

        if ( isset($la_ot->id) ){
            // GRABA COBRABLE
            $la_ot->cobrable = $cobrable ;
            $la_ot->save();
            //GRABAR EL COMENTARIO
            TicketComentario::create([  'usuarios_id' => Auth::user()->id,
                                        'comentario'  => ' Orden de Trabajo '. $la_ot->ticket_id. ' cobrable = ' . $cobrar,
                                        'fecha'       => date('Y-m-d H:i:s'),
                                        'tickets_id'  => $la_ot->ticket_id
                                    ]);
            TicketAuditoria::grabaAuditoria( 2, $la_ot->ticket_id, "se modificó OT a cobrable = ".$cobrar." ... por ".$user_actual->nombre );
            $msge['estado']  = "OK";
            $msge['msge']  = " Se grabó cobrable en OT ".$la_ot->ticket_id;
            //envio de email para nivel 3
            $usuarios = User::select('email')->where('nivel',3)->get();
            if ( ($usuarios != null) && $this->enviar_email ){  //&& $enviar_email 
                $cc = 'teledatadte@teledata.cl';
                if (strlen($user_actual->email) > 5 ) {
                    $cc = $user_actual->email;
                }
                $ticket = Ticket::find($la_ot->ticket_id);
                Mail::to($usuarios)->cc($cc)->send(new EmailCobroOt($ticket, 1));
                if (Mail::failures()) {
                    $msge['msge'] = " se modificó OT a cobrable = ".$cobrar.", pero hubo error al enviar emails ... ";
                } else {
                    $msge['msge'] = " se modificó OT a cobrable = ".$cobrar.". Se envió correo a: ".$usuarios->implode('email', ', ');
                }
            }
            
            
        }else {
            $msge['estado']  = "OK";
            $msge['msge']  = " error. No se encuantra OT ";
        }

        return json_encode($msge);
    }


    public function grabar_facturado(Request $request)
    {
        request()->validate([
            'id_ot' => 'required',
            'facturado' => 'required',
        ]);
        $facturado = 0; $facturar = "NO"; $nro_documento = NULL;
        $la_ot = TicketOt::where('id', $request->id_ot)->first();
        if($request->facturado === "1"){
            $facturado = 1;
            $facturar = "SI";
            $factura = factura::where('NumeroDocumento',$request->documento)
                            ->where('Rut',$la_ot->tickets->clientes->rut)->first();
            if(isset($factura->Id)){
                $nro_documento = $factura->Id;
            }else{
                $msge['estado']  = "OK";
                $msge['msge']  = " error. No se encuentra Documento para el rut ".$la_ot->tickets->clientes->rut;
                return json_encode($msge);
            }
        }
        
        $user_actual = User::find(Auth::user()->id);

        if ( isset($la_ot->id) ){
            // GRABA FACTURAR
            $la_ot->facturado = $facturado ;
            $la_ot->nro_documento = $nro_documento;
            $la_ot->save();
            //GRABAR EL COMENTARIO
            TicketComentario::create([  'usuarios_id' => Auth::user()->id,
                                        'comentario'  => ' Orden de Trabajo '. $la_ot->ticket_id. ' facturar = ' . $facturar,
                                        'fecha'       => date('Y-m-d H:i:s'),
                                        'tickets_id'  => $la_ot->ticket_id
                                    ]);
            TicketAuditoria::grabaAuditoria( 2, $la_ot->ticket_id, "se modificó OT a facturar = ".$facturar." ... por ".$user_actual->nombre );
            $msge['estado']  = "OK";
            $msge['msge']  = " Se grabó facturar = ".$facturar . " en OT ".$la_ot->ticket_id;
            //envio de email para ??
            /*$usuarios = User::select('email')->where('nivel',3)->get();
            if ( ($usuarios != null) && $this->enviar_email ){  //&& $enviar_email 
                $cc = 'teledatadte@teledata.cl';
                if (strlen($user_actual->email) > 5 ) {
                    $cc = $user_actual->email;
                }
                $ticket = Ticket::find($la_ot->ticket_id);
                Mail::to($usuarios)->cc($cc)->send(new EmailCobroOt($ticket, 1));
                if (Mail::failures()) {
                    $msge['msge'] = " se modificó OT a cobrable = ".$cobrar.", pero hubo error al enviar emails ... ";
                } else {
                    $msge['msge'] = " se modificó OT a cobrable = ".$cobrar.". Se envió correo a: ".$usuarios->implode('email', ', ');
                }
            }*/

        }else {
            $msge['estado']  = "OK";
            $msge['msge']  = " error. No se encuantra OT ";
        }

        return json_encode($msge);
    }


    public function grabar_notificado(Request $request)
    {
        request()->validate([
            'id_ot' => 'required',
            'notificado' => 'required',
        ]);
        $notificado = 0; $notificar = "NO";
        $la_ot = TicketOt::where('id', $request->id_ot)->first();
        if($request->notificado === "1"){
            $notificado = 1;
            $notificar = "SI";
        }
        
        $user_actual = User::find(Auth::user()->id);

        if ( isset($la_ot->id) ){
            // GRABA NOTIFICADO
            $la_ot->notificado = $notificado ;
            $la_ot->save();
            //GRABAR EL COMENTARIO
            TicketComentario::create([  'usuarios_id' => Auth::user()->id,
                                        'comentario'  => ' Orden de Trabajo '. $la_ot->ticket_id. ' notificado = ' . $notificar,
                                        'fecha'       => date('Y-m-d H:i:s'),
                                        'tickets_id'  => $la_ot->ticket_id
                                    ]);
            TicketAuditoria::grabaAuditoria( 2, $la_ot->ticket_id, "se modificó OT a notificado = ".$notificar." ... por ".$user_actual->nombre );
            $msge['estado']  = "OK";
            $msge['msge']  = " Se grabó notificado = ".$notificar . " en OT ".$la_ot->ticket_id;
        }else {
            $msge['estado']  = "OK";
            $msge['msge']  = " error. No se encuantra OT ";
        }

        return json_encode($msge);
    }


    // Rv dice funcion creada en 2022 a peticion de iposech

    public function rpt_ots(){

        $rpt_ots=rpt_ots::all();

        //dd($rpt_ots);
         return view('ticket_ot.rpt_ots',['servicios'=>$rpt_ots]);
        
    }

    public function ver_mis_ot(){
        $tecnico = Auth::user()->id;
        $data = ViewTicketsOts::select('ticket_id', 'nombre_tipo', 'cliente', 'Conexion', 'fecha_visita')
                                ->where('tecnico_id', $tecnico)->orderByDesc('ticket_id')->get();

        return DataTables::of($data)->editColumn('fecha_visita', function ($t) {
                        return @date("d-m-Y", @strtotime($t->fecha_visita));
            })->make(true);
    }

}
