<?php 

	include("../../class/TareaClass.php");

	$Tarea = new Tarea();
	$Tarea->showTarea($_POST['id']);
	
?>     