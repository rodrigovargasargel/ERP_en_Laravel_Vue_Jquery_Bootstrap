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
$hoy = date('Y-m-d H:i:s');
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

                $sql = "select * from personaempresa  ";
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
                            echo "id: " . utf8_encode($row["id"]). " - nombre: " . utf8_encode($row["nombre"]). " rut: ".utf8_encode($row["rut"])." <br>";

                            $sql2="select * from personaempresa where rut=".utf8_encode($row["rut"]);
                            echo $sql2;

                            $resultado=$conn->query($sql2);
                            if ($resultado){
                            $campo=$resultado->fetch_row();
                            $main_mail=$campo[6];
                           }
                          $sql3="select * from view_contactos where rut=".utf8_encode($row["rut"]);
                            $result3=$conn->query($sql3);
                            if ($result3 && $result3->num_rows > 0) {
                                while($row3 = $result3->fetch_assoc()) {
                                    array_push($contactos, $row3["correo2"]);
                                    $cc=$cc.", ".$row3["correo2"];
                                }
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
                         background-color:#F5BDE6;
                         padding:1em;
                         text-align:center;
                         color:#09285B;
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
                     Actualización Números de Atención
                 </div>
                 <div class="mensaje">
                     <br>
                     <p>
                     
                     </p>
                     <br>
                            Estimado Cliente,
                            <br><br>

                            En Teledata Chile, trabajamos constantemente para ofrecer el mejor servicio. Por ello, queremos informarle que hemos actualizado nuestros números telefónicos de atención al cliente. <br>

A partir de ahora, puede contactarnos a través de los siguientes números:
                     </br> 
                     </p>
                     <p>+56 65 287 0300</p>
                     <p>+56 9 8153 4249</p>
                     <br>
                     Le recordamos que también puede comunicarse con nosotros a través de nuestro correo electrónico asistencia@teledata.cl o mediante nuestro sitio web https://home.teledata.cl/
                      <br>  
                      Agradecemos su comprensión y quedamos a su disposición para cualquier consulta. <br> Saludos cordiales.

                    </br>
                                       
                 <p></p>
               
                    <div class="footer">
                     E-mail generado de forma automática por el sistema Teledata, por favor no responda a este mensaje.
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
                            $mail->setFrom('no-reply@gmail.com', 'no-reply Clientes Teledata');
                            $mail->From = "ndiaz@teledata.cl";					//Sets the From email address for the message
                            $mail->FromName = "Teledata";				//Sets the From name of the message
                            $destinatario = $main_mail;
                            //$destinatario = 'rvargas@teledata.cl';;
                            $ArrayCopiados = array();
                            //$copiados = 'rvargas@teledata.cl, fpezzuto@teledata.cl, sergio@teledata.cl,  iposech@teledata.cl';
                            $copiados = 'rvargas@teledata.cl';
                            $ArrayCopiados = explode(", ", $copiados);

                            //Para enviar un correo formateado en HTML lo cargamos con la siguiente función. Si no, puedes meterle directamente una cadena de texto.
                            $mail->MsgHTML($message);
                            //Y por si nos bloquean el contenido HTML (algunos correos lo hacen por seguridad) una versión alternativa en texto plano (también será válida para lectores de pantalla)
                            $mail->AltBody = $message;
                            $mail->WordWrap = 50;							//Sets word wrapping on the body of the message to a given number of characters
                            $mail->IsHTML(true);							//Sets message type to HTML
                            //    	$mail->AddAttachment($path);					//Adds an attachment from a path on the filesystem
                            $mail->Subject = 'Actualización Números de Atención';				//Sets the Subject of the message
                            $mail->Body = $message;							//An HTML or plain text message body
                            $mail->AddAddress($destinatario);               //Adds a "To" address
                            foreach($ArrayCopiados as $copiado){
                                $mail->addCC($copiado);
                            }


                           $mail->Send();
                                


                            $insert="insert into mail_envios_cobranzas (mail_envios_cobranzas.rut, mail_envios_cobranzas.nombre, mail_envios_cobranzas.mail, mail_envios_cobranzas.fecha_envio) values  ( ".$row["rut"] . ", '".$row["nombre"]."','".$main_mail."', '".$hoy."' )
                            ";

                            $insertar_pico=$conn->query($insert);

                            
                            echo $insert;
                            echo "</br> copiados: ".$cc;
                            echo "</br>";

                        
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

            


?>
