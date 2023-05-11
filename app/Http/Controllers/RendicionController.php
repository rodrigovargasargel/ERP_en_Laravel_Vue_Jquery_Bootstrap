<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Models\Proyecto;
use App\Models\TicketOt;
use App\Models\Rendicion;
use App\Models\RendicionOt;
use App\Models\RendicionTipo;
use App\Models\RendicionArchivo;
use App\Models\RendicionDetalle;
use Illuminate\Support\Facades\Auth;

use App\Mail\EmailRendiciones;
use Illuminate\Support\Facades\Mail;

use DataTables;
use Barryvdh\DomPDF\Facade as PDF;

class RendicionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    { 
        $user_logged = Auth::user()->id;

        $tipos = RendicionTipo::select('id','tipo')->where('activo', 1)->get();
        $proyectos = Proyecto::select('id','nombre')->get();

        $usuarios = User::select('id', 'nombre')->where('id', $user_logged)->get();

        return view('rendiciones.index',['tipos'=>$tipos,'proyectos'=>$proyectos,'usuarios'=>$usuarios]);
    }

    public function datatable()
    {   // se mostrarán las rendiciones según el nivel_rendicion de cada uno:
        // al nivel 1 se le muestran solo sus rendiciones.. 
        // al nivel 2 se le muestran las propias y las de su area
        // al nivel 3 se le muestran todas

        $user_logged = Auth::user();
        $data = new Rendicion;
        if ($user_logged->nivel_rendicion == 3) {
            $data = Rendicion::where('usuarios_id', $user_logged->id)
                                ->orWhere(function ($q) {
                                    $q->whereNotNull('vobo1');
                                })
                                ->orderByDesc('created_at')->get();
        } elseif ($user_logged->nivel_rendicion == 2) {
            $usuarios = User::select('id')->where('nivel_rendicion','<', 2)->get()->pluck('id');
            $data = Rendicion::where('usuarios_id', $user_logged->id)
                        ->orWhere(function ($q) use($usuarios) {
                            $q->where('estado', '>', 1)->whereIn('usuarios_id', $usuarios);
                        })->orderByDesc('created_at')->get();
        } else {
            $data = Rendicion::where('usuarios_id', $user_logged->id)->orderByDesc('created_at')->get();
        }  

        $usuarios = User::select('id', 'nombre')->get();

        return DataTables::of($data)
            ->editColumn('usuarios_id', function ($t) use($usuarios) {
                $dato = $usuarios->where('id', $t->usuarios_id)->first();
                return @$dato->nombre ;
            })
            ->editColumn('fecha_rendicion', function ($t) {
                return @date('d-m-Y',strtotime(@$t->fecha_rendicion));
            })
            ->editColumn('estado', function ($t) {
                $estado = "No válido";
                if ($t->estado == 1) {
                    $estado = 'Pendiente - <a class="enviaRend btn-sm fa fa-paper-plane fa-lg" href="'.route('rendicion.enviar', [$t->id,1]).'" target=”_blank” rend="'.$t->id.'" title="ENVIAR RENDICION"></a>';
                } elseif ($t->estado == 2) {
                    $estado = "Enviado";
                }
                if ($t->vobo1 != null) {
                    $estado = "Vo.Bo. 1";
                }
                if ($t->vobo2 != null) {
                    $estado = "Vo.Bo. 2";
                }
                if (($t->vobo2 != null) && ($t->fecha_pago != null)) {
                    $estado = "Pagada";
                }
                return $estado;
            })
            ->editColumn('vobo1', function ($t) use($usuarios, $user_logged) {
                if (!$t->vobo1 && ($user_logged->nivel_rendicion == 2)) {  // TODO: se puede agregar al nivel 3 aca ???
                    $dato = '<a class="darVobo1 btn-sm fa fa-check fa-lg" href="'.route('rendicion.dar_vobo1', [$t->id,1]).'" target="_blank" rend="'.$t->id.'" title="DAR PRIMER VISTO BUENO"></a>
                            | <a class="rechazoVobo1 btn-sm fa fa-close fa-lg bg-danger" href="'.route('rendicion.rechazo_vobo1', [$t->id,1]).'" target="_blank" rend="'.$t->id.'" title="RECHAZAR, DEVOLVER AL USUARIO"></a>';
                } else {
                    $dato = $usuarios->where('id', $t->vobo1)->first();
                    $dato = @$dato->nombre;
                }
                return $dato;
            })
            ->editColumn('vobo2', function ($t) use($usuarios, $user_logged) {
                $dato = "";
                if ($t->vobo1) {
                    if (!$t->vobo2 && ($user_logged->nivel_rendicion == 3)) {
                        $dato = '<a class="darVobo2 btn-sm fa fa-check fa-lg" href="'.route('rendicion.dar_vobo2', [$t->id,1]).'" target="_blank" rend="'.$t->id.'" title="DAR VISTO BUENO FINANZAS"></a>';
                    } else {
                        $dato = $usuarios->where('id', $t->vobo2)->first();
                        $dato = @$dato->nombre;
                    }
                }
                return $dato;
            })
            ->editColumn('fecha_pago', function ($t) use($usuarios, $user_logged) {
                $dato = "";
                if ($t->vobo2) {
                    if (!$t->fecha_pago && ($user_logged->nivel_rendicion == 3)) {
                        $dato = '<a class="fechaPago btn-sm fa fa-check fa-lg" href="'.route('rendicion.fecha_pago', [$t->id,1]).'" target="_blank" rend="'.$t->id.'" title="INDICAR FECHA DE PAGO"></a>';
                    } elseif ($t->fecha_pago) {
                        $dato =  @date('d-m-Y',strtotime(@$t->fecha_pago));
                    }
                }
                return $dato;
            })
            ->editColumn('id', function ($t) {
                $dato = $t->id.' <a class="btn-md fa fa-eye detalleRend" attr="'.$t->id.'" title="VER"></a>';
                return $dato;
            })
            ->addColumn('opciones', function ($t)  {
                if (($t->estado == 1) && ($t->vobo1 == null)) {
                    $dato = '<a class="fa fa-edit" onclick="modalFormulario('.$t->id.')" title="MODIFICAR"></a>';
                } else {
                    $dato = '<a class="fa fa-file" href="'.route('rendicion.rendicion_pdf', [$t->id]).'" target="_blank" title="VER PDF"></a>';
                }
                return $dato;
            })
            ->rawColumns(['estado', 'vobo1', 'vobo2', 'id', 'fecha_pago', 'opciones'])->make(true);
    }


    public function detalle($id)
    {
        $user_logged = Auth::user();
        $data = RendicionDetalle::where('rendiciones_id', $id)->get();
        $tipos = RendicionTipo::select('id','tipo')->where('activo', 1)->get();
        $ots = RendicionOt::select('rendicion_detalles_id','ticket_ot_id')->where('rendiciones_id', $id)->get();

        return DataTables::of($data)
            ->addColumn('tipo', function ($t) use($tipos) {
                $dato = $tipos->where('id', $t->rendicion_tipos_id)->first();
                return @$dato->tipo ;
            })
            ->editColumn('fecha', function ($t) {
                return @date('d-m-Y',strtotime(@$t->fecha));
            })
            ->editColumn('archivo', function ($t)  {
                $data = "";
                if ($t->archivo) {
                    $data = '<a target="_blank" class="lightbox" href="'.url('/').'/storage/archivos/'.$t->archivo.'">
                                <img src="'.url('/').'/storage/archivos/'.$t->archivo.'" alt="" class="img-responsive" style="max-width:30px; max-height:30px; min-width:20px; min-height:20px; border:3px solid blue;">
                            </a>';
                }
                return $data;
            })
            ->addColumn('ots_rendicion', function ($t) use($ots) {
                $data = "";
                $dato = $ots->where('rendicion_detalles_id',$t->id )->pluck('ticket_ot_id')->toArray();
                if ($dato && ($dato != [])) {
                    $data = @implode($dato,",");
                }
                return $data;
            })
            ->rawColumns(['archivo'])->make(true);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_rendicion'=>'required',
        ]);

        //$request['usuarios_id'] = @$request['usuario'];
        $data = Rendicion::create($request->except(['_method','_token','usuario']));

        return response()->json([
            'data'=>$data->only('id')
        ], 200);
    }


    /**
     * Store a newly rendicion detail in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store_detalle(Request $request)
    {
        $request->validate([
            'rendiciones_id'=>'required',
            'tipo'=>'required',
            'fecha'=>'required',
            'comprobante'=>'required',
            'valor'=>'required',
        ]);

        $user_rend = Rendicion::find($request['rendiciones_id']);
        if ( $this->tengoAcceso($user_rend) ) {
            $request['rendicion_tipos_id'] = $request['tipo'];
            $data = RendicionDetalle::create($request->except(['_method','_token','tipo']));
            $suma = RendicionDetalle::where('rendiciones_id', $user_rend->id)->sum('valor');
            $user_rend->update([ 'monto_rendido' => $suma]);
            return response()->json([
                'data'=>$data->only('id')
            ], 200);
        } else {
            request()->validate(['usuario' => ' Usuario Incorrecto']);
        }

    }

    private function tengoAcceso($data){
        $status = false;
        $user_logged = Auth::user();
        if ( isset($data->usuarios_id)) {   // agregar las otras condiciones
            $usuario = User::find($data->usuarios_id);
            if (($user_logged->id == $data->usuarios_id ) || ($user_logged->nivel_rendicion == 3) ||
                (($user_logged->nivel_rendicion == 2) && ($usuario->nivel_rendicion <= 2 ))) {
                $status = true;
            }
        }
        return $status;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Rendicion::find($id);
        if (isset($data->fecha_rendicion)){
            $data->fecha_rendicion = date('Y-m-d', strtotime($data->fecha_rendicion));
        }
        if ( $this->tengoAcceso($data) ) {
            $detalle = RendicionDetalle::where('rendiciones_id', $id)->get();
            $ots = RendicionOt::select('rendicion_detalles_id','ticket_ot_id')->where('rendiciones_id', $id)->get();
            $detalle = $detalle->map( function($fila) use($ots){
                $aguja = $ots->where('rendicion_detalles_id', $fila->id)->first();
                if($aguja){
                    $fila->ots_rendicion = $aguja->ticket_ot_id;
                } else {
                    $fila->ots_rendicion = "";
                }
                return $fila;
            });
            $comprobantes = RendicionArchivo::where('rendiciones_id', $id)->get();
            $ots = $ots->pluck('ticket_ot_id');
            $data->comprobantes = $comprobantes;
            $data->detalle = $detalle;
            $data->ots = $ots;

            return response()->json([
                'data'=>$data->toArray()
            ], 200);
        } else {
            return response()->json(['error' => 'Usuario sin Permisos']);
        }
    }


    public function rendicion_pdf($id)
    {
        $data = Rendicion::where('id', $id)->first();
        $detalle = RendicionDetalle::where('rendiciones_id', $id)->get();
        $ots = RendicionOt::select('rendicion_detalles_id','ticket_ot_id')->where('rendiciones_id', $id)->get();

        $pdf = PDF::setPaper('letter', 'landscape')->loadView('rendiciones.rendicion_pdf', compact('data', 'detalle', 'ots' ));

        return $pdf->stream();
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
        $request->validate([
            'monto_recibido'=>'required',
            'fecha_rendicion'=>'required',
            //'usuarios_id'=>'required',
        ]);
        $data = Rendicion::find($id);
        
        if ( $this->tengoAcceso($data) ) {
            $data->fill($request->except(['_method','_token']))->save();

            return response()->json([
                'data'=>$data->only('id')
            ], 200);
        } else {
            return response()->json(['error' => 'Usuario sin Permisos']);
        }
    }


    /**
     * Update the specified detail resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update_detalle(Request $request, $id)
    {
        $request->validate([
            'rendiciones_id'=>'required',
            'tipo'=>'required',
            'fecha'=>'required',
            'comprobante'=>'required',
            'valor'=>'required',
        ]);

        $detalle = RendicionDetalle::find($id);
        if (isset($detalle->rendiciones_id)) {
            $data = Rendicion::find($detalle->rendiciones_id);
            if ( $this->tengoAcceso($data) ) {
                $detalle->rendicion_tipos_id = $request['tipo'];
                $detalle->fecha = $request['fecha'];
                $detalle->proyectos_id = $request['proyectos_id'];
                $detalle->tipo_comprob = $request['tipo_comprob'];
                $detalle->comprobante = $request['comprobante'];
                $detalle->descripcion = $request['descripcion'];
                $detalle->valor = $request['valor'];
                if ($request->has('archivo')) {
                    $detalle->archivo = $request['archivo'];
                }
                $detalle->save();
                if ($request->has('ots_rendicion') && ( $request['ots_rendicion'] != '')) {
                    $this->grabar_ots($detalle, $request['ots_rendicion']);
                }
                $suma = RendicionDetalle::where('rendiciones_id', $data->id)->sum('valor');
                $data->update([ 'monto_rendido' => $suma]);
                return response()->json([
                    'data'=>$detalle->only('id')
                ], 200);
            } else {
                request()->validate(['usuario' => 'Usuario sin Permisos']);
            }
        } else {
            request()->validate(['usuario' => 'Usuario sin Permisos']);
        }
        
    }

    public function grabar_ots($detalle, $ots){
        RendicionOt::where('rendicion_detalles_id', $detalle->id)->delete();
        $lista_ots = explode(",", $ots);
        foreach ($lista_ots as $value) {
            if (is_numeric($value)) {
                $tkt = TicketOt::where('ticket_id', $value)->first();
                if(isset($tkt)) {
                    RendicionOt::create([
                        'rendiciones_id' => $detalle->rendiciones_id,
                        'rendicion_detalles_id' => $detalle->id,
                        'ticket_ot_id' => $value
                    ]);
                }
            }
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
        $data = Rendicion::find($id);
        if ( $this->tengoAcceso($data) ) {
            $status = $data->destroy();
            return response()->json(["success" => $status]);
        } else {
            request()->validate(['usuario' => 'Usuario sin Permisos']);
        }  
        
    }


    /**
     * Remove the specified detail resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy_detalle( $id)
    {
        $detalle = RendicionDetalle::find($id);
        if(isset($detalle->id)){
            $data = Rendicion::find($detalle->rendiciones_id);
            if ( $this->tengoAcceso($data) ) {
                $det = RendicionDetalle::find($id)->delete();
                $det = RendicionOt::where('rendicion_detalles_id',$id)->delete();
                return response()->json([
                    'data'=>$detalle->only('id')
                ], 200);
            } else {
                request()->validate(['usuario' => 'Usuario sin Permisos']);
            } 
        } else {
            return response()->json([
                'data'=>['id' => 0]
            ], 200);
        }
    }


    // para subir foto en la rendicion
    public function subir_archivo(Request $request){
        $msg = "";
        $cont = 0;
        $path = '';
        if (($request->arr_fotos != null) || ($request->arr_fotos != "")) {
            foreach ($request->arr_fotos as $photo) {
                if ($request->has('id') && ( $request->id > 0)) {
                    $extension = $photo->extension();
                    $filename = $photo->store('public/archivos');
                    $path = str_replace('public/archivos/', '', $filename);

                    $data = Rendicion::find($request->id);
                    if (isset($detalle->id)) {
                        if ( $this->tengoAcceso($data) ) {
                            $detalle = new RendicionArchivo;
                            $detalle->rendiciones_id = $request->id;
                            $detalle->archivo = $path;
                            $detalle->save();
                        } else {
                            request()->validate(['usuario' => 'Usuario sin Permisos']);
                        }
                    } else {
                        request()->validate(['archivo' => 'ID rendicion recibido no se encuentra']);
                    }
                }
                $cont++;
            }
            $msg = "OK ".$cont." Imagen(es) Guardada(s)";
        } else {
            $msg = "ERROR, no hay imagenes";
            return response()->json([ 'success' => true, 'mensaje' => $msg  ], 400);
        }
        return response()->json([ 'success' => true, 'mensaje' => $msg, 'path' => $path ], 200);
    }


    // para subir foto en el detalle
    public function subir_fotos(Request $request){
        $msg = "";
        $cont = 0;
        $path = '';
        if (($request->arr_fotos != null) || ($request->arr_fotos != "")) {
            foreach ($request->arr_fotos as $photo) {
                if ($request->has('detalle_id') && ( $request->detalle_id > 0)) {
                    $extension = $photo->extension();
                    $filename = $photo->store('public/archivos');
                    $path = str_replace('public/archivos/', '', $filename);

                    $detalle = RendicionDetalle::find($request->detalle_id);
                    if (isset($detalle->rendiciones_id)) {
                        $data = Rendicion::find($detalle->rendiciones_id);
                        if ( $this->tengoAcceso($data) ) {
                            $detalle->archivo = $path;
                            $detalle->save();
                        } else {
                            request()->validate(['usuario' => 'Usuario sin Permisos']);
                        }
                    } else {
                        request()->validate(['archivo' => 'ID detalle recibido no se encuentra']);
                    }
                }
                $cont++;
            }
            $msg = "OK ".$cont." Imagen(es) Guardada(s)";
        } else {
            $msg = "ERROR, no hay imagenes";
            return response()->json([ 'success' => true, 'mensaje' => $msg  ], 400);
        }
        return response()->json([ 'success' => true, 'mensaje' => $msg, 'path' => $path ], 200);
    }

    
    // para subir foto en el detalle
    public function subir_img_rendicion(Request $request){
        $msg = "";
        $cont = 0;
        $path = '';
        if (($request->arr_fotos != null) || ($request->arr_fotos != "")) {
            foreach ($request->arr_fotos as $photo) {
                if ($request->has('rendicion_id') && ( $request->rendicion_id > 0)) {
                    $extension = $photo->extension();
                    $filename = $photo->store('public/archivos');
                    $path = str_replace('public/archivos/', '', $filename);

                    $data = Rendicion::find($request->rendicion_id);
                    if (isset($data->id)) {
                        if ( $this->tengoAcceso($data) ) {
                            $ra = new RendicionArchivo;
                            $ra->rendiciones_id = $request->rendicion_id;
                            $ra->archivo = $path;
                            $ra->save();
                        } else {
                            request()->validate(['usuario' => 'Usuario sin Permisos']);
                        }
                    } else {
                        request()->validate(['archivo' => 'No se encuentra rendición']);
                    }
                }
                $cont++;
            }
            $msg = "OK ".$cont." Imagen(es) Guardada(s)";
        } else {
            $msg = "ERROR, no hay imagenes";
            return response()->json([ 'success' => true, 'mensaje' => $msg  ], 400);
        }
        return response()->json([ 'success' => true, 'mensaje' => $msg, 'cantidad' => $cont ], 200);
    }

    public function dar_vobo1($id)
    {
        $data = Rendicion::find($id);
        $user_logged = Auth::user();

        if ( $this->tengoAcceso($data) ) {
            $data->update(['vobo1' => $user_logged->id, 'fecha_vobo1'=> date('Y-m-d') ]);
            $email = $this->send_emails($user_logged, $id, $data, 'vobo2');
            return response()->json([
                'data'=>$data->only('id'),
                'email'=>$email,
            ], 200);
        } else {
            return response()->json(['error' => 'Usuario sin Permisos']);
        }
    }

    public function rechazo_vobo1($id)
    {
        $data = Rendicion::find($id);
        $user_logged = Auth::user();

        if ( $this->tengoAcceso($data) ) {
            $data->update(['vobo1' => null, 'fecha_vobo1'=> null, 'estado'=> 1 ]);
            $email = $this->send_emails($user_logged, $id, $data, 'rechazo');
            return response()->json([
                'data'=>$data->only('id'),
                'email'=>$email,
            ], 200);
        } else {
            return response()->json(['error' => 'Usuario sin Permisos']);
        }
    }

    public function dar_vobo2($id)
    {
        $data = Rendicion::find($id);
        $user_logged = Auth::user();

        if ( ($data->vobo1) && ($user_logged->nivel_rendicion == 3 )) {
            $data->update(['vobo2' => $user_logged->id, 'fecha_vobo2'=> date('Y-m-d') ]);
            $email = $this->send_emails($user_logged, $id, $data, 'finanzas');
            return response()->json([
                'data'=>$data->only('id'),
                'email'=>$email,
            ], 200);
        } else {
            return response()->json(['error' => 'Usuario sin Permisos']);
        }
    }


    public function enviar($id)
    {
        $data = Rendicion::find($id);
        $user_logged = Auth::user();

        if ( $user_logged->id == $data->usuarios_id ) {
            $data->update(['estado' => 2 ]);
            $email = $this->send_emails($user_logged, $id, $data, 'vobo1');
            return response()->json([
                'data'=>$data->only('id'),
                'email'=>$email,
            ], 200);
        } else {
            return response()->json(['error' => 'Usuario sin Permisos']);
        }
    }

    public function fecha_pago($id)
    {
        $data = Rendicion::find($id);
        $user_logged = Auth::user();

        if ( ($data->vobo2) && ($user_logged->nivel_rendicion == 3) ) {
            $data->update(['fecha_pago' => date('Y-m-d') ]);
            $email = $this->send_emails($user_logged, $id, $data, 'pago');
            return response()->json([
                'data'=>$data->only('id'),
                'email'=>$email,
            ], 200);
        } else {
            return response()->json(['error' => 'Usuario sin Permisos']);
        }
    }


    private function send_emails($user_logged, $id, $rendicion, $motivo){
        $enviar_email = true; // CAMBIAR A FALSE PARA NO ENVIAR COREO.

        $msge_email = $user_logged->nombre. ' ha enviado rendición Nro '.$id.'... espera su aprobación para continuar el proceso.'; // ENVIO CORREO PARA APROBACION 1
        $titulo = "Se solicita aprobación rendición Nro. ".$id;
        $user_crea = User::find($rendicion->usuarios_id);
        $mail_to = null;

        if ($motivo == "vobo1") {
            $mail_to = User::where('nivel_rendicion', 2)->get();
        } elseif ($motivo == "rechazo") {
            $titulo = "Rendición ".$id." ha sido rechazada.";
            $msge_email = 'Se ha rechazado la rendición Nro '.$id.' ... revise la información enviada y realice las correcciones'; // ENVIO CORREO POR RECHAZO
            $mail_to = $user_crea;
        } elseif ($motivo == "vobo2") {
            $msge_email = $user_logged->nombre. ' ha enviado rendición Nro '.$id.' para aprobación de finanzas.'; // ENVIO CORREO PARA APROBACION 2
            $mail_to = User::where('nivel_rendicion', 3)->get();
        } elseif ($motivo == "finanzas") {
            $titulo = "Visto bueno finanzas rendición Nro. ".$id;
            $msge_email = ' Se ha dado visto bueno de finanzas a rendición Nro '.$id; // ENVIO CORREO POR APROBACION 2
            $mail_to = $user_crea;
        } elseif ($motivo == "pago") {
            $titulo = "Pago o cierre de rendición Nro. ".$id;
            $msge_email = ' Se ha registrado el pago o cierre de rendición Nro '.$id; // ENVIO CORREO POR PAGO
            $mail_to = $user_crea;
        }

        $msge_return = "No se encontraron destinatarios de correo";
        if ( $mail_to && $enviar_email ) {
            $usuarios = $mail_to->pluck('email')->unique()->toArray();
            $cc = $user_crea->email;
            Mail::to($usuarios)->cc($cc)->send(new EmailRendiciones($id, $motivo, $titulo, $rendicion, $msge_email));
            if (Mail::failures()) {
                $msge_return = " Rendición modificada correctamente, pero hubo error al enviar emails a usuarios ... ";
            } else {
                $msge_return = 'Rendición modificada correctamente. E-mail enviado a '.implode(', ', $usuarios);
            }
        }

        return $msge_return;
    }


    public function tipo_rendiciones(){
        $user_logged = Auth::user()->nivel_rendicion;
        if ($user_logged != 3) {  // solo usuarios con el nivel 3 pueden modificar esto
            return response()->json(['error' => 'Nothing to do Here !!! ']);
        }
        $data = RendicionTipo::get();

        return view('rendiciones.tipos',['data'=>$data]);
    }
        

    public function store_tipo(Request $request)
    {
        // Validar los datos enviados en la solicitud
        $request->validate([
            'tipo' => 'required',
            'descripcion' => 'required',
            'activo' => 'required|in:0,1',
        ]);

        // Crear un nuevo registro de RendicionTipo con los datos recibidos
        $rendicionTipo = new RendicionTipo();
        $rendicionTipo->tipo = $request->tipo;
        $rendicionTipo->descripcion = $request->descripcion;
        $rendicionTipo->activo = $request->activo;
        $rendicionTipo->save();

        return response()->json(['data' => 'Tipo de Rendicion creada']);
    }

    public function update_tipo(Request $request, $id)
    {
        // Validar los datos enviados en la solicitud
        $request->validate([
            'tipo' => 'required',
            'descripcion' => 'required',
            'activo' => 'required|in:0,1',
        ]);

        // Buscar el registro existente de RendicionTipo por su ID
        $rendicionTipo = RendicionTipo::findOrFail($id);

        // Actualizar los campos del registro con los datos recibidos
        $rendicionTipo->tipo = $request->tipo;
        $rendicionTipo->descripcion = $request->descripcion;
        $rendicionTipo->activo = $request->activo;
        $rendicionTipo->save();

        return response()->json(['data' => 'Tipo de Rendicion modificada']);
    }


    public function show_tipo($id)
    {
        $data = RendicionTipo::find($id);

        return response()->json([
            'data'=>$data->toArray()
        ], 200);
        
    }


}
