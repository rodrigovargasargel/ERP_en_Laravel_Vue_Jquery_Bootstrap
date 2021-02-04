<?php

namespace App\Http\Controllers;

use App\producto;
use App\User;
use App\mantenedor_proveedor;
use App\Models\OcAuditoria;
use App\Models\OcSolicitud;
use App\Models\OcComentario;
use App\Models\OrdenesCompra;
use App\Models\OcSolicitudDetalle;

use Illuminate\Http\Request;
use App\Mail\EmailAsignaSolicitud;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

use Config;
use DataTables;
use Barryvdh\DomPDF\Facade as PDF;

class OcSolicitudController extends Controller
{
    private $enviar_email = true;

    public function __construct()
    {
        $this->enviar_email = config('variables.enviar_email'); 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->nivel_oc == 1){
            $user = Auth::user()->id;
            $ids = OcSolicitud::select('id')->where('usuarios_crea', $user)->pluck('id')->toArray();
            $data = OcSolicitud::with(['oc_solicitud_detalle'])
                        ->whereIn('id', $ids)
                        ->latest('fecha_solicitud')->paginate(50);
        } else {
            $data = OcSolicitud::with(['oc_solicitud_detalle'])->latest('fecha_solicitud')->paginate(200);
        }

        return view('oc_solicitudes.index',['data' => $data])
            ->with('i', (request()->input('page', 1) - 1) * 20);
    }

    

    public function lista_filtro(Request $request)
    {
        if (Auth::user()->nivel_oc == 1){
            $user = Auth::user()->id;
            if (isset($request->status) && ($request->status != "")) {
                $ids = OcSolicitud::select('id')->where('usuarios_crea', $user)->where('estado_solicitud', $request->status)->pluck('id')->toArray();
            } else {
                $ids = OcSolicitud::select('id')->where('usuarios_crea', $user)->pluck('id')->toArray();
            }
            $data = OcSolicitud::with(['oc_solicitud_detalle'])
                        ->whereIn('id', $ids)
                        ->latest('fecha_solicitud')->paginate(50);
        } else {
            if (isset($request->status) && ($request->status != "")) {
                $data = OcSolicitud::with(['oc_solicitud_detalle'])->where('estado_solicitud', $request->status)->latest('fecha_solicitud')->paginate(200);
            } else {
                $data = OcSolicitud::with(['oc_solicitud_detalle'])->latest('fecha_solicitud')->paginate(200);
            }
        }

        return view('oc_solicitudes.index',['data' => $data, 'filtro' => $request->status])
            ->with('i', (request()->input('page', 1) - 1) * 20);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $equipos = producto::with(['modelo', 'marca'])->select('id', 'descripcion', 'mantenedor_marca_id', 'mantenedor_modelo_id')->get();
        $proveedores = mantenedor_proveedor::query()->orderBy('nombre','asc')->get();
        $aprobadores = User::select('id', 'nombre')->where('nivel_oc', 2)->orderBy('nombre')->get();
        return view('oc_solicitudes.create', compact('equipos','proveedores','aprobadores'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        /*request()->validate([
            'observaciones' => 'required',
        ]);*/
        //valido que haya al menos  1 producto
        $token = false;
        for ($i = 0; $i < 15 ; $i++) {     ///****  VALIDO QUE HAYAN EQUIPOS
            if ((( !is_null($request->equipo[$i]) && (trim($request->equipo[$i] ) != "")) || 
               ( !is_null($request->producto[$i]) && (trim($request->producto[$i] ) != "")) ) &&
               ( !is_null($request->cantidad[$i]) && (trim($request->cantidad[$i] ) != "")) ) {
                $token = true;
            }
        }              ///****  SI NO HAY PRODUCTOS DEVUELVO ERRORES
        if (!$token) request()->validate(['productos' => 'required']);

        $estado = OcSolicitud::STATUS_CREADA;
        $fecha_a = null;
        if (isset($request->aprobador) && ($request->aprobador == Auth::user()->id)){
            $estado = OcSolicitud::STATUS_APROBADA;
            $fecha_a = date('Y-m-d H:i:s');
        }

        $new_soli = OcSolicitud::create([ 'fecha_solicitud' => date('Y-m-d H:i:s'),
                                        'usuarios_crea' => Auth::user()->id,
                                        'mantenedor_proveedores_id' => $request->proveedor,
                                        'estado_solicitud' => $estado,
                                        'usuarios_aprueba' => $request->aprobador,
                                        'fecha_aprobacion' => $fecha_a,
                                        'observaciones' => $request->observaciones ]);

        OcComentario::create([  'usuarios_id' => Auth::user()->id,
                                'comentario' => $request->observaciones,
                                'oc_solicitud_id' => $new_soli->id,
                                'ip_origen' => @$_SERVER['REMOTE_ADDR']
                            ]);

        OcAuditoria::create([   'usuarios_id' => Auth::user()->id,
                                'oc_solicitud_id' => $new_soli->id,
                                'evento' => "Crear",
                                'observaciones' => "Se crea solicitud Nro. ".$new_soli->id,
                                'ip_origen' => @$_SERVER['REMOTE_ADDR']
                            ]);

        $detalle = $this->grabarDetalle($request, $new_soli);

        $msge_email = 'Solicitud registrada correctamente.';
       // dd('aprobador: '.$request->aprobador. ' ')
        if (isset($request->aprobador) && $this->enviar_email && ($detalle > 0 )){
            $cc_user = User::select('email')->where('id', Auth::user()->id)->first();
            $cc = 'teledatadte@teledata.cl';  // dejar email de envío si no hay email del que está logueado
            if (isset($cc_user->email)) $cc = $cc_user->email;

            $soli = OcSolicitud::find($new_soli->id);
            $usuarios = User::select('email')->where('id', $request->aprobador)->get();
            if ( $usuarios->count() > 0 ) {
                Mail::to($usuarios)
                ->cc($cc)
                ->send(new EmailAsignaSolicitud($soli, $estado));
                if (Mail::failures()) {
                    $msge_email = " Solicitud registrada correctamente, pero hubo error al enviar emails a aprobador(a)... ";
                } else {
                    $emilio = $usuarios->first();
                    $msge_email = 'Solicitud registrada correctamente. E-mail enviado a '.$emilio->email;
                }
            } else {
                $msge_email = 'Solicitud registrada correctamente. No se encontró correo de aprobador para envío de E-mail... ';
            }
            
        }

        return redirect()->route('solicitudes.index')->with('success', $msge_email);
    }

    public function grabarDetalle($request, $soli){
        $productos = 0;
        for ($i = 0; $i < 15 ; $i++) {
            ///****  GRABO LOS PRODUCTOS
            if ((( !is_null($request->equipo[$i]) && (trim($request->equipo[$i] ) != "") ) ||
                ( !is_null($request->producto[$i]) && (trim($request->producto[$i] ) != ""))) &&
                  !is_null($request->cantidad[$i]) && (trim($request->cantidad[$i] ) != "")) {
                if ( isset($request->detalle[$i]) ) {
                    $eq = OcSolicitudDetalle::find($request->detalle[$i])
                                ->update([     'productos_id' => $request->equipo[$i],
                                            'producto_nombre' => $request->producto[$i],
                                                   'cantidad' => $request->cantidad[$i],
                                            'oc_solicitud_id' => $soli->id ]);
                } else {
                    $eq = OcSolicitudDetalle::create([ 'productos_id' => $request->equipo[$i],
                                                    'producto_nombre' => $request->producto[$i],
                                                           'cantidad' => $request->cantidad[$i],
                                                    'oc_solicitud_id' => $soli->id ]);
                }
                $productos++;
            } else { // si no hay datos, pero antes habia, los elimino
                if ( isset($request->detalle[$i]) ) {
                    $eq = OcSolicitudDetalle::find($request->detalle[$i])->delete();
                }
            }
        }
        return $productos;
    }

    public function productos($id)
    {
        $productos = OcSolicitudDetalle::select('id', 'productos_id', 'cantidad', 'producto_nombre')->where('oc_solicitud_id', $id)->get();
        return DataTables::of($productos)
                    ->editColumn('productos_id', function ($t) {
                        return @$t->productos->marca->nombre." " .@$t->productos->modelo->nombre;
                })->make(true);
    }

    public function comentarios($id)
    {
        $comentarios = OcComentario::with('usuario')->select( 'usuarios_id', \DB::raw('" " AS area_id'), \DB::raw('"comentario" AS tipo'), 'comentario', 'created_at')->where('oc_solicitud_id', $id);
        $auditorias = OcAuditoria::with('usuario')->select( 'usuarios_id', \DB::raw('" " AS area_id'), \DB::raw('"evento" AS tipo'), \DB::raw('observaciones AS comentario'), 'created_at')->where('oc_solicitud_id', $id);
        $comentarios->union($auditorias)->get();
        //dd($merged);
        return DataTables::of($comentarios)->editColumn('created_at', function ($t) {
                        return @date("Y-m-d H:i", @strtotime($t->created_at));
                })->editColumn('usuarios_id', function ($t) {
                    if ($t->usuarios_id != 0) {
                        return @$t->usuario->nombre;
                    } else {
                        return 'Sistema';
                    }
                })->editColumn('area_id', function ($t) {
                    if ($t->usuarios_id != 0) {
                        return @$t->usuario->area->nombre;
                    } else {
                        return ' ';
                    }
                })->make(true);
    }

    public function ordenes($id)
    {
        $ordenes = OcSolicitudDetalle::select('cantidad', 'productos_id', 'producto_nombre', 'id')->with('ordenes_detalle')->where('oc_solicitud_id', $id);
        //dd($merged);
        return DataTables::of($ordenes)
                ->editColumn('productos_id', function ($t) {
                        return @$t->productos->marca->nombre." " .@$t->productos->modelo->nombre;
                })->editColumn('id', function ($t) {
                    if (isset($t->ordenes_detalle) && ($t->ordenes_detalle->count() > 0)){
                        //return '<a href="'.url("ocs",@$t->ordenes_detalle->ordenes_compras_id).'" class="fa fa-eye" title="VER OC"></a>';
                        if ($t->ordenes_detalle->ordenes_compras->estado_oc >= OrdenesCompra::STATUS_APROBADA2) {
                            return @$t->ordenes_detalle->ordenes_compras_id;
                        } else {
                            return " ";
                        }
                    } else {
                        return " ";
                    }
                })->make(true);
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\OcSolicitud  $ocSolicitud
     * @return \Illuminate\Http\Response
     */
    public function show(OcSolicitud $solicitude)
    {
        $data = $solicitude;
        $detalle = OcSolicitudDetalle::where('oc_solicitud_id', $data->id)->get();

        $pdf = PDF::loadView('oc_solicitudes.pdf_soli', compact('data', 'detalle'));

        return $pdf->stream();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\OcSolicitud  $ocSolicitud
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = OcSolicitud::find($id);
        $equipos = producto::with(['modelo', 'marca'])->select('id', 'descripcion', 'mantenedor_marca_id', 'mantenedor_modelo_id')->get();
        $proveedores = mantenedor_proveedor::query()->orderBy('nombre','asc')->get();
        $detalle = OcSolicitudDetalle::where('oc_solicitud_id', $data->id)->get();
        $aprobadores = User::select('id', 'nombre')->where('nivel_oc', 2)->orderBy('nombre')->get();
        return view('oc_solicitudes.edit', compact('data','detalle','equipos','proveedores','aprobadores'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\OcSolicitud  $ocSolicitud
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OcSolicitud $solicitude)
    {
        request()->validate([
            'observaciones' => 'required'            
        ]);

        if (($solicitude->usuarios_crea == Auth::user()->id) && ($solicitude->estado_solicitud < OcSolicitud::STATUS_APROBADA)){
            //valido que haya al menos 1  equipo
            $token = false;
            for ($i = 0; $i < 15 ; $i++) {     ///****  VALIDO QUE HAYAN EQUIPOS
                if (isset($request->equipo[$i])) {
                    if ((($request->equipo[$i] != null) && (trim($request->equipo[$i] ) != "")) ||
                       (($request->producto[$i] != null) && (trim($request->producto[$i] ) != ""))) {
                        $token = true;
                    }
                }
            }                           ///****  SI HAY NINGUNO DEVUELVO ERRORES
            if (!$token) request()->validate(['productos' => 'required']);
        }



        if ( isset($request->observaciones) && ($request->observaciones != "") && ($request->observaciones != $solicitude->observaciones) ) {
            OcComentario::create([  'usuarios_id'   => Auth::user()->id,
                                    'comentario'    => $request->observaciones,
                                    'ip_origen'     => @$_SERVER['REMOTE_ADDR'],
                                    'oc_solicitud_id' => $solicitude->id
                                ]);
        }

        //reviso si hay cambios en solicitud
        $token = false; $modificaciones = ""; $cambio_estado = false;
        if (isset($request->proveedor) && ($solicitude->mantenedor_proveedores_id != $request->proveedor )) {
            $solicitude->mantenedor_proveedores_id = $request->proveedor; $token = true;
            $proveedor = mantenedor_proveedor::select('nombre')->where('id', $request->proveedor)->first();
            $modificaciones .= " nuevo proveedor ".@$proveedor->nombre;
        }
        if (isset($request->estado_solicitud) && ($solicitude->estado_solicitud != $request->estado_solicitud) ) {
            $solicitude->estado_solicitud = $request->estado_solicitud; $token = true; $cambio_estado = true;
            $modificaciones .= " nuevo estado = ".OcSolicitud::getStatusText($request->estado_solicitud);
            $solicitude->fecha_aprobacion = null;
            if ($request->estado_solicitud == OcSolicitud::STATUS_APROBADA)
                $solicitude->fecha_aprobacion = date('Y-m-d H:i:s');
        }
        if (isset($request->aprobador) && ($solicitude->usuarios_aprueba != $request->aprobador )) {
            $solicitude->usuarios_aprueba = $request->aprobador; $token = true;
            $user = User::select('nombre')->where('id', $request->aprobador)->first();
            $modificaciones .= " cambio aprobador ".@$user->nombre;
        }
        if (($solicitude->observaciones != $request->observaciones ) 
            && ($solicitude->usuarios_crea == @Auth::user()->id)
            && ($solicitude->estado_solicitud < OcSolicitud::STATUS_APROBADA)) {
            $solicitude->observaciones = $request->observaciones; $token = true;
            $modificaciones .= " nueva observacion";
        }
        if ($token) $solicitude->save();
        
        $detalle = 0 ;
        if (($solicitude->usuarios_crea == Auth::user()->id) && ($solicitude->estado_solicitud < OcSolicitud::STATUS_APROBADA) && (isset($request->equipo[0])) ){
            $detalle = $this->grabarDetalle($request, $solicitude);
        }

        // veo si hay auditoría
        if ($token) {
            OcAuditoria::create([   'usuarios_id' => Auth::user()->id,
                                    'oc_solicitud_id' => $solicitude->id,
                                    'evento' => "Modificar",
                                    'observaciones' => "Se modifica solicitud Nro. ".$solicitude->id. $modificaciones,
                                    'ip_origen' => @$_SERVER['REMOTE_ADDR']
                                ]);
        }
        
        $soli = OcSolicitud::find($solicitude->id);

        $msge_email = 'Solicitud actualizada correctamente.';

        if ( $cambio_estado && $this->enviar_email && ($soli->oc_solicitud_detalle->count() > 0 )){
            $cc_user = User::select('email')->where('id', $soli->usuarios_crea)->first();
            $cc = 'teledatadte@teledata.cl';  // dejar email de envío si no hay email del que está logueado
            if (isset($cc_user->email)) $cc = $cc_user->email;

            $usuarios = User::select('email')->where('id', $soli->usuarios_aprueba)->get();
            if ((@Auth::user()->id != $soli->usuarios_crea) && (@Auth::user()->id != $soli->usuarios_aprueba)) {
                if (filter_var(@Auth::user()->email, FILTER_VALIDATE_EMAIL)) {
                    $usuarios->push(@Auth::user()->email);
                }
            }
            if ( $usuarios->count() > 0 ) {
                Mail::to($usuarios)
                ->cc($cc)
                ->send(new EmailAsignaSolicitud($soli, $soli->estado_solicitud));
                if (Mail::failures()) {
                    $msge_email = " Solicitud registrada correctamente, pero hubo error al enviar emails a aprobador(a)... ";
                } else {
                    $emilio = $usuarios->first();
                    $msge_email = 'Solicitud registrada correctamente. E-mail enviado a '.$emilio->email;
                }
            } else {
                $msge_email = 'Solicitud registrada correctamente. No se encontró correo de aprobador para envío de E-mail... ';
            }            
        }

        return redirect()->route('solicitudes.index')->with('success', $msge_email ) ;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\OcSolicitud  $ocSolicitud
     * @return \Illuminate\Http\Response
     */
    public function destroy(OcSolicitud $ocSolicitud)
    {
        //
    }
}
