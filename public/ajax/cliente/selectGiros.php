<?php
	//require_once('../../class/methods_global/methods.php');
    require_once('../../methods/Method.php');
	$query = 'SELECT
	id,
	nombre
	FROM
	giros
	ORDER BY
	nombre';
	$run = new Method;
	$data = $run->select($query);
	if (count($data) > 0) {
		$list ='<option value="">Seleccione...</option>';
		for ($i=0; $i < count($data); $i++) {
			$list.= '<option value="'.$data[$i]['id'].'">'.$data[$i]['nombre'].'</option>';
		}
		echo $list;
	}else{
		echo '<option value="">Seleccione...</option>';
	}
 ?>