<?php

namespace App\Http\Controllers;

use App\producto;
use App\mantenedor_bodega;
use App\mantenedor_proveedor;
use App\Models\OcAuditoria;
use App\Models\OcSolicitud;
use App\Models\OcSolicitudDetalle;
use App\Models\OcComentario;
use App\Models\OcCondicion;
use App\Models\OcDetalle;
use App\Models\OrdenesCompra;
use App\Models\Proyecto;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Mail\EmailAsignaOC;
use App\Mail\EmailEnviaOC;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\User;

use DB;
use Config;
use DataTables;
use Barryvdh\DomPDF\Facade as PDF;

class OrdenesCompraController extends Controller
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
        if ((@Auth::user()->nivel_oc == 2) || (@Auth::user()->nivel_oc == 1)){
            $user = @Auth::user()->id;
           // $ids = OrdenesCompra::select('id')->where('usuarios_crea', $user)->pluck('id')->toArray();
            $ids = OrdenesCompra::select('id')->pluck('id')->toArray();
            $data = OrdenesCompra::with(['oc_detalle'])
                        ->whereIn('id', $ids)
                        ->orderByDesc('fecha_oc')->get();
        } else {
            $data = OrdenesCompra::with(['oc_detalle'])->orderByDesc('fecha_oc')->get();
        }

        $proveedores = mantenedor_proveedor::query()->orderBy('nombre','asc')->get();
        $condiciones = OcCondicion::query()->orderBy('nombre','asc')->get();
        $bodegas = mantenedor_bodega::select('id', 'nombre')->orderBy('nombre')->get();

        return view('ordenes_compra.index',['data'=>$data, 'proveedores'=>$proveedores, 'condiciones'=>$condiciones, 'bodegas'=>$bodegas]);
    }



    public function datatable_test(Request $request, $estado='')
    {
        $user = @Auth::user()->id;

        $data = DB::table('ordenes_compras')->select('ordenes_compras.*', 
                            DB::raw('u.nombre AS usuario_creador, p.nombre AS proyectos, c.nombre AS oc_condiciones'),
                            DB::raw('au.nombre AS area, pr.nombre AS proveedor, pr.correo AS proveedor_correo'),
                            DB::raw('COUNT(det.id) AS detalles'))
                ->leftJoin('oc_detalle AS det', 'ordenes_compras.id', '=', 'det.ordenes_compras_id')
                ->leftJoin('usuarios AS u', 'ordenes_compras.usuarios_crea', '=', 'u.id')
                ->leftJoin('ticket_area AS au', 'u.area_id', '=', 'au.id')
                ->leftJoin('proyectos AS p', 'ordenes_compras.proyectos_id', '=', 'p.id')
                ->leftJoin('oc_condiciones AS c', 'ordenes_compras.oc_condiciones_id', '=', 'c.id')
                ->leftJoin('mantenedor_proveedores AS pr', 'ordenes_compras.mantenedor_proveedores_id', '=', 'pr.id');

        /*if ((@Auth::user()->nivel_oc == 2) || (@Auth::user()->nivel_oc == 1)){
            $ids = OrdenesCompra::select('id')->pluck('id')->toArray();

            $data = OrdenesCompra::with(['oc_detalle'])
                        ->whereIn('id', $ids)
                        ->orderByDesc('fecha_oc');
        } else {
            $data = OrdenesCompra::with(['oc_detalle'])->orderByDesc('fecha_oc');
        }*/
        if ($estado != '') {
            $data->where('estado_oc', $estado);
        }
        $data->groupBy('ordenes_compras.id')->get();
        $data->orderByDesc('fecha_oc')->get();

        return DataTables::of($data)
            ->editColumn('id', function ($row) {
                if ($row->estado_oc  >= OrdenesCompra::STATUS_APROBADA2){
                    return $row->id.' <a class="fa fa-file-pdf-o" href="'.route('ocs.show', $row->id).'" target=”_blank” title="VER"></a>';
                }
                return $row->id;
            })
            ->editColumn('fecha_oc', function ($row) {
                return date('d-m-Y H:i', strtotime(@$row->fecha_oc));
            })
            ->editColumn('pagada', function ($row) {
                $sel1 = ""; $sel2 = ""; $sel3 = "";
                if(($row->pagada != null) && ($row->pagada == "SI")){
                    $pagado="SI";
                    $sel1="selected";
                } elseif(($row->pagada != null) && ($row->pagada == "PARCIAL")){
                    $pagado="PARCIAL";
                    $sel3="selected";
                }else{
                    $pagado= "NO";
                    $sel2="selected";
                }

                if ((@Auth::user()->id == $row->usuarios_crea ) ){
                    return '<td>
                                <select name="sel_pagado'.$row->id.'" id="sel_pagado'.$row->id.'" onchange="cambia_pagado('.$row->id.')">
                                    <option value="NO" '.$sel2.' >NO</option>
                                    <option value="SI" '.$sel1.' >SI</option>
                                    <option value="PARCIAL" '.$sel3.' >PARCIAL</option>
                                </select>
                                <div id="div'.$row->id.'"></div>
                            </td>';
                }else{
                    return '<td>'.$pagado.'</td>';
                }
            })
            ->editColumn('estado_oc', function ($row) {
                return '<span class="'. OrdenesCompra::getBadgesText($row->estado_oc) .'">'. OrdenesCompra::getStatusText($row->estado_oc).' </span>';
            })
            ->editColumn('detalles', function ($row) {
                return @$row->detalles.' <i class="productos fa fa-eye" attr="'. $row->id .'"></i> ';
            })
            ->addColumn('opciones', function ($row)  {
                $to_return = OrdenesCompra::getCantComments($row->id).'<a class="btn-sm fa fa-comments" attr="'.$row->id.'" crea="'.@$row->usuario_creador.'" fecha="'.@$row->fecha_solicitud.'" est="'.OrdenesCompra::getStatusText($row->estado_oc).'" title="COMENTARIOS"></a>';
                if ($row->estado_oc  <= OrdenesCompra::STATUS_APROBADA2)
                    $to_return .= '<a class="btn-sm fa fa-edit" href="'.route('ocs.edit', $row->id).'" title="EDITAR"></a>';

                if (($row->estado_oc  == OrdenesCompra::STATUS_APROBADA2) && ((@Auth::user()->id == $row->usuarios_crea ) || (@Auth::user()->nivel_oc > 3) || (@Auth::user()->nivel_oc > 4)))
                $to_return .= '<a class="btn-sm enviar fa fa-send" attr="'.$row->id.'" crea="'.@$row->usuario_creador.'" fecha="'.@$row->fecha_solicitud.'" est="'.OrdenesCompra::getStatusText($row->estado_oc).'" prov="'.@$row->proveedor.'" email="'.@$row->proveedor_correo.'"  title="ENVIAR POR EMAIL"></a>';

                return $to_return;
            })
            ->filter(function ($query) use ($request) {
                if ($request->has('usuario_creador')) {
                    $query->where('u.nombre', 'like', "%{$request->get('usuario_creador')}%");
                }
                if ($request->has('area')) {
                    $query->where('au.nombre', 'like', "%{$request->get('area')}%");
                }
                if ($request->has('proyectos')) {
                    $query->where('p.nombre', 'like', "%{$request->get('proyectos')}%");
                }
                if ($request->has('proveedor')) {
                    $query->where('pr.nombre', 'like', "%{$request->get('proveedor')}%");
                }
                if ($request->has('oc_condiciones')) {
                    $query->where('c.nombre', 'like', "%{$request->get('oc_condiciones')}%");
                }
            })
            ->rawColumns(['opciones','detalles','estado_oc','id','pagada'])->make(true);
    }


    public function datatable($estado='')
    {
        if ((@Auth::user()->nivel_oc == 2) || (@Auth::user()->nivel_oc == 1)){
            $user = @Auth::user()->id;
            $ids = OrdenesCompra::select('id')->pluck('id')->toArray();

            $data = OrdenesCompra::with(['oc_detalle'])
                        ->whereIn('id', $ids)
                        ->orderByDesc('fecha_oc');
        } else {
            $data = OrdenesCompra::with(['oc_detalle'])->orderByDesc('fecha_oc');
        }
        if ($estado != '') {
            $data->where('estado_oc', $estado);
        }
        $data->get();

        return DataTables::of($data)
            ->editColumn('id', function ($row) {
                if ($row->estado_oc  >= OrdenesCompra::STATUS_APROBADA2){
                    return $row->id.' <a class="fa fa-file-pdf-o" href="'.route('ocs.show', $row->id).'" target=”_blank” title="VER"></a>';
                }
                return $row->id;
            })
            ->editColumn('fecha_oc', function ($row) {
                return date('d-m-Y H:i', strtotime(@$row->fecha_oc));
            })
            ->editColumn('usuarios_crea', function ($row) {
                return @$row->usuario_creador->nombre;
            })
            ->editColumn('proyectos_id', function ($row) {
                return @$row->proyectos->nombre;
            })
            ->editColumn('pagada', function ($row) {
                $sel1 = ""; $sel2 = ""; $sel3 = "";
                if(($row->pagada != null) && ($row->pagada == "SI")){
                    $pagado="SI";
                    $sel1="selected";
                } elseif(($row->pagada != null) && ($row->pagada == "PARCIAL")){
                    $pagado="PARCIAL";
                    $sel3="selected";
                }else{
                    $pagado= "NO";
                    $sel2="selected";
                }

                if ((@Auth::user()->id == $row->usuarios_crea ) ){
                    return '<td>
                                <select name="sel_pagado'.$row->id.'" id="sel_pagado'.$row->id.'" onchange="cambia_pagado('.$row->id.')">
                                    <option value="NO" '.$sel2.' >NO</option>
                                    <option value="SI" '.$sel1.' >SI</option>
                                    <option value="PARCIAL" '.$sel3.' >PARCIAL</option>
                                </select>
                                <div id="div'.$row->id.'"></div>
                            </td>';
                }else{
                    return '<td>'.$pagado.'</td>';
                }
            })
            ->editColumn('oc_condiciones_id', function ($row) {
                return @$row->condiciones->nombre;
            })
            ->editColumn('estado_oc', function ($row) {
                return '<span class="'. @$row->badgesName() .'">'.  @$row->statusName() .' </span>';
            })
            ->addColumn('area', function ($row) {
                return @$row->usuario_creador->area->nombre;
            })
            ->addColumn('proveedor', function ($row) {
                return @$row->proveedores->nombre;
            })
            ->addColumn('detalles', function ($row) {
                return @$row->oc_detalle->count().' <i class="productos fa fa-eye" attr="'. $row->id .'"></i> ';
            })
            ->addColumn('opciones', function ($row)  {
                $to_return = @$row->getCantComments($row->id).'<a class="btn-sm fa fa-comments" attr="'.$row->id.'" crea="'.@$row->usuario_creador->nombre.'" fecha="'.@$row->fecha_solicitud.'" est="'.$row->statusName().'" title="COMENTARIOS"></a>';
                if ($row->estado_oc  <= OrdenesCompra::STATUS_APROBADA2)
                    $to_return .= '<a class="btn-sm fa fa-edit" href="'.route('ocs.edit', $row->id).'" title="EDITAR"></a>';

                if (($row->estado_oc  == OrdenesCompra::STATUS_APROBADA2) && ((@Auth::user()->id == $row->usuarios_crea ) || (@Auth::user()->nivel_oc > 3) || (@Auth::user()->nivel_oc > 4)))
                $to_return .= '<a class="btn-sm enviar fa fa-send" attr="'.$row->id.'" crea="'.@$row->usuario_creador->nombre.'" fecha="'.@$row->fecha_solicitud.'" est="'.$row->statusName().'" prov="'.@$row->proveedores->nombre.'" email="'.@$row->proveedores->correo.'"  title="ENVIAR POR EMAIL"></a>';

                return $to_return;
            })
            ->rawColumns(['opciones','detalles','estado_oc','id','pagada'])->make(true);
    }



    public function lista_filtro(Request $request)
    {
        if ((@Auth::user()->nivel_oc == 2) || (@Auth::user()->nivel_oc == 1)){
            $user = @Auth::user()->id;
            if (isset($request->status) && ($request->status != "")) {
                 $ids = OrdenesCompra::select('id')->where('estado_oc', $request->status)->where('usuarios_crea', $user)->pluck('id')->toArray();
            } else {
                $ids = OrdenesCompra::select('id')->where('usuarios_crea', $user)->pluck('id')->toArray();
            }
            $data = OrdenesCompra::with(['oc_detalle'])
                        ->whereIn('id', $ids)
                        ->latest('fecha_oc')->paginate(50);
        } else {
            if (isset($request->status) && ($request->status != "")) {
                $data = OrdenesCompra::with(['oc_detalle'])->where('estado_oc', $request->status)->latest('fecha_oc')->paginate(200);
            } else {
                $data = OrdenesCompra::with(['oc_detalle'])->latest('fecha_oc')->paginate(200);
            }
        }

        return view('ordenes_compra.index',['data' => $data, 'filtro' => $request->status])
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
        $condiciones = OcCondicion::query()->orderBy('nombre','asc')->get();
        $bodegas = mantenedor_bodega::select('id', 'nombre')->orderBy('nombre')->get();
        return view('ordenes_compra.create', compact('equipos','proveedores','condiciones','bodegas'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'proveedor' => 'required',
            'condiciones' => 'required',
            'observaciones' => 'required',
            'empresa' => 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json([ 'message' => "Faltan datos requeridos (*)" ], 400);
        }
        /*$token = false;
        for ($i = 0; $i < 15 ; $i++) {     ///****  VALIDO QUE HAYAN EQUIPOS
            if ((( !is_null($request->equipo[$i]) && (trim($request->equipo[$i] ) != "")) || 
               ( !is_null($request->producto[$i]) && (trim($request->producto[$i] ) != "")) ) &&
                  (!is_null($request->cantidad[$i]) && (trim($request->cantidad[$i] ) != "")) ) {
                 $token = true;
            }
        }              ///****  SI NO HAY PRODUCTOS DEVUELVO ERRORES
        if (!$token) request()->validate(['productos' => 'required']);
        */

        $estado = 0;
        $aprobador = null;
        $fecha_a = null;
        /*if (@Auth::user()->nivel_oc == 3){
            $estado = OrdenesCompra::STATUS_APROBADA1;
        }*/

        $new_oc = OrdenesCompra::create([ 'empresa' => $request->empresa,
                                        'fecha_oc' => date('Y-m-d H:i:s'),
                                        'usuarios_crea' => @Auth::user()->id,
                                        'mantenedor_proveedores_id' => $request->proveedor,
                                        'mantenedor_bodegas_id' => $request->bodega,
                                        'oc_condiciones_id' => $request->condiciones,
                                        'estado_oc' => $estado,
                                        'observaciones' => $request->observaciones ]);

        OcComentario::create([  'usuarios_id' => @Auth::user()->id,
                                'comentario' => $request->observaciones,
                                'ordenes_compras_id' => $new_oc->id,
                                'ip_origen' => @$_SERVER['REMOTE_ADDR']
                            ]);

        OcAuditoria::create([   'usuarios_id' => @Auth::user()->id,
                                'ordenes_compras_id' => $new_oc->id,
                                'evento' => "Crear",
                                'observaciones' => "Se crea OC Nro. ".$new_oc->id,
                                'ip_origen' => @$_SERVER['REMOTE_ADDR']
                            ]);

        return response()->json([ 'data'=>$new_oc->id ], 200);

        /*$detalle = $this->grabarDetalle($request, $new_oc);

        $msge_email = 'Orden de Compra registrada correctamente.';
        
        if ( $this->enviar_email && ($detalle > 0 )){
            $cc_user = User::select('email')->where('id', @Auth::user()->id)->first();
            $cc = 'teledatadte@teledata.cl';  // dejar email de envío si no hay email del que está logueado
            if (isset($cc_user->email)) $cc = $cc_user->email;

            $oc = OrdenesCompra::find($new_oc->id);
            $usuarios = User::select('email')->where('nivel_oc', 3)->get();
            if ( $usuarios->count() > 0 ) {
                Mail::to($usuarios)
                ->cc($cc)
                ->send(new EmailAsignaOc($oc, $estado));
                if (Mail::failures()) {
                    $msge_email = " Orden de Compra registrada correctamente, pero hubo error al enviar emails a aprobador(a)... ";
                } else {
                    $emilio = $usuarios->first();
                    $msge_email = 'Orden de Compra registrada correctamente. E-mail enviado a '.$usuarios;
                }
            } else {
                $msge_email = 'Orden de Compra registrada correctamente. No se encontró correo de aprobador para envío de E-mail... ';
            }
            
        }*/

        //return redirect()->route('ocs.index')->with('success', $msge_email);
    }

    public function solicitud(Request $request)
    {
        request()->validate([
            'id' => 'numeric'
        ]);

        $solicitud = OcSolicitud::find($request->id);

        if (!isset($solicitud->oc_solicitud_detalle)) {
           request()->validate(['productos' => 'required']);
        }

        $detalle_soli = $solicitud->oc_solicitud_detalle;

        $estado = 1;

        $proveedor = $solicitud->mantenedor_proveedores_id ;
        if (($solicitud->mantenedor_proveedores_id == null) || !is_numeric($solicitud->mantenedor_proveedores_id )){
            $proveedor = mantenedor_proveedor::first();
            $proveedor = $proveedor->id;
        }

        $condiciones = OcCondicion::first();

        $new_oc = OrdenesCompra::create([ 'fecha_oc' => date('Y-m-d H:i:s'),
                                        'usuarios_crea' => @Auth::user()->id,
                                        'mantenedor_proveedores_id' => $proveedor,
                                        'oc_condiciones_id' => $condiciones->id,
                                        'estado_oc' => $estado,
                                        'observaciones' => "" ]);

        OcAuditoria::create([   'usuarios_id' => @Auth::user()->id,
                                'ordenes_compras_id' => $new_oc->id,
                                'evento' => "Crear",
                                'observaciones' => "OC creada a partir de Solicitud Nro. ".$request->id,
                                'ip_origen' => @$_SERVER['REMOTE_ADDR']
                            ]);

        $detalle = 0;
        foreach ($detalle_soli as $fila) {
            $agujita = OcDetalle::where('oc_solicitud_detalle_id', $fila->id)->first();
            if (!isset($agujita->id)) {
                $eq = OcDetalle::create([  'productos_id' => $fila->productos_id,
                                        'producto_nombre' => $fila->producto_nombre,
                                               'cantidad' => $fila->cantidad,
                                            'precio_unit' => 0,
                                         'descuento_porc' => 0,
                                        'descuento_valor' => 0,
                                                  'total' => 0,
                                'oc_solicitud_detalle_id' => $fila->id,
                                     'ordenes_compras_id' => $new_oc->id ]);
                $detalle++;
            }
        }

        $msge_email = 'Orden de Compra registrada correctamente.';
        
        /*if ( $this->enviar_email && ($detalle > 0 )){
            $cc_user = User::select('email')->where('id', Auth::user()->id)->first();
            $cc = 'teledatadte@teledata.cl';  // dejar email de envío si no hay email del que está logueado
            if (isset($cc_user->email)) $cc = $cc_user->email;

            $oc = OrdenesCompra::find($new_oc->id);
            $usuarios = User::select('email')->where('nivel_oc', 3)->get();
            if ( $usuarios->count() > 0 ) {
                Mail::to($usuarios)
                ->cc($cc)
                ->send(new EmailAsignaOc($oc, $estado));
                if (Mail::failures()) {
                    $msge_email = " Orden de Compra registrada correctamente, pero hubo error al enviar emails a aprobador(a)... ";
                } else {
                    $emilio = $usuarios->first();
                    $msge_email = 'Orden de Compra registrada correctamente. E-mail enviado a '.$emilio->email;
                }
            } else {
                $msge_email = 'Orden de Compra registrada correctamente. No se encontró correo de aprobador para envío de E-mail... ';
            }
            
        }*/

        return redirect()->route('ocs.edit',$new_oc->id)->with('success', $msge_email);
    }

    public function grabarDetalle($request, $oc){
        $productos = 0;
        $total = 0;
        $solicitudes = [];
        for ($i = 0; $i < 15 ; $i++) {
            ///****  GRABO LOS PRODUCTOS
            if ((( !is_null($request->producto[$i]) && (trim($request->producto[$i] ) != ""))
                || ( isset($request->equipo[$i]) && (trim($request->equipo[$i] ) != ""))) &&
                  !is_null($request->cantidad[$i]) && (trim($request->cantidad[$i] ) != "") &&
                  !is_null($request->precio_unit[$i]) && (trim($request->precio_unit[$i] ) != "") &&
                  !is_null($request->total[$i]) && (trim($request->total[$i] ) != "") &&
                  is_numeric($request->cantidad[$i]) && is_numeric($request->total[$i]) &&
                  is_numeric($request->precio_unit[$i]) ) {
                if ( isset($request->detalle[$i]) ) {
                    $eq = OcDetalle::find($request->detalle[$i])
                        ->update([     'productos_id' => @$request->equipo[$i],
                                    'producto_nombre' => $request->producto[$i],
                                           'cantidad' => $request->cantidad[$i],
                                        'precio_unit' => $request->precio_unit[$i],
                                     'descuento_porc' => @$request->desc_porc[$i],
                                    'descuento_valor' => @$request->desc_valor[$i],
                                              'total' => $request->total[$i],
                            'oc_solicitud_detalle_id' => @$request->solic_det_id[$i],
                                 'ordenes_compras_id' => $oc->id ]);
                    $total += $request->total[$i];

                    if (isset($request->solic_det_id[$i]) && is_numeric($request->solic_det_id[$i])) {
                        $solicitudes[] = $request->solic_det_id[$i];
                    }

                } else {
                    $eq = OcDetalle::create([  'productos_id' => @$request->equipo[$i],
                                            'producto_nombre' => $request->producto[$i],
                                                   'cantidad' => $request->cantidad[$i],
                                                'precio_unit' => $request->precio_unit[$i],
                                             'descuento_porc' => @$request->desc_porc[$i],
                                            'descuento_valor' => @$request->desc_valor[$i],
                                                      'total' => $request->total[$i],
                                    'oc_solicitud_detalle_id' => @$request->solic_det_id[$i],
                                         'ordenes_compras_id' => $oc->id ]);
                    $total += $request->total[$i];
                    if (isset($request->solic_det_id[$i]) && is_numeric($request->solic_det_id[$i])) {
                        $solicitudes[] = $request->solic_det_id[$i];
                    }
                }
                $productos++;
            } else { // si no hay datos, pero antes habia, los elimino
                if ( isset($request->detalle[$i])  && ($request->detalle[$i] != 0) ) {
                    try {
                        $eq = OcDetalle::find($request->detalle[$i])->delete();
                    } catch (\Throwable $th) {
                        \Log::error("error al intentar eliminar detalle" . $request->detalle[$i]);
                    }
                    
                }
            }
        }
        $orden = OrdenesCompra::find($oc->id);
        $neto = $total - $orden->descuento;
        $iva = $neto * 0.19;        
        $total = $neto + $iva;   
        $totales = OrdenesCompra::find($oc->id)->update(['total' => $total, 'neto' => $neto, 'iva' => $iva ]);

        // SI HAY SOLICITUD SE REVISA SI HAY QUE CAMBIAR DE ESTADO SOLICITUD
        $solis = [];
        if (count($solicitudes) > 0) {
            $solis = OcSolicitudDetalle::whereIn('id', $solicitudes)->orderBy('oc_solicitud_id')->get();
        }
        $previo = 0;

        foreach ($solis as $value) {
            if ($previo != $value->oc_solicitud_id) {
                $previo = $value->oc_solicitud_id;
                $solic_dets = OcSolicitudDetalle::where('oc_solicitud_id', $value->oc_solicitud_id)->get();

                $token = true;
                foreach ($solic_dets as $value) {
                    $agujita = OcDetalle::where('oc_solicitud_detalle_id', $value->id)->first();
                    if (!isset($agujita->id)) {
                        $token = false;
                    }
                }
                if ($token) {
                    $update = OcSolicitud::find($value->oc_solicitud_id)
                    ->update(['estado_solicitud' => OcSolicitud::STATUS_OC_TOTAL]);
                } else {
                    $update = OcSolicitud::find($value->oc_solicitud_id)
                    ->update(['estado_solicitud' => OcSolicitud::STATUS_OC_PARCIAL]);
                }
            }
        }

        return $productos;
    }


    public function recalcula_total_oc($oc){
        $orden = OrdenesCompra::find($oc);
        $total = OcDetalle::where('ordenes_compras_id', $oc)->sum('total');
        $neto = $total - $orden->descuento;
        $iva = $neto * 0.19;
        $total = $neto + $iva;
        
        $totales = OrdenesCompra::find($oc)->update(['total' => $total, 'neto' => $neto, 'iva' => $iva ]);
    }

    public function grabar_fila(Request $request){
        $productos = 0;
        $total = 0;
        $solicitudes = [];
        $eq = new OcDetalle;
        $eq->id = 0;
        if ((( !is_null($request->producto) && (trim($request->producto) != ""))) &&
                !is_null($request->cantidad) && (trim($request->cantidad) != "") &&
                !is_null($request->precio_unit) && (trim($request->precio_unit) != "") &&
                !is_null($request->total) && (trim($request->total) != "") &&
                is_numeric($request->cantidad) && is_numeric($request->total) &&
                is_numeric($request->precio_unit) ) {
            if ( isset($request->detalle) && ($request->detalle != 0) ) {
                $eq = OcDetalle::find($request->detalle)
                    ->update([     'productos_id' => @$request->equipo,
                                'producto_nombre' => $request->producto,
                                        'cantidad' => $request->cantidad,
                                    'precio_unit' => $request->precio_unit,
                                'descuento_valor' => @$request->desc_valor,
                                            'total' => $request->total,
                        'oc_solicitud_detalle_id' => @$request->solic_det_id,
                                'ordenes_compras_id' => $request->id ]);
                $eq = OcDetalle::find($request->detalle);
                if (isset($request->solic_det_id) && is_numeric($request->solic_det_id)) {
                    $solicitudes[] = $request->solic_det_id;
                }
                $productos = 1;
            } else {
                $eq = OcDetalle::create([  'productos_id' => @$request->equipo,
                                        'producto_nombre' => $request->producto,
                                                'cantidad' => $request->cantidad,
                                            'precio_unit' => $request->precio_unit,
                                        'descuento_valor' => @$request->desc_valor,
                                                    'total' => $request->total,
                                'oc_solicitud_detalle_id' => @$request->solic_det_id,
                                        'ordenes_compras_id' => $request->id ]);
                if (isset($request->solic_det_id) && is_numeric($request->solic_det_id)) {
                    $solicitudes[] = $request->solic_det_id;
                }
            }
            $productos = 1;
        }
        
        $this->recalcula_total_oc($request->id);

        // SI HAY SOLICITUD SE REVISA SI HAY QUE CAMBIAR DE ESTADO SOLICITUD
        $solis = [];
        if (count($solicitudes) > 0) {
            $solis = OcSolicitudDetalle::whereIn('id', $solicitudes)->orderBy('oc_solicitud_id')->get();
        }
        $previo = 0;

        foreach ($solis as $value) {
            if ($previo != $value->oc_solicitud_id) {
                $previo = $value->oc_solicitud_id;
                $solic_dets = OcSolicitudDetalle::where('oc_solicitud_id', $value->oc_solicitud_id)->get();

                $token = true;
                foreach ($solic_dets as $value) {
                    $agujita = OcDetalle::where('oc_solicitud_detalle_id', $value->id)->first();
                    if (!isset($agujita->id)) {
                        $token = false;
                    }
                }
                if ($token) {
                    $update = OcSolicitud::find($value->oc_solicitud_id)
                    ->update(['estado_solicitud' => OcSolicitud::STATUS_OC_TOTAL]);
                } else {
                    $update = OcSolicitud::find($value->oc_solicitud_id)
                    ->update(['estado_solicitud' => OcSolicitud::STATUS_OC_PARCIAL]);
                }
            }
        }

        return response()->json([ 'data'=>$eq, 'prods' => $productos ], 200);
    }

    public function grabar_descuento(Request $request){
        $descuento = $request->descuento;
        $id = $request->id;
        if ((trim($id) != "")  && is_numeric($id)){
            if ( !is_null($descuento) && (trim($descuento) != "")  && is_numeric($descuento) ) {
                $eq = OrdenesCompra::find($id);
                $eq->descuento = $descuento;
                $eq->neto = $request->neto;
                $eq->iva = $request->iva;
                $eq->total = $request->total;
                $eq->save();
            } else {
                $eq = OrdenesCompra::find($id)
                    ->update(['descuento' => 0]);
            }
            $this->recalcula_total_oc($id);
        }
        return response()->json([ 'data'=>$descuento, 'id' => $id ], 200);
    }

    public function productos($id)
    {
        $productos = OcDetalle::select('id', 'productos_id', 'producto_nombre', 'cantidad')->where('ordenes_compras_id', $id)->get();
        return DataTables::of($productos)
                    ->editColumn('productos_id', function ($t) {
                        return @$t->productos->marca->nombre." " .@$t->productos->modelo->nombre;
                })->make(true);
    }

    public function comentarios($id)
    {
        $comentarios = OcComentario::with('usuario')->select( 'usuarios_id', \DB::raw('" " AS area_id'), \DB::raw('"comentario" AS tipo'), 'comentario', 'created_at')->where('ordenes_compras_id', $id);
        $auditorias = OcAuditoria::with('usuario')->select( 'usuarios_id', \DB::raw('" " AS area_id'), \DB::raw('"evento" AS tipo'), \DB::raw('observaciones AS comentario'), 'created_at')->where('ordenes_compras_id', $id);
        $comentarios->union($auditorias)->get();
        //dd($comentarios);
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

    /**
     * Display the specified resource.
     *
     * @param  \App\OrdenesCompra  $ordenesCompra
     * @return \Illuminate\Http\Response
     */
    public function show(OrdenesCompra $oc)
    {
        $data = $oc;
        $detalle = OcDetalle::where('ordenes_compras_id', $data->id)->get();

        $pdf = PDF::loadView('ordenes_compra.pdf_oc', compact('data', 'detalle'));

        return $pdf->stream();
    }

    public function sending(OrdenesCompra $oc)
    {
        $data = $oc;
        $detalle = OcDetalle::where('ordenes_compras_id', $data->id)->get();
        $pdf = PDF::loadView('ordenes_compra.pdf_oc', compact('data', 'detalle'));
        $msge_email = " no se envió correo, revisar si proveedor tiene email registrado ";
        if ( $this->enviar_email && ($detalle->count() > 0 ) && ($data->estado_oc  == OrdenesCompra::STATUS_APROBADA2 )){
            $cc_user = User::select('email')->where('id', @Auth::user()->id)->first();
            $cc = 'esalas@teledata.cl';  // dejar email de envío si no hay email del que está logueado
            $cco= 'jcorrea@teledata.cl';
            if (isset($cc_user->email)) $cc = $cc_user->email;

            $oc = OrdenesCompra::find($data->id);
            if ( isset($oc->proveedores->correo) && filter_var($oc->proveedores->correo, FILTER_VALIDATE_EMAIL)) {
                Mail::to($oc->proveedores->correo)
                ->cc($cco)
                    ->bcc($cc)
                ->send(new EmailEnviaOC($oc, $pdf));
                if (Mail::failures()) {
                    $msge_email = " error al enviar email a proveedor ... ";
                } else {
                    $msge_email = 'Orden de Compra enviada correctamente a '.$oc->proveedores->correo;
                    $oc->estado_oc = OrdenesCompra::STATUS_ENVIADA;
                    $oc->save();
                }
            } else {
                $msge_email = 'No se encontró correo de proveedor para envío de E-mail... ';
            }
        }

        return response()->json([
            'data'=>$msge_email
        ], 200);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\OrdenesCompra  $ordenesCompra
     * @return \Illuminate\Http\Response
     */
    public function edit(OrdenesCompra $oc)
    {
        $data = OrdenesCompra::find($oc->id);
        $equipos = producto::with(['modelo', 'marca'])->select('id', 'descripcion', 'mantenedor_marca_id', 'mantenedor_modelo_id')->get();
        $proveedores = mantenedor_proveedor::query()->orderBy('nombre','asc')->get();
        $condiciones = OcCondicion::query()->orderBy('nombre','asc')->get();
        $detalle = OcDetalle::where('ordenes_compras_id', $data->id)->get();
        $bodegas = mantenedor_bodega::select('id', 'nombre')->orderBy('nombre')->get();
        $proyectos = Proyecto::select('id', 'nombre')->get();
        return view('ordenes_compra.edit', compact('data','detalle','equipos','proyectos','condiciones','proveedores','bodegas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\OrdenesCompra  $ordenesCompra
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OrdenesCompra $oc)
    {
        request()->validate([
            //'proveedor' => 'required',
            //'condiciones' => 'required',
            'observaciones' => 'required'
        ]);

        if (($oc->usuarios_crea == @Auth::user()->id) && ($oc->estado_oc < OrdenesCompra::STATUS_APROBADA1)){
            $token_e = false;
            for ($i = 0; $i < 15 ; $i++) {     ///****  VALIDO QUE HAYAN EQUIPOS
                if ((( isset($request->equipo[$i]) && !is_null($request->equipo[$i]) && (trim($request->equipo[$i] ) != "")) || 
                   ( isset($request->producto[$i]) && !is_null($request->producto[$i]) && (trim($request->producto[$i] ) != "")) ) &&
                      ( isset($request->cantidad[$i]) && !is_null($request->cantidad[$i]) && (trim($request->cantidad[$i] ) != "")) ) {
                     $token_e = true;
                }
            }              ///****  SI NO HAY PRODUCTOS DEVUELVO ERRORES
            $this->recalcula_total_oc($oc->id);
            if (!$token_e) request()->validate(['productos' => 'required']);
        }

        $aprobador = null;
        $fecha_a = null;

        if ( isset($request->observaciones) && ($request->observaciones != "") && ($request->observaciones != $oc->observaciones) ) {
            OcComentario::create([  'usuarios_id'       => @Auth::user()->id,
                                    'comentario'        => $request->observaciones,
                                    'ip_origen'         => @$_SERVER['REMOTE_ADDR'],
                                    'ordenes_compras_id' => $oc->id
                                ]);
        }

        //reviso si hay cambios en solicitud
        $token = false; $modificaciones = ""; $cambio_estado = false; $estado_previo = $oc->estado_oc;
        if ( isset($request->proveedor) && ($oc->mantenedor_proveedores_id != $request->proveedor )) {
            $oc->mantenedor_proveedores_id = $request->proveedor; $token = true;
            $modificaciones .= " nuevo proveedor ".$request->proveedor;
        }
        if ( isset($request->condiciones) && ($oc->oc_condiciones_id != $request->condiciones )) {
            $oc->oc_condiciones_id = $request->condiciones; $token = true;
            $modificaciones .= " nueva condición de compra ".$request->condiciones;
        }
        if ( isset($request->bodega) && ($oc->mantenedor_bodegas_id != $request->bodega )) {
            $oc->mantenedor_bodegas_id = $request->bodega; $token = true;
            $modificaciones .= " modificada a bodega ".$request->bodega;
        }
        if ( isset($request->proyecto) && ($oc->proyectos_id != $request->proyecto )) {
            $oc->proyectos_id = $request->proyecto; $token = true;
            $modificaciones .= " modificación de proyecto ".$request->proyecto;
        }

        if ( isset($request->estado_oc) && ( $oc->estado_oc != $request->estado_oc )) {
            $oc->estado_oc = $request->estado_oc; $token = true; $cambio_estado = true;
            if (($request->estado_oc == OrdenesCompra::STATUS_APROBADA2)  && (@Auth::user()->nivel_oc == 3)) {
                $modificaciones .=  ". Finanzas realiza autorización excepcional de Gerencia." ;
            }
            if (($request->estado_oc == OrdenesCompra::STATUS_CREADA) && ($request->empresa == 0)  && (@Auth::user()->id == $oc->usuarios_crea)) {
                $modificaciones .=  ". Orden CBT autorizada." ;
                $oc->aprobacion1 = @Auth::user()->id;
                $oc->aprobacion2 = @Auth::user()->id;
                $oc->estado_oc = OrdenesCompra::STATUS_APROBADA2;
                if(isset($request->observaciones) && ($request->observaciones != "")) $oc->observaciones = $request->observaciones;
            }

            $modificaciones .= " nuevo estado = ".OrdenesCompra::getStatusText($request->estado_oc);
            if ((($request->estado_oc == OrdenesCompra::STATUS_RECHAZO1) || ($request->estado_oc == OrdenesCompra::STATUS_APROBADA1)) && (@Auth::user()->nivel_oc == 3)) {
                $oc->aprobacion1 = @Auth::user()->id;
                $oc->fecha_aprobacion1 = date('Y-m-d H:i');
            }
            if ((($request->estado_oc == OrdenesCompra::STATUS_RECHAZO2) || ($request->estado_oc == OrdenesCompra::STATUS_APROBADA2)) && (@Auth::user()->nivel_oc == 4)) {
                $oc->aprobacion2 = @Auth::user()->id;
                $oc->fecha_aprobacion2 = date('Y-m-d H:i');
            }
        }
        if (($oc->observaciones != $request->observaciones ) 
            && ($oc->usuarios_crea == @Auth::user()->id)
            && ($oc->estado_oc < OrdenesCompra::STATUS_APROBADA)) {
            $oc->observaciones = $request->observaciones; $token = true;
            $modificaciones .= " nueva observacion";
        }


        if ($token) $oc->save();

        if (($oc->usuarios_crea == @Auth::user()->id) && ($estado_previo < OrdenesCompra::STATUS_APROBADA1) && ($token)){
            $detalle = $this->grabarDetalle($request, $oc);
        }

        // veo si hay auditoría
        if ($token) {
            OcAuditoria::create([   'usuarios_id' => @Auth::user()->id,
                                    'ordenes_compras_id' => $oc->id,
                                    'evento' => "Modificar",
                                    'observaciones' => "Se modifica OC Nro. ".$oc->id. $modificaciones,
                                    'ip_origen' => @$_SERVER['REMOTE_ADDR']
                                ]);
        }

        $oc = OrdenesCompra::find($oc->id);

        $msge_email = 'Orden de Compra actualizada correctamente.';

        if ( ( $cambio_estado || ($oc->estado_oc == OrdenesCompra::STATUS_CREADA) ) && $this->enviar_email && ($oc->oc_detalle->count() > 0 )){
            $usuarios = collect([]);
            if ($oc->estado_oc == OrdenesCompra::STATUS_CREADA ) {
                $usuarios = User::select('email')->where('nivel_oc', 3)->get();
                $cc_user = User::select('email')->where('id', $oc->usuarios_crea)->first();
            } elseif ( $oc->estado_oc == OrdenesCompra::STATUS_RECHAZO1 ) {
                $usuarios = User::select('email')->where('id', @Auth::user()->id)->get();
                $cc_user = User::select('email')->where('id', $oc->usuarios_crea)->first();
            } elseif ( $oc->estado_oc == OrdenesCompra::STATUS_APROBADA1 ) {
                $usuarios = User::select('email')->where(function($q) {
                                                              $q->where('id', @Auth::user()->id)
                                                                  ->orWhere('nivel_oc', '>',2);


                                                          })->get();
                $cc_user = User::select('email')->where('id', $oc->usuarios_crea)->first();
            } elseif (($oc->estado_oc == OrdenesCompra::STATUS_RECHAZO2 ) || ($oc->estado_oc == OrdenesCompra::STATUS_APROBADA2)) {
                $usuarios = User::select('email')->where(function($q) {
                                                              $q->where('id', @Auth::user()->id)
                                                                ->orWhere('nivel_oc','>', 2);
                                                          })->get();
                $cc_user = User::select('email')->where('id', $oc->usuarios_crea)->first();
            }

            $cc = 'teledatadte@teledata.cl';  // dejar email de envío si no hay email del que está logueado
            if (isset($cc_user->email)) $cc = $cc_user->email;

            if (@Auth::user()->email != $cc) {
                $agujita = $usuarios->where('email', @Auth::user()->email);
                if (!isset($agujita->email)) {
                    $usuarios->push(@Auth::user()->email);
                }
            }

            if ( $usuarios->count() > 0 ) {
                Mail::to($usuarios)
                ->cc($cc)
                ->send(new EmailAsignaOc($oc, $oc->estado_oc));
                if (Mail::failures()) {
                    $msge_email = "Orden de Compra registrada correctamente, pero hubo error al enviar emails a aprobador(a)... ";
                } else {
                    $emilio = " ";
                    foreach ($usuarios as $value) {
                        $emilio .= " - " . $value;
                    }
                    $msge_email = 'Orden de Compra registrada correctamente. E-mail enviado a '.$emilio;
                }
            } else {
                $msge_email = 'Orden de Compra registrada correctamente. No se encontró correo de aprobador para envío de E-mail... ';
            }            
        }
        $this->recalcula_total_oc($oc->id);
        return redirect()->route('ocs.index')->with('success', $msge_email );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\OrdenesCompra  $ordenesCompra
     * @return \Illuminate\Http\Response
     */

    public function pagado($id, $pagado){
     // $pagado trae un si o no.
        //
        $sql= OrdenesCompra::find($id);

        $sql->pagada=$pagado;

        if($sql->update()){
            return response()
                ->json(["Success" => True]);
        }
        else{
            return response()
                ->json(["Success" => False]);
        }
    }

    public function destroy_detail(Request $request)
    {
        $status = "error";
        if ($request->has('detalle_id') ){
            $oc = OcDetalle::find($request->detalle_id)->ordenes_compras_id;
            $status = OcDetalle::destroy($request->detalle_id);
            $this->recalcula_total_oc($oc);
        }
        return response()->json(["success" => $status]);
    }

    public function destroy($id)
    {
        $status = OrdenesCompra::destroy($id);
        return response()->json(["success" => $status]);
    }
}
