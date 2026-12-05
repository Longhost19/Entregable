<?php
	if($peticionAjax){
		require_once "../modelos/clienteModelo.php";
	}else{
		require_once "./modelos/clienteModelo.php";
	}

	class clienteControlador extends clienteModelo{

		/*--------- Controlador agregar cliente ---------*/
		public function agregar_cliente_controlador(){
			$dni=mainModel::limpiar_cadena($_POST['cliente_dni_reg']);
			$nombre=mainModel::limpiar_cadena($_POST['cliente_nombre_reg']);
			$apellido=mainModel::limpiar_cadena($_POST['cliente_apellido_reg']);
			$telefono=mainModel::limpiar_cadena($_POST['cliente_telefono_reg']);
			$direccion=mainModel::limpiar_cadena($_POST['cliente_direccion_reg']);

			if($dni=="" || $nombre=="" || $apellido=="" || $telefono=="" || $direccion==""){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has llenado todos los campos que son obligatorios",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9-]{1,27}",$dni)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El DNI no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,40}",$nombre)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El NOMBRE no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,40}",$apellido)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El APELLIDO no coincide con el formato solicitado",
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

			if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{1,150}",$direccion)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"La DIRECCIÓN no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			$check_dni=mainModel::ejecutar_consulta_simple("SELECT cliente_dni FROM cliente WHERE cliente_dni='$dni'");
			if($check_dni->rowCount()>0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El DNI ingresado ya se encuentra registrado en el sistema",
					"Tipo"=>"error"
				]);
				exit();
			}

			$datos_cliente_reg=[
				"DNI"=>$dni,
				"Nombre"=>$nombre,
				"Apellido"=>$apellido,
				"Telefono"=>$telefono,
				"Direccion"=>$direccion
			];

			$agregar_cliente=clienteModelo::agregar_cliente_modelo($datos_cliente_reg);
			if($agregar_cliente->rowCount()==1){
				$alerta=[
					"Alerta"=>"limpiar",
					"Titulo"=>"Cliente registrado",
					"Texto"=>"Los datos del cliente se registraron con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido registrar el cliente",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Controlador paginador cliente ---------*/
		public function paginador_cliente_controlador($pagina,$registros,$privilegio,$url,$busqueda){
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=(int)mainModel::limpiar_cadena($registros);
			$privilegio=(int)mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$busqueda=mainModel::limpiar_cadena($busqueda);
			$tabla="";

			$pagina= (isset($pagina) && is_numeric($pagina) && (int)$pagina>0) ? (int)$pagina : 1 ;
			$inicio= ($pagina>0) ? (($pagina*$registros)-$registros) : 0 ;

			$conexion = mainModel::conectar();

			if(isset($busqueda) && $busqueda!=""){
				$termino = "%".$busqueda."%";
				$sql_datos = $conexion->prepare("SELECT * FROM cliente WHERE (LOWER(cliente_dni) LIKE LOWER(:B) OR LOWER(cliente_nombre) LIKE LOWER(:B) OR LOWER(cliente_apellido) LIKE LOWER(:B) OR LOWER(cliente_telefono) LIKE LOWER(:B)) ORDER BY cliente_nombre ASC LIMIT :Registros OFFSET :Inicio");
				$sql_datos->bindValue(":B", $termino, PDO::PARAM_STR);
				$sql_datos->bindValue(":Registros", $registros, PDO::PARAM_INT);
				$sql_datos->bindValue(":Inicio", $inicio, PDO::PARAM_INT);
				$sql_datos->execute();
				$datos = $sql_datos->fetchAll();

				$sql_total = $conexion->prepare("SELECT COUNT(cliente_id) FROM cliente WHERE (LOWER(cliente_dni) LIKE LOWER(:B) OR LOWER(cliente_nombre) LIKE LOWER(:B) OR LOWER(cliente_apellido) LIKE LOWER(:B) OR LOWER(cliente_telefono) LIKE LOWER(:B))");
				$sql_total->bindValue(":B", $termino, PDO::PARAM_STR);
				$sql_total->execute();
				$total = (int)$sql_total->fetchColumn();
			}else{
				$sql_datos = $conexion->prepare("SELECT * FROM cliente ORDER BY cliente_nombre ASC LIMIT :Registros OFFSET :Inicio");
				$sql_datos->bindValue(":Registros", $registros, PDO::PARAM_INT);
				$sql_datos->bindValue(":Inicio", $inicio, PDO::PARAM_INT);
				$sql_datos->execute();
				$datos = $sql_datos->fetchAll();

				$total = (int)$conexion->query("SELECT COUNT(cliente_id) FROM cliente")->fetchColumn();
			}

			$Npaginas = ceil($total/$registros);

			$tabla.='<div class="table-responsive">
				<table class="table table-dark table-sm">
					<thead>
						<tr class="text-center roboto-medium">
							<th>#</th>
							<th>DNI</th>
							<th>NOMBRE</th>
							<th>APELLIDO</th>
							<th>TELÉFONO</th>
							<th>DIRECCIÓN</th>';
							if($privilegio==1 || $privilegio==2){
								$tabla.='<th>ACTUALIZAR</th>';
							}
							if($privilegio==1){
								$tabla.='<th>ELIMINAR</th>';
							}
						$tabla.='</tr>
					</thead>
					<tbody>';

			if($total>=1 && $pagina<=$Npaginas){
				$contador=$inicio+1;
				$reg_inicio=$inicio+1;
				foreach($datos as $rows){
					$tabla.='<tr class="text-center">
						<td>'.$contador.'</td>
						<td>'.$rows['cliente_dni'].'</td>
						<td>'.$rows['cliente_nombre'].'</td>
						<td>'.$rows['cliente_apellido'].'</td>
						<td>'.$rows['cliente_telefono'].'</td>
						<td>
							<button type="button" class="btn btn-info" data-toggle="popover" data-trigger="hover" title="'.htmlspecialchars($rows['cliente_nombre'].' '.$rows['cliente_apellido'],ENT_QUOTES,'UTF-8').'" data-content="'.htmlspecialchars($rows['cliente_direccion'],ENT_QUOTES,'UTF-8').'">
								<i class="fas fa-info-circle"></i>
							</button>
						</td>';
						if($privilegio==1 || $privilegio==2){
							$tabla.='<td>
								<a href="'.SERVERURL.'client-update/'.mainModel::encryption($rows['cliente_id']).'/" class="btn btn-success">
									<i class="fas fa-sync-alt"></i>
								</a>
							</td>';
						}
						if($privilegio==1){
							$tabla.='<td>
								<form class="FormularioAjax" action="'.SERVERURL.'ajax/clienteAjax.php" method="POST" data-form="delete" autocomplete="off">
									<input type="hidden" name="cliente_id_del" value="'.mainModel::encryption($rows['cliente_id']).'">
									<button type="submit" class="btn btn-warning">
										<i class="far fa-trash-alt"></i>
									</button>
								</form>
							</td>';
						}
					$tabla.='</tr>';
					$contador++;
				}
				$reg_final=$contador-1;
			}else{
				if($total>=1){
					$tabla.='<tr class="text-center"><td colspan="9">
						<a href="'.$url.'" class="btn btn-raised btn-primary btn-sm">Haga clic acá para recargar el listado</a>
					</td></tr>';
				}else{
					$tabla.='<tr class="text-center"><td colspan="9">No hay registros en el sistema</td></tr>';
				}
			}

			$tabla.='</tbody></table></div>';

			if($total>=1 && $pagina<=$Npaginas){
				$tabla.='<p class="text-right">Mostrando cliente '.$reg_inicio.' al '.$reg_final.' de un total de '.$total.'</p>';
				$tabla.=mainModel::paginador_tablas($pagina,$Npaginas,$url,7);
			}

			return $tabla;
		}

		/*--------- Controlador eliminar cliente ---------*/
		public function eliminar_cliente_controlador(){
			$id=mainModel::decryption($_POST['cliente_id_del']);
			$id=mainModel::limpiar_cadena($id);

			$check_cliente=mainModel::ejecutar_consulta_simple("SELECT cliente_id FROM cliente WHERE cliente_id='$id'");
			if($check_cliente->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El cliente que intenta eliminar no existe en el sistema",
					"Tipo"=>"error"
				]);
				exit();
			}

			$check_prestamos=mainModel::ejecutar_consulta_simple("SELECT cliente_id FROM prestamo WHERE cliente_id='$id' LIMIT 1");
			if($check_prestamos->rowCount()>0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No podemos eliminar este cliente debido a que tiene préstamos asociados",
					"Tipo"=>"error"
				]);
				exit();
			}

			session_start(['name'=>'SPM']);
			if($_SESSION['privilegio_spm']!=1){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No tienes los permisos necesarios para realizar esta operación",
					"Tipo"=>"error"
				]);
				exit();
			}

			$eliminar_cliente=clienteModelo::eliminar_cliente_modelo($id);
			if($eliminar_cliente->rowCount()==1){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Cliente eliminado",
					"Texto"=>"El cliente ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido eliminar el cliente, por favor intente nuevamente",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Controlador datos cliente ---------*/
		public function datos_cliente_controlador($tipo,$id){
			$tipo=mainModel::limpiar_cadena($tipo);
			$id=mainModel::decryption($id);
			$id=mainModel::limpiar_cadena($id);
			return clienteModelo::datos_cliente_modelo($tipo,$id);
		}

		/*--------- Controlador actualizar cliente ---------*/
		public function actualizar_cliente_controlador(){
			$id=mainModel::decryption($_POST['cliente_id_up']);
			$id=mainModel::limpiar_cadena($id);

			$check_client=mainModel::ejecutar_consulta_simple("SELECT * FROM cliente WHERE cliente_id='$id'");
			if($check_client->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos encontrado el cliente en el sistema",
					"Tipo"=>"error"
				]);
				exit();
			}else{
				$campos=$check_client->fetch();
			}

			$dni=mainModel::limpiar_cadena($_POST['cliente_dni_up']);
			$nombre=mainModel::limpiar_cadena($_POST['cliente_nombre_up']);
			$apellido=mainModel::limpiar_cadena($_POST['cliente_apellido_up']);
			$telefono=mainModel::limpiar_cadena($_POST['cliente_telefono_up']);
			$direccion=mainModel::limpiar_cadena($_POST['cliente_direccion_up']);

			if($dni=="" || $nombre=="" || $apellido=="" || $telefono=="" || $direccion==""){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has llenado todos los campos que son obligatorios",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9-]{1,27}",$dni)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El DNI no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,40}",$nombre)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El NOMBRE no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,40}",$apellido)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El APELLIDO no coincide con el formato solicitado",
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

			if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{1,150}",$direccion)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"La DIRECCIÓN no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($dni!=$campos['cliente_dni']){
				$check_dni=mainModel::ejecutar_consulta_simple("SELECT cliente_dni FROM cliente WHERE cliente_dni='$dni'");
				if($check_dni->rowCount()>0){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El DNI ingresado ya se encuentra registrado en el sistema",
						"Tipo"=>"error"
					]);
					exit();
				}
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

			$datos_cliente_up=[
				"DNI"=>$dni,
				"Nombre"=>$nombre,
				"Apellido"=>$apellido,
				"Telefono"=>$telefono,
				"Direccion"=>$direccion,
				"ID"=>$id
			];

			if(clienteModelo::actualizar_cliente_modelo($datos_cliente_up)){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Datos actualizados",
					"Texto"=>"Los datos del cliente han sido actualizados con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido actualizar los datos del cliente",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}
	}
