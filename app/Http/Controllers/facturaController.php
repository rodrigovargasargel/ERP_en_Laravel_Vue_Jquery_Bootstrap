<?php

namespace App\Http\Controllers;

use App\factura;
use App\factura_detalle;
use App\Mail\TestAmazonSes;
use App\nota_de_venta;
use App\variables_globales;
use Carbon\Carbon;
use DateTimeZone;
use Faker\Provider\DateTime;
use Illuminate\Http\Request;
use App\Helpers\uf;
use Illuminate\Support\Facades\Auth;

use App\Mail\DemoEmail;
use Illuminate\Support\Facades\Mail;
use stdClass;


class facturaController extends Controller
{

    public function facturar_nota_venta($id,$modo){
        $hoy = date('Y-m-d H:i:s');
        $nota_venta=nota_de_venta::query()->with('cliente')->with('detalle')->with('hes')->where('id','=',$id)->first();
        $Cliente=$nota_venta->cliente;
        $Tipo=$Cliente['tipo_cliente'];
        $ufi = new Uf;
        $UF = $ufi->getValue();
        $Detalles=$nota_venta;

        //dd($FacturaBsale);
        if($FacturaBsale['status'] == 1){

            //1=boleta 2=factura, les voy a setear un grupo tal como lo hace el erp antiguo en la tabla facturas
            if ($Tipo==1)
                $Grupo=1000;
            else
                $Grupo=1;
            $FacturaBsale['urlPdf'] .= '&123456';
            $urlPdf = $FacturaBsale['urlPdf'];

                $UrlPdf = $FacturaBsale['urlPdf'];
                $DocumentoId = $FacturaBsale['id'];
                $informedSii = $FacturaBsale['informedSii'];
                $responseMsgSii = $FacturaBsale['responseMsgSii'];
                $NumeroDocumento = $FacturaBsale['number'];
                // $expirationDate = date('Y-m-d', $FacturaBsale['expirationDate']);
                $expirationDate = gmdate("Y-m-d", $FacturaBsale['expirationDate']);
            if ($modo==1){
                //  Insertar Factura
                    $sql=new factura();
                    $sql->Rut=$Cliente['rut'];;
                    $sql->Grupo=$Grupo;
                    $sql->TipoFactura=$Tipo; //en el ERP antiguo este llega como parametro, no se en que se diferencia con  TipoDocumento
                    $sql->EstatusFacturacion=1;
                    $sql->DocumentoIdBsale=$DocumentoId;
                    $sql->NumeroDocumento=$NumeroDocumento;
                    $sql->UrlPdfBsale=$UrlPdf;
                    $sql->informedSiiBsale=$informedSii;
                    $sql->responseMsgSiiBsale=$responseMsgSii;
                    $sql->FechaFacturacion=NOW();
                    $sql->HoraFacturacion=NOW();
                    $sql->TipoDocumento=$Tipo;//en el ERP sntiguo este llega del array cliente[tipo_cliente]
                    $sql->FechaVencimiento=$expirationDate;
                    $sql->IVA=0.19;
                    $sql->NumeroOC=$Detalles['numero_oc'];
                    $sql->FechaOC=$Detalles['fecha_oc'];
                    $sql->Referencia=$Detalles['referencia'];
                    $sql->deleted_at=null;
                    $sql->IdUsuarioSession= Auth::user()->id;
                    $sql->CountDTE=0;
                    $sql->create_at=NOW();
                    $sql->update_at=NOW();
                    $sql->NumeroHES=$Detalles['numero_hes'];
                    $sql->FechaHES=$Detalles['fecha_hes'];

                    if ($sql->save()){
                        foreach($Detalles->detalle as $Detalle) {
                            $sql_detalle = new factura_detalle();
                            $total_con_iva=($Detalle['total']*0.19);
                            $sql_detalle->FacturaId=$sql->id;
                            $sql_detalle->Concepto=$Detalle["concepto"];
                            if(($Detalle["valor"]==null) || ($Detalle["valor"]=="")) // este if es necesario xq aun emiten notas desde el erp antiguo, y desde ahi valor es mulo y poner el valor en el precio (11/4/2020)
                                $sql_detalle->Valor=$Detalle["precio"];
                            else
                                $sql_detalle->Valor=$Detalle["valor"];
                            $sql_detalle->Descuento=$Detalle["fdescuento"];
                            $sql_detalle->Cantidad=$Detalle['cantidad'];
                            $sql_detalle->Total=$total_con_iva;
                            $sql_detalle->IdServicio;
                            $sql_detalle->Codigo=null;
                            $sql_detalle->documentDetailIdBsale=null;
                            $sql_detalle->create_at=NOW();
                            $sql_detalle->update_at=NOW();
                            $sql_detalle->delete_at=null;
                            $sql_detalle->FacturaIdTmp=null;

                            $sql_detalle->save();




                        }

                        $nota_venta->estatus_facturacion=1;
                        $nota_venta->factura_id=$sql->id;
                        $nota_venta->save();
                        $rv_estado=1; //se emitio documento real




                    }
            }
            else{
                $rv_estado=0; //se emite documento preview

            }



            $response_array['NombrePdf'] = $urlPdf;
            $response_array['status'] = 1;
            // }else{
            //     $response_array['Message'] = 'Error al obtener los datos '.$urlPdf. ' PdfContent '.$PdfContent;
            //     $response_array['status'] = 5;
            // }

        }else{
            $response_array['Message'] = $FacturaBsale['Message'];
            $response_array['status'] = 0;
            $urlPdf="";
        }

        return response()
            ->json(["Success"=>true,'arr'=>$response_array ,'url'=>$urlPdf, 'rv_estado'=>$rv_estado]);

    }

    public function enviar_documento($id_factura){
        $factura=factura::query()->with('detalle')->with('cliente')->with('cliente_contacto')->where('Id',$id_factura)->first();


        if($factura->TipoDocumento == 1){
            $TipoDocumento = 'Boleta';
        }else{
            $TipoDocumento = 'Factura';
        }
        $factura["TipoDocumento"]=$TipoDocumento;

        $Asunto = $TipoDocumento . ' #' . $factura->NumeroDocumento . ' Teledata';
        $espacios2 = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        $espacios = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        $factura["espacios"]=$espacios;
        $factura["espacios2"]=$espacios2;
        $usermail=Auth::user()->email;
        if (($usermail=="")||($usermail==null))
            $correo_destino2='teledatadte@teledata.cl';
        else
            $correo_destino2=$usermail;

        if (($factura->cliente->correo=="")||($factura->cliente->correo==null))
            $correo_destino='fpezzuto@teledata.cl';
        else
            $correo_destino=$factura->cliente->correo; //. ','.$factura->cliente->correo;

        Mail::to($correo_destino)->cc("teledatadte@teledata.cl")->bcc($correo_destino2)->send(new TestAmazonSes($factura));
       // Mail::to("rvargas@teledata.cl")->send(new DemoEmail($objDemo));
       // dd($factura->cliente_contacto);

    }



}
