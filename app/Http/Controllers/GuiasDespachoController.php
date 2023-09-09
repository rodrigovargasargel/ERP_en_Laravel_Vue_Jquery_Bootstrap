<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use DB;
use DataTables;

use App\producto;
use App\variables_globales;
use App\Models\Cliente;
use App\Models\GuiasDetalle;
use App\Models\GuiasDespacho;
use App\Models\TicketOt;
use App\Models\TicketOtEquipo;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Auth;

class GuiasDespachoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $fecha = date('d-m-Y');
        $tipo_guias = GuiasDespacho::availableTypes();
        $clientes = Cliente::query()->orderBy('nombre', 'asc')->get();

        $productos = producto::with(['modelo', 'marca'])
                            ->select('id', 'mantenedor_marca_id', 'mantenedor_modelo_id', 'codigo_barra', 'descripcion')
                            ->orderBy('codigo_barra')->get();
        $data = [];
        foreach ($productos as $key => $value) {
            $data[] = ['id'=> $value->id, 'nombre'=> @$value->marca->nombre." ".@$value->modelo->nombre];
        }
        return view('guias.index', ['clientes' => $clientes, 'fecha' => $fecha, 
                                    'tipo_guias' => $tipo_guias, 'equipos'=>$data]);
    }


    public function dataGuias($estado='')
    {
        $data = DB::table('guias_despacho AS gd')->select('gd.id', 'gd.fecha', 'nro_guia', 'id_guide_bsale', 'p.nombre', 'gd.rut', 'tipo_guia', 'ticket_ot_id', 'direccion_destino',
                                                    'gd.destinatario', 'comuna_destino', DB::raw('COUNT(gdet.guias_despacho_id) AS detalles, ot.ticket_id'), 'gd.urlPDF' )
                                                ->leftJoin('guias_detalle AS gdet','gd.id','=','gdet.guias_despacho_id')
                                                ->leftJoin('ticket_ot AS ot','gd.ticket_ot_id','=','ot.id')
                                                ->join('personaempresa AS p','gd.rut','=','p.id')
                                                ->groupBy('gd.id')->get();
        return DataTables::of($data)
            ->editColumn('nombre', function ($row) {
                return $row->nombre.' <a class="fa fa-eye verCliente" attr="'.$row->rut.'" title="VER DATOS DEL CLIENTE"></a>';
            })
            ->editColumn('detalles', function ($row) {
                return $row->detalles.' <a class="fa fa-eye detalleGD" nro_gd="'.$row->nro_guia.'" attr="'.$row->id.'" title="VER"></a>';
            })
            ->editColumn('tipo_guia', function ($row) {
                return GuiasDespacho::getTipoGuia($row->tipo_guia);
            })
            ->addColumn('opciones', function ($a)  {
                $to_return = "";
                if(($a->nro_guia == "") || ($a->nro_guia == NULL)){
                    $to_return .= '<a class="btn-sm fa fa-edit fa-lg" onclick="modalFormulario('.$a->id.')" title="MODIFICAR"></a>';
                    if ($a->detalles > 0) {
                        $to_return .= ' | <a class="generaPdf btn-sm fa fa-eye fa-lg" href="'.route('guia.send_guia_bsale', [$a->id,0]).'" target=”_blank” gd="'.$a->id.'" title="GENERAR PDF BORRADOR"></a> | 
                                    <a class="generaPdf btn-sm fa fa-paper-plane fa-lg" href="'.route('guia.send_guia_bsale', [$a->id,1]).'" target=”_blank” gd="'.$a->id.'" title="GENERAR GUIA PDF SII"></a>';
                    }
                    
                } elseif (($a->urlPDF != "") && ($a->urlPDF != NULL)){
                    $to_return .= '<a class="btn-sm fa fa-file-pdf-o fa-lg" href="'.$a->urlPDF.'" target=”_blank”  title="VER GUIA PDF SII"></a>';
                } else {
                    $to_return .= '<a class="btn-sm fa fa-file-pdf-o fa-lg" href="'.route('guia.get_guia_pdf_bsale', $a->id_guide_bsale).'" target=”_blank”  title="GUIA PDF SII"></a>';
                }

                return $to_return;
            })
            ->rawColumns(['nombre','detalles','opciones'])->make(true);
    }


    public function detalle($id)
    {
        $data = GuiasDetalle::select('id', 'cantidad', 'productos_id', 'observaciones', 'valor')
                                ->where('guias_despacho_id', $id)->get();
        return DataTables::of($data)
                    ->editColumn('valor', function ($row) {
                        if ($row->valor > 999) {
                            $row->valor = number_format($row->valor, 2, ',', '.');
                        }
                        return $row->valor;
                    }) ->editColumn('productos_id', function ($t) {
                        return @$t->productos->marca->nombre." " .@$t->productos->modelo->nombre;
                    })->make(true);
    }


    public function get_guias_bsale(){

        $variables_globales = variables_globales::query()->get();
        $access_token = $variables_globales[0]['token_produccion'];
        //$access_token = $variables_globales[0]['token_prueba'];

        $url = 'https://api.bsale.cl/v1/shippings.json?limit=5&offset=53';

        //$url = 'https://api.bsale.cl/v1/products.json?limit=5&offset=0';
        // Inicia cURL
        $session = curl_init($url);

        // Indica a cURL que retorne data
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);

        // Configura cabeceras
        $headers = array(
            'access_token: ' . $access_token,
            'Accept: application/json',
            'Content-Type: application/json'
        );
        curl_setopt($session, CURLOPT_HTTPHEADER, $headers);

        // Ejecuta cURL
        $response = curl_exec($session);

        // Cierra la sesión cURL
        curl_close($session);

        //Esto es sólo para poder visualizar lo que se está retornando
        $guiaBsale = json_decode($response, true);

        return $guiaBsale;
    }

    public function get_guia_detalle_bsale($id){

        $variables_globales = variables_globales::query()->get();
         $access_token = $variables_globales[0]['token_produccion'];
        //$access_token = $variables_globales[0]['token_prueba'];

        //$url='https://api.bsale.cl/v1/shippings/'.(int)$id.'/details.json';
        $url='https://api.bsale.cl/v1/documents/'.(int)$id.'/details.json';

        $headers = array(
            'access_token: ' . $access_token,
            'Accept: application/json',
            'Content-Type: application/json'
        );

        // Inicia cURL
        $session = curl_init($url);

        // Indica a cURL que retorne data
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);

        // Configura cabeceras
        curl_setopt($session, CURLOPT_HTTPHEADER, $headers);

        // Ejecuta cURL
        $response = curl_exec($session);

        // Cierra la sesión cURL
        curl_close($session);

        //Esto es sólo para poder visualizar lo que se está retornando
        $guiaBsale = json_decode($response, true);

        return $guiaBsale;
    }

    public function get_guia_pdf_bsale($id, $tipo){

        $variables_globales = variables_globales::query()->get();
        if ($tipo==1)
        $access_token = $variables_globales[0]['token_produccion'];
        else 
        $access_token = $variables_globales[0]['token_prueba'];
        //$access_token = $variables_globales[0]['token_produccion'];
        //$access_token = $variables_globales[0]['token_prueba'];

        $url='https://api.bsale.cl/v1/documents/'.(int)$id.'.json';
        $headers = array(
            'access_token: ' . $access_token,
            'Accept: application/json',
            'Content-Type: application/json'
        );

        // Inicia cURL
        $session = curl_init($url);

        // Indica a cURL que retorne data
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);

        // Configura cabeceras
        curl_setopt($session, CURLOPT_HTTPHEADER, $headers);

        // Ejecuta cURL
        $response = curl_exec($session);

        // Cierra la sesión cURL
        curl_close($session);

        //Esto es sólo para poder visualizar lo que se está retornando
        $guiaBsale = json_decode($response, true);
        if (isset($guiaBsale["urlPdf"])) {
            $guide = GuiasDespacho::where('id_guide_bsale', $id)->first();
            if (isset($guide->id)) {
                $guide->urlPDF = $guiaBsale["urlPdf"];
                $guide->save();
            }
            return redirect($guiaBsale["urlPdf"]);
        } else {
            return "No se encontró documento solicitado o no se pudo cargar";
        }
        
        
    }


    public function validar_guia($id){
        $detalle = GuiasDetalle::where('guias_despacho_id', $id)->get();

        $ok = "SI";
        if ( !$detalle || $detalle->count() < 1) {
            $ok = "NO";
        }
        foreach ($detalle as $det) {
            if (!$det->cantidad || !$det->valor) {
                $ok = "NO";
            }
        }
        return response()->json([
            'data'=>$ok
        ], 200);
    }


    public function get_client_data($id,$tipo=0){  /// tipo es para diferenciar la respuesta del front  a la del controller

        $cliente = DB::table('personaempresa AS p')->selectRaw('CONCAT(rut, "-", dv) AS rut, c.nombre AS ciudad, giro, p.nombre, direccion, correo')
                                ->leftJoin('ciudades AS c','p.ciudad','=','c.id')
                                ->where('p.id', $id);
                                
        if ($tipo == 0) {
            return $cliente->first();
        } else {
            return DataTables::of($cliente->get())->make(true); 
        }
        
    }

    public function send_guia_bsale($id, $tipo){  // tipo es borrador o definitiva

        $variables_globales = variables_globales::query()->get();
        if ($tipo==1)
        $access_token = $variables_globales[0]['token_produccion'];
        else 
        $access_token = $variables_globales[0]['token_prueba'];

        //dd ($access_token);
        $url='https://api.bsale.cl/v1/shippings.json';

        // Configura cabeceras
        $headers = array(
            'access_token: ' . $access_token,
            'Accept: application/json',
            'Content-Type: application/json'
        );

        $data = GuiasDespacho::find($id);
        $detalle = GuiasDetalle::where('guias_despacho_id', $id)->get();
        $cliente = $this->get_client_data($data->rut);

        $details = [];

        foreach ($detalle as $det) {
            $d = [
                "quantity" => $det->cantidad,
                "comment" => @$det->productos->marca->nombre." ".@$det->productos->modelo->nombre.
                " - ".$det->observaciones,
                "netUnitValue" => $det->valor,
            ];
            array_push($details,$d);
        }

        $body = array(
            "documentTypeId" => 7,
            "officeId" => 1,
            "emissionDate" => time(),
            "shippingTypeId" => 5,
            "municipality" => $data->comuna_destino,
            "city" => $data->comuna_destino,
            "address" => $data->direccion_destino,
            "declareSii" => $tipo,    // 0 = borrador    1 = definitiva
            "recipient" => $data->destinatario,
            "details" => $details,                          
            "client" => [                                       
                "code" => $cliente->rut,
                "municipality" => $cliente->ciudad != null ? $cliente->ciudad : "Puerto Varas",
                "activity" => $cliente->giro,
                "company" => $cliente->nombre,
                "city" =>  $cliente->ciudad != null ? $cliente->ciudad : "Puerto Varas",
                "email" => $cliente->correo,
                "address" => $cliente->direccion,

                // estos son los datos teledata
                /* "code" => "76722248-3",
                "municipality" => "Puerto Varas",
                "activity" => "Telecomunicaciones",
                "company" => "Teledata Chile SpA",
                "city" => "PUERTO VARAS",
                "email" => "informatico.alvarado@gmail.com",
                "address" => "Terraplén 675" */
            ]
        );
        //dd($body);
        //hola 
        // Inicia cURL
        $session = curl_init($url);

        // Indica a cURL que retorne data
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);

        // Configura cabeceras
        curl_setopt($session, CURLOPT_HTTPHEADER, $headers);

        // Indica que se va ser una petición POST
        curl_setopt($session, CURLOPT_POST, true);

        // Parsea a JSON
        $dataToSend = json_encode($body);

        // Agrega parámetros
        curl_setopt($session, CURLOPT_POSTFIELDS, $dataToSend);

        // Ejecuta cURL
        $response = curl_exec($session);

        // // Cierra la sesión cURL
        curl_close($session);

        //Esto es sólo para poder visualizar lo que se está retornando
        $respuesta = json_decode($response, true);
        //dd($respuesta);

        if (($tipo == 1) && (isset($respuesta["guide"]["id"]))) {
            $data->id_bsale = $respuesta["id"];
            $data->id_guide_bsale = $respuesta["guide"]["id"];
            $data->nro_guia = $respuesta["guide"]["number"];
            $data->save();
        }
        
        if (isset($respuesta["guide"]["id"])) {
            return redirect('/guia/get_guia_pdf_bsale/'.$respuesta["guide"]["id"].'/'.$tipo);
        } else {
            return "No se generó guia, revise que los valores  no esten en cero ...";
        }
        

       // dd($respuesta);

       /* $response = Http::post($url, [
            'Headers' => $headers,
            'Body' => $body
        ])->json();
        dd($request);
        */
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }


    /**
     * Store a newly guide.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'rut'=>'required',
            'fecha'=>'required',
            'tipo_guia'=>'required',
        ]);

        $request['usuarios_id'] = Auth::user()->id;
        $data = GuiasDespacho::create($request->except(['_method','_token']));

        return response()->json([
            'data'=>$data->only('id')
        ], 200);
    }

    /**
     * Store a newly guide detail in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store_detalle(Request $request)
    {
        $request->validate([
            'guias_despacho_id'=>'required',
            'cantidad'=>'required',
            'observaciones'=>'required_without:equipo',
            'valor'=>'required',
        ]);
        $request['productos_id'] = $request['equipo'];
        $data = GuiasDetalle::create($request->except(['_method','_token','equipo']));
        return response()->json([
            'data'=>$data->only('id')
        ], 200);
    }


    /**
     * Generate a newly guide from ots.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guia_desde_ot($id)
    {
        $ot = TicketOt::find($id);
        if (isset($ot->id)) {
            $equipos = TicketOtEquipo::select('id', 'equipo_id', 'cantidad', 'entregado')->where('ticket_ot_id', $id)->get();
            if ($equipos->count() > 0) {
                // crear encabezado de la guia
                $gd = new GuiasDespacho;
                $gd->usuarios_id = Auth::user()->id;
                $gd->rut = @$ot->tickets->cliente_id;
                $gd->fecha = date("Y-m-d");
                $gd->tipo_guia = 5;
                $gd->ticket_ot_id = $id; // aquí voy a guardar el id de ot

                $gd->destinatario = (isset($ot->tickets->servicios->Contacto) && ($ot->tickets->servicios->Contacto != null) && ($ot->tickets->servicios->Contacto != '')) ? 
                                       @$ot->tickets->servicios->Contacto : @$ot->tickets->clientes->contacto;
                $gd->direccion_destino = (isset($ot->tickets->servicios->Direccion) && ($ot->tickets->servicios->Direccion != null) && ($ot->tickets->servicios->Direccion != '')) ?
                                        @$ot->tickets->servicios->Direccion : @$ot->tickets->clientes->direccion;
                $gd->comuna_destino = @$ot->tickets->clientes->ciudades->nombre;
                $gd->save();

                //crear el detalle de la guia
                foreach ($equipos as $request) {
                    $detalle = new GuiasDetalle;
                    $detalle->guias_despacho_id = $gd->id;
                    $detalle->productos_id = $request->equipo_id;
                    $detalle->cantidad = $request->cantidad;
                    $detalle->valor = 0;
                    $detalle->save();
                }

                return redirect('/guias');
            } else {
                return "OT No tiene detalle";
            }

        } else {
            return "No se encuentra OT";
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
        $data = GuiasDespacho::find($id);
        $detalle = GuiasDetalle::where('guias_despacho_id', $id)->get(); //->where('activo', 1)
        $data->detalle = $detalle;

        return response()->json([
            'data'=>$data->toArray()
        ], 200);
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
        $request->validate([
            'rut'=>'required',
            'fecha'=>'required',
            'tipo_guia'=>'required',
        ]);
        $gd = GuiasDespacho::find($id);
        $gd->usuarios_id = Auth::user()->id;
        if ($gd->rut != $request['rut']) $gd->rut = $request['rut'];
        if ($gd->fecha != $request['fecha']) $gd->fecha = $request['fecha'];
        if ($gd->tipo_guia != $request['tipo_guia']) $gd->tipo_guia = $request['tipo_guia'];
        if ($gd->destinatario != $request['destinatario']) $gd->destinatario = $request['destinatario'];
        if ($gd->comuna_destino != $request['comuna_destino']) $gd->comuna_destino = $request['comuna_destino'];
        if ($gd->direccion_destino != $request['direccion_destino']) $gd->direccion_destino = $request['direccion_destino'];
        $gd->save();

        return response()->json([
            'data'=>$gd->only('id')
        ], 200);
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
            'guias_despacho_id'=>'required',
            'cantidad'=>'required',
            'valor'=>'required',
        ]);
        $detalle = GuiasDetalle::find($id);
        $detalle->productos_id = $request['equipo'];
        $detalle->cantidad = $request['cantidad'];
        $detalle->observaciones = $request['observaciones'];
        $detalle->valor = $request['valor'];
        $detalle->save();
        return response()->json([
            'data'=>$detalle->only('id')
        ], 200);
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


    /**
     * Remove the specified detail resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy_detalle( $id)
    {
        $detalle = GuiasDetalle::find($id);
        if(isset($detalle->id)){
            $det = GuiasDetalle::find($id)->delete();
            return response()->json([
                'data'=>$detalle->only('id')
            ], 200);
        } else {
            return response()->json([
                'data'=>['id' => 0]
            ], 200);
        }
    }


}
