<?php 

include("../../class/methods_global/Method.php");

$Global = new Method();
$correo = $Global->verificarCorreo($_POST['CorreoVerificador']);
echo json_encode($correo);
	
?>   