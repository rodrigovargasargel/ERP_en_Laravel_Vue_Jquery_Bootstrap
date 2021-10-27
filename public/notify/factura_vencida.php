<?php
/**
 * Created by PhpStorm.
 * User: Rodrigo Vargas
 * Date: 12/6/2021
 * Time: 03:11
 */


//index.php
require("../plugins/class.phpmailer.php");
require("../plugins/class.smtp.php");
require("../plugins/base_datos.php");
$message = '';
$name = '';
$rut = '';
$email = '';
$telefono = '';
$mensaje = '';
$cc="";
$contador=0;
function clean_text($string)
{
    $string = trim($string);
    $string = stripslashes($string);
    $string = htmlspecialchars($string);
    return $string;
}




    $ip = $_SERVER["REMOTE_ADDR"];

       //    $path = 'upload/' . $_FILES["resume"]["name"];
            //    move_uploaded_file($_FILES["resume"]["tmp_name"], $path);




                /**=================== consulta de datos en BD (Rodrigo Vargas / ) ===================*/
                if ($conn->connect_error) {
                    die("Conexion fallida: " . $conn->connect_error);
                }

                $pos = strpos($rut, "-");
                $run = "";
                $digito = "";
                if($pos){
                    $rut_separado = explode("-", $rut);
                    $run = $rut_separado[0];
                    $digito = $rut_separado[1];
                }

                $sql = "select * from view_factura_vencida_hoy  where FechaPago IS NULL ";
                echo $sql;
                $result=$conn->query($sql);

                if ($result){
                    if ($result && $result->num_rows > 0) {
                        // output data of each row
                        while($row = $result->fetch_assoc()) {
                            $contador++;
                            $contactos=array();
                            $cc="";
                            $deuda=0;
                            $bandera_deuda=0;
                            $respuesta="";
                            echo "id: " . $row["Id"]. " - rut: " . utf8_encode($row["nombre"]). " " . $row["FechaPago"]. "<br>";

                            $sql2="select * from personaempresa where rut=".$row["Rut"];
                            echo $sql2;

                            $resultado=$conn->query($sql2);
                            if ($resultado){
                            $campo=$resultado->fetch_row();
                            $main_mail=$campo[6];
                           }
                          $sql3="select * from view_contactos where rut=".$row["Rut"];
                            $result3=$conn->query($sql3);
                            if ($result3 && $result3->num_rows > 0) {
                                while($row3 = $result3->fetch_assoc()) {
                                    array_push($contactos, $row3["correo2"]);
                                    $cc=$cc.", ".$row3["correo2"];
                                }
                            }




                                //$consulta4="call busca_facturas(". $row["Rut"] .")";
                                $consulta4="select * from deudas where Rut = ".$row["Rut"] . " and monto_pagado IS NULL";
                                echo $consulta4;

                                //$resultado4 = mysqli_query($conn, $consulta4);
                                $resultado4=$conn->query($consulta4);
                                echo "nnn: ".$resultado4->num_rows;
                                $num_docs=intval($resultado4->num_rows);
                                $num_docs=($num_docs - 1) ;
                                if (($resultado4) && ($resultado4->num_rows > 0)) {
                                    $respuesta= " No registra deuda";
                                    /* obtener el array de objetos */
                                    while ($fila4 = $resultado4->fetch_row()) {
                                        if ($row["NumeroDocumento"]!=$fila4["2"]) //para que no tome en cuenta el documento que vence hoy, ya que la query igual lo trae como deuda
                                        {
                                            if ((  $fila4[9]> 1000)||($fila4[9]=="")||($fila4[9]==null)){
                                                $rvdeuda=round($fila4[7], 0, PHP_ROUND_HALF_UP);
                                                $deuda= $deuda+intval($rvdeuda);
                                                $bandera_deuda=1;
                                                $nombre=$fila4[0];
                                            }

                                        }
                                    }
                                    if ($bandera_deuda==1){
                                        $deuda=round( $deuda, 0, PHP_ROUND_HALF_UP);
                                        $deuda=number_format($deuda,0,',','.');
                                        $respuesta= "<br> <text style='color: #ae1c17;'>Usted tiene ".$num_docs ." Documentos atrasados  </text></br><br> Por un Monto total de  $".$deuda;
                                    }
                                    else{
                                        $respuesta=" No tiene Deudas ";
                                    }
                                }
                                else{
                                    $respuesta= " No registra deuda";
                                }




                            $message = '<!DOCTYPE html>
                 <html lang="es">
                 <head>
                     <meta charset="UTF-8">
                     <meta name="viewport" content="width=device-width, initial-scale=1.0">
                     <meta http-equiv="X-UA-Compatible" content="ie=edge">
                     <title>Email Teledata ERP</title>
                 <style type="text/css">
                     body{
                         font-family: "Times New Roman", Times, serif;
                     }
                     h4{
                         margin-top: 5px;
                         margin-bottom: 5px;
                     }
                     .titulo{
                         max-height:50px;
                         width:100%;
                         background-color:midnightblue;
                         padding:1em;
                         text-align:center;
                         color:#fff;
                     }
 
                     .sub-titulo{
                         color: #263238;
                     }
 
                     .mensaje{
                         background-color:#F5F5F5;
                         width:100%;
                         padding:1em;
                     }
 
                     .parrafo{
                         color:#424242;
                     }
 
                     .footer{
                         background-color:#9E9E9E;
                         max-height:50px;
                         min-height: 50px;
                         width:100%;
                         padding:1em;
                         color:#ffffff;
                     }
                 </style>
                 </head>
                 <body>
                 <div class="titulo">
                     Aviso de Vencimiento DTE 
                 </div>
                 <div class="mensaje">
                     <br>
                     <p>
                     <br>Estimado Cliente '.utf8_encode($row["nombre"]).',  Destinatarios:  '.$main_mail.', '.$cc.' </br>
                     </p>
                     <br>Le recordamos que el DTE Nro <a href="'.$row["UrlPdfBsale"].'" target="_blank">   '.$row["NumeroDocumento"].' </a>, Por un monto de $ <a href="'.$row["UrlPdfBsale"].'" target="_blank"> '.number_format( $row["monto"],0,',','.').' </a>  Vence hoy.</br> 
                     </p>
                     <p>
                     <p> Deuda anterior: '.$respuesta.'</p>
                     <br>
                      Favor regularizar el pago para evitar la suspensión de sus servicios
                    </br>
                     <br>
                     Si al momento de recibir este mail usted ya pagó esta cuenta, le pedimos no considerarlo.
                    </br>
                        Ante cualquier duda o consulta nos puede escribir al siguiente correo: pagos@teledata.cl o contactarnos a los teléfonos: +65 2566600, Opción 1. 
                    </b>
                     </p>
                     <p><b>Muchas Gracias,</b></p>
                     <p>Área Comercial Teledata  </p>
                 </div>
                  
                 <p></p>
                <!--<h3> Datos del DTE Vencido que se pueden incluir en el correo</h3>
                <table border="1" width="100%" cellpadding="5" cellspacing="5">
                        <tr>
                            <td style="padding-left:10px;" width="30%">Nombre</td>
                            <td style="padding-left:10px;" width="70%">'.utf8_encode($row["nombre"]).'</td>
                        </tr>
                        <tr>
                            <td style="padding-left:10px;" width="30%">RUT</td>
                            <td style="padding-left:10px;" width="70%">'.$row["Rut"].'</td>
                        </tr>
                        <tr>
                            <td style="padding-left:10px;" width="30%">Email</td>
                            <td style="padding-left:10px;" width="70%">'.$row["email"].'</td>
                        </tr>
                          <tr>
                            <td style="padding-left:10px;" width="30%">Numero DTE Vencido</td>
                            <td style="padding-left:10px;" width="70%">'.$row["NumeroDocumento"].'</td>
                        </tr>
                        <tr>
                            <td style="padding-left:10px;" width="30%">Fecha Emision</td>
                            <td style="padding-left:10px;" width="70%">'.$row["FechaFacturacion"].'</td>
                        </tr>
                        <tr>
                            <td style="padding-left:10px;" width="30%">Fecha Vencimiento</td>
                            <td style="padding-left:10px;" width="70%">'.$row["FechaVencimiento"].'</td>
                        </tr>
                      
                       
                        <tr>
                            <td style="padding-left:10px;" width="30%">Link DTE</td>
                            <td style="padding-left:10px;" width="70%">'.$row["UrlPdfBsale"].'</td>
                        </tr>
                    </table>-->
                    <div class="footer">
                     E-mail generado de forma automática por el sistema Teledata ERP, por favor no responda a este mensaje.
                 </div>
                 </body>
                 </html>';


                            echo $message;

                            // ############# ENVIO DE CORREO ##########################
                            $mail = new PHPMailer();
                            $mail->IsSMTP();	                            //Sets Mailer to send message using SMTP
                            $mail->SMTPAuth = true; 		  				//Sets SMTP authentication. Utilizes the Username and Password variables
                            $mail->Port = '587';							//Sets the default SMTP server port
                            //Sets the SMTP hosts of your Email hosting, this for gmail
                            //El puerto 587 es soportado por la mayoría de los servidores SMTP y es útil para conexiones no encriptadas (sin TLS)
                            $mail->SMTPSecure = 'tls';		                //Definmos la seguridad como TLS
                            //Usar autenticación SMTP
                            $mail->SMTPOptions = array(
                                'ssl' => array('verify_peer' => false,'verify_peer_name' => false,'allow_self_signed' => true)
                            );//opciones para "saltarse" comprobación de certificados (hace posible del envío desde localhost)
                            //Esto es para activar el modo depuración. En entorno de pruebas lo mejor es 2, en producción siempre 0
                            // 0 = off (producción)
                            // 1 = client messages
                            // 2 = client and server messages
                            $mail->SMTPDebug  = 0;
                            $mail->CharSet = 'UTF-8';
                            $mail->Host = 'smtp.gmail.com';


                            $mail->Username = 'factibilidades@teledata.cl';		//Sets SMTP username
                            $mail->Password = '7stplusft';					//Sets SMTP password
                            $mail->setFrom('no-reply@gmail.com', 'no-reply Factibilidades Teledata');
                            $mail->From = "teledatadte@teledata.cl";					//Sets the From email address for the message
                            $mail->FromName = "Teledata";				//Sets the From name of the message
                            $destinatario = 'rvargas@teledata.cl';
                            $ArrayCopiados = array();
                            $copiados = 'rvargas@teledata.cl, fpezzuto@teledata.cl, sergio@teledata.cl,  iposech@teledata.cl, fsanchez@teledata.cl, esalas@teledata.cl';
                            //$copiados = 'varas.argel@gmail.com, rodrigo.vargas.ipla@gmail.com';
                            $ArrayCopiados = explode(", ", $copiados);

                            //Para enviar un correo formateado en HTML lo cargamos con la siguiente función. Si no, puedes meterle directamente una cadena de texto.
                            $mail->MsgHTML($message);
                            //Y por si nos bloquean el contenido HTML (algunos correos lo hacen por seguridad) una versión alternativa en texto plano (también será válida para lectores de pantalla)
                            $mail->AltBody = $message;
                            $mail->WordWrap = 50;							//Sets word wrapping on the body of the message to a given number of characters
                            $mail->IsHTML(true);							//Sets message type to HTML
                            //    	$mail->AddAttachment($path);					//Adds an attachment from a path on the filesystem
                            $mail->Subject = 'Aviso vencimiento DTE';				//Sets the Subject of the message
                            $mail->Body = $message;							//An HTML or plain text message body
                            $mail->AddAddress($destinatario);               //Adds a "To" address
                            foreach($ArrayCopiados as $copiado){
                                $mail->addCC($copiado);
                            }


                            $mail->Send();

                        }
                    } else {
                        echo "0 results".$result->num_rows;
                    }
                } //$result
                else  //$result
                {
                    echo "Error ". $conn->error;
                }
                    $conn->close();



/*
                $mail = new PHPMailer();
                $mail->IsSMTP();	                            //Sets Mailer to send message using SMTP
                $mail->SMTPAuth = true; 						//Sets SMTP authentication. Utilizes the Username and Password variables
                $mail->Port = '587';							//Sets the default SMTP server port
                //Sets the SMTP hosts of your Email hosting, this for gmail
                //El puerto 587 es soportado por la mayoría de los servidores SMTP y es útil para conexiones no encriptadas (sin TLS)
                $mail->SMTPSecure = 'tls';		                //Definmos la seguridad como TLS
                //Usar autenticación SMTP
                $mail->SMTPOptions = array(
                    'ssl' => array('verify_peer' => false,'verify_peer_name' => false,'allow_self_signed' => true)
                );//opciones para "saltarse" comprobación de certificados (hace posible del envío desde localhost)
                //Esto es para activar el modo depuración. En entorno de pruebas lo mejor es 2, en producción siempre 0
                // 0 = off (producción)
                // 1 = client messages
                // 2 = client and server messages
                $mail->SMTPDebug  = 0;
                $mail->CharSet = 'UTF-8';
                $mail->Host = 'smtp.gmail.com';


                $mail->Username = 'factibilidades@teledata.cl';		//Sets SMTP username
                $mail->Password = '7stplusft';					//Sets SMTP password
                $mail->setFrom('no-reply@gmail.com', 'no-reply Factibilidades Teledata');
                $mail->From = $email_clear;					//Sets the From email address for the message
                $mail->FromName = $name_clear;				//Sets the From name of the message
                $destinatario = 'esalas@teledata.cl';
                $ArrayCopiados = array();
                $copiados = 'fpezzuto@teledata.cl, sergio@teledata.cl, kvalderas@teledata.cl, rvargas@teledata.cl, iposech@teledata.cl, fsanchez@teledata.cl';
                //  $copiados = 'rvargas@teledata.cl, rodrigo.vargas.ipla@gmail.com';
                $ArrayCopiados = explode(", ", $copiados);

                //Para enviar un correo formateado en HTML lo cargamos con la siguiente función. Si no, puedes meterle directamente una cadena de texto.
                $mail->MsgHTML($message);
                //Y por si nos bloquean el contenido HTML (algunos correos lo hacen por seguridad) una versión alternativa en texto plano (también será válida para lectores de pantalla)
                $mail->AltBody = $message;
                $mail->WordWrap = 50;							//Sets word wrapping on the body of the message to a given number of characters
                $mail->IsHTML(true);							//Sets message type to HTML
                //    	$mail->AddAttachment($path);					//Adds an attachment from a path on the filesystem
                $mail->Subject = 'Solicitud de factibilidad';				//Sets the Subject of the message
                $mail->Body = $message;							//An HTML or plain text message body
                $mail->AddAddress($destinatario);               //Adds a "To" address
                foreach($ArrayCopiados as $copiado){
                    $mail->addCC($copiado);
                }









                //RESPUESTA AUTOMÁTICA


                $mail2 = new PHPMailer();
                $mail2->IsSMTP();	                            //Sets Mailer to send message using SMTP
                $mail2->SMTPAuth = true; 						//Sets SMTP authentication. Utilizes the Username and Password variables
                $mail2->Port = '587';							//Sets the default SMTP server port
                //Sets the SMTP hosts of your Email hosting, this for gmail
                //El puerto 587 es soportado por la mayoría de los servidores SMTP y es útil para conexiones no encriptadas (sin TLS)
                $mail2->SMTPSecure = 'tls';		                //Definimos la seguridad como TLS
                //Usar autenticación SMTP
                $mail2->SMTPOptions = array(
                    'ssl' => array('verify_peer' => false,'verify_peer_name' => false,'allow_self_signed' => true)
                );//opciones para "saltarse" comprobación de certificados (hace posible del envío desde localhost)
                //Esto es para activar el modo depuración. En entorno de pruebas lo mejor es 2, en producción siempre 0
                // 0 = off (producción)
                // 1 = client messages
                // 2 = client and server messages
                $mail2->SMTPDebug  = 2;
                $mail2->CharSet = 'UTF-8';
                $mail2->Host = 'smtp.gmail.com';


                $mail2->Username = 'factibilidades@teledata.cl';		//Sets SMTP username
                $mail2->Password = '7stplusft';					//Sets SMTP password
                $mail2->setFrom('no-reply@gmail.com', 'no-reply Factibilidades Teledata');
                $mail2->From = 'factibilidades@teledata.cl';					//Sets the From email address for the message
                $mail2->FromName = 'Teledata Web';				//Sets the From name of the message
                $destinatario2 = $email_clear;
                $ArrayCopiados2 = array();
                $copiados2 = 'factibilidades@teledata.cl, kvalderas@teledata.cl, fpezzuto@teledata.cl, esalas@teledata.cl, iposech@teledata.cl, fsanchez@teledata.cl';
                $ArrayCopiados2 = explode(", ", $copiados2);

                //Para enviar un correo formateado en HTML lo cargamos con la siguiente función. Si no, puedes meterle directamente una cadena de texto.
                $mail2->MsgHTML($respuesta_automatica);
                //Y por si nos bloquean el contenido HTML (algunos correos lo hacen por seguridad) una versión alternativa en texto plano (también será válida para lectores de pantalla)
                $mail2->AltBody = $respuesta_automatica;
                $mail2->WordWrap = 50;							//Sets word wrapping on the body of the message to a given number of characters
                $mail2->IsHTML(true);							//Sets message type to HTML
                //    	$mail->AddAttachment($path);					//Adds an attachment from a path on the filesystem
                $mail2->Subject = 'Respuesta a Solicitud de factibilidad';				//Sets the Subject of the message
                $mail2->Body = $respuesta_automatica;							//An HTML or plain text message body
                $mail2->AddAddress($destinatario2);               //Adds a "To" address
                foreach($ArrayCopiados2 as $copiado){
                    $mail2->addBCC($copiado);
                }

                //RESPUESTA AUTOMÁTICA








                if( $mail->Send() && $mail2->Send())								//Send an Email. Return true on success or false on error
                {

                    echo $message = '<div class="alert alert-success text-center">Datos enviados Exitosamente.</div><hr><div class="alert alert-info">'.$message_muestra.'</div>';
                    //            unlink($path);
                }
                else
                {
                    echo $message = '<div class="alert alert-danger text-center">Error al intentar enviar los datos '.$mail->ErrorInfo().'</div>';
                }


*/

?>
