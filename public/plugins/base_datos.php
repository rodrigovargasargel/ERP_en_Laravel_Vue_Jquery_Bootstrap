<?php

/**============================= ZONA HORARIA ===============================*/
date_default_timezone_set("America/Santiago");
$fecha = date("Y-m-d H:i:s");
/**============================= ZONA HORARIA ===============================*/


/**=================== DATOS CONEXION BD (Fermin Mariante)===================*/

 $servidor = "teledatacluster.cluster-cda55pkaggjk.us-east-1.rds.amazonaws.com";
$usuario = "WebGuest";
$clave = "WebGuest2020";
$base_datos = "teledata";

/*
$servidor = "localhost";
$usuario = "root";
$clave = "";
$base_datos = "teledata";
*/

$conn = new mysqli($servidor, $usuario, $clave,$base_datos);
$conn2 = new mysqli($servidor, $usuario, $clave,$base_datos);
/**=================== DATOS CONEXION BD ===================*/

?>