<?php
	$peticionAjax = true;
	require_once "../config/APP.php";

	if(isset($_POST['caja_concepto_reg']) || isset($_POST['caja_id_del']) || isset($_POST['caja_id_up'])){

		/*--------- Instancia al controlador ---------*/
		require_once "../controladores/cajaControlador.php";
		$ins_caja = new cajaControlador();

		/*--------- Agregar movimiento ---------*/
		if(isset($_POST['caja_concepto_reg'])){
			echo $ins_caja->agregar_caja_controlador();
		}

		/*--------- Eliminar movimiento ---------*/
		if(isset($_POST['caja_id_del'])){
			echo $ins_caja->eliminar_caja_controlador();
		}

		/*--------- Actualizar movimiento ---------*/
		if(isset($_POST['caja_id_up'])){
			echo $ins_caja->actualizar_caja_controlador();
		}

	}else{
		session_start(['name'=>'SPM']);
		session_unset();
		session_destroy();
		header("Location: ".SERVERURL."login/");
		exit();
	}
