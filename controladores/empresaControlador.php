<?php
	if($peticionAjax){
		require_once "../modelos/empresaModelo.php";
	}else{
		require_once "./modelos/empresaModelo.php";
	}

	class empresaControlador extends empresaModelo{

		/*--------- Controlador datos empresa ---------*/
		public function datos_empresa_controlador(){
			return empresaModelo::datos_empresa_modelo();
		}

		/*--------- Controlador agregar empresa ---------*/
		public function agregar_empresa_controlador(){
			$nombre=mainModel::limpiar_cadena($_POST['empresa_nombre_reg']);
			$email=mainModel::limpiar_cadena($_POST['empresa_email_reg']);
			$telefono=mainModel::limpiar_cadena($_POST['empresa_telefono_reg']);
			$direccion=mainModel::limpiar_cadena($_POST['empresa_direccion_reg']);

			if($nombre=="" || $email=="" || $telefono=="" || $direccion==""){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has llenado todos los campos que son obligatorios",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ. ]{1,70}",$nombre)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El NOMBRE DE LA EMPRESA no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"Ha ingresado un correo no válido",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9()+]{8,20}",$telefono)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El TELÉFONO no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{1,190}",$direccion)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"La DIRECCIÓN no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			$check_empresa=mainModel::ejecutar_consulta_simple("SELECT empresa_id FROM empresa");
			if($check_empresa->rowCount()>=1){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"Ya existe una empresa registrada, solo puedes actualizar sus datos",
					"Tipo"=>"error"
				]);
				exit();
			}

			$datos_empresa_reg=[
				"Nombre"=>$nombre,
				"Email"=>$email,
				"Telefono"=>$telefono,
				"Direccion"=>$direccion
			];

			$guardar=empresaModelo::agregar_empresa_modelo($datos_empresa_reg);
			if($guardar->rowCount()==1){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Empresa registrada",
					"Texto"=>"Los datos de la empresa se registraron con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido registrar los datos de la empresa",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Controlador actualizar empresa ---------*/
		public function actualizar_empresa_controlador(){
			$id=mainModel::decryption($_POST['empresa_id_up']);
			$id=mainModel::limpiar_cadena($id);

			$nombre=mainModel::limpiar_cadena($_POST['empresa_nombre_up']);
			$email=mainModel::limpiar_cadena($_POST['empresa_email_up']);
			$telefono=mainModel::limpiar_cadena($_POST['empresa_telefono_up']);
			$direccion=mainModel::limpiar_cadena($_POST['empresa_direccion_up']);

			if($id=="" || $nombre=="" || $email=="" || $telefono=="" || $direccion==""){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has llenado todos los campos que son obligatorios",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ. ]{1,70}",$nombre)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El NOMBRE DE LA EMPRESA no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"Ha ingresado un correo no válido",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9()+]{8,20}",$telefono)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El TELÉFONO no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{1,190}",$direccion)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"La DIRECCIÓN no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			session_start(['name'=>'SPM']);
			if($_SESSION['privilegio_spm']<1 || $_SESSION['privilegio_spm']>2){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No tienes los permisos necesarios para realizar esta operación",
					"Tipo"=>"error"
				]);
				exit();
			}

			$datos_empresa_up=[
				"ID"=>$id,
				"Nombre"=>$nombre,
				"Email"=>$email,
				"Telefono"=>$telefono,
				"Direccion"=>$direccion
			];

			if(empresaModelo::actualizar_empresa_modelo($datos_empresa_up)){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Datos actualizados",
					"Texto"=>"Los datos de la empresa han sido actualizados con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido actualizar los datos de la empresa",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}
	}
