$mail = new PHPMailer();
                                    $mail->IsSMTP();	                            //Sets Mailer to send message using SMTP
                                    $mail->SMTPAuth = true;							//Sets SMTP authentication. Utilizes the Username and Password variables
                                    $mail->Port = '587';							//Sets the default SMTP server port
                                    $mail->SMTPSecure = 'tls';		                //Definmos la seguridad como TLS
                                    $mail->SMTPAuth = true;                         //Usar autenticación SMTP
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
                                    //Sets the SMTP hosts of your Email hosting, this for gmail
                                    //El puerto será el 465 ya que usamos encriptación TLS
                                    //El puerto 587 es soportado por la mayoría de los servidores SMTP y es útil para conexiones no encriptadas (sin TLS)


                                    $mail->Username = 'factibilidades@teledata.cl';		//Sets SMTP username
                                    $mail->Password = '7stplusft';					//Sets SMTP password
                                    $mail->setFrom('no-reply@teledatadte.cl', 'no-reply Contacto Teledata');



                                    MAIL_DRIVER=smtp
MAIL_HOST=email-smtp.us-east-1.amazonaws.com
MAIL_PORT=587
MAIL_USERNAME=AKIA3ER4S2XM6IYRQBMB
MAIL_PASSWORD=BCAxGUFH0Ajpr1Rivf4NGt5ysBTeM3S26+3x3j/WHCXa
MAIL_ENCRYPTION=TLS
MAIL_FROM_ADDRESS=teledatadte@teledata.cl
MAIL_FROM_NAME=Teledata