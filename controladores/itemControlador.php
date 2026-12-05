<?php
	if($peticionAjax){
		require_once "../modelos/itemModelo.php";
	}else{
		require_once "./modelos/itemModelo.php";
	}

	class itemControlador extends itemModelo{

		/*--------- Controlador agregar item ---------*/
		public function agregar_item_controlador(){
			$codigo=mainModel::limpiar_cadena($_POST['item_codigo_reg']);
			$nombre=mainModel::limpiar_cadena($_POST['item_nombre_reg']);
			$stock=mainModel::limpiar_cadena($_POST['item_stock_reg']);
			$estado=mainModel::limpiar_cadena($_POST['item_estado_reg'] ?? '');
			$detalle=mainModel::limpiar_cadena($_POST['item_detalle_reg'] ?? '');

			if($codigo=="" || $nombre=="" || $stock=="" || $estado==""){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has llenado todos los campos que son obligatorios",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-Z0-9-]{1,45}",$codigo)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El CÓDIGO no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ0-9 ]{1,140}",$nombre)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El NOMBRE no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9]{1,9}",$stock)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El STOCK no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($estado!="Habilitado" && $estado!="Deshabilitado"){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El ESTADO del item no es válido",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($detalle!=""){
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{1,190}",$detalle)){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El DETALLE no coincide con el formato solicitado",
						"Tipo"=>"error"
					]);
					exit();
				}
			}

			$check_codigo=mainModel::ejecutar_consulta_simple("SELECT item_codigo FROM item WHERE item_codigo='$codigo'");
			if($check_codigo->rowCount()>0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El CÓDIGO ingresado ya se encuentra registrado en el sistema",
					"Tipo"=>"error"
				]);
				exit();
			}

			$check_nombre=mainModel::ejecutar_consulta_simple("SELECT item_nombre FROM item WHERE item_nombre='$nombre'");
			if($check_nombre->rowCount()>0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El NOMBRE del item ingresado ya se encuentra registrado en el sistema",
					"Tipo"=>"error"
				]);
				exit();
			}

			$datos_item_reg=[
				"Codigo"=>$codigo,
				"Nombre"=>$nombre,
				"Stock"=>$stock,
				"Estado"=>$estado,
				"Detalle"=>$detalle
			];

			$agregar_item=itemModelo::agregar_item_modelo($datos_item_reg);
			if($agregar_item->rowCount()==1){
				$alerta=[
					"Alerta"=>"limpiar",
					"Titulo"=>"Item registrado",
					"Texto"=>"Los datos del item se registraron con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido registrar el item",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Controlador paginador item ---------*/
		public function paginador_item_controlador($pagina,$registros,$privilegio,$url,$busqueda){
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
				$sql_datos = $conexion->prepare("SELECT * FROM item WHERE (LOWER(item_codigo) LIKE LOWER(:B) OR LOWER(item_nombre) LIKE LOWER(:B)) ORDER BY item_nombre ASC LIMIT :Registros OFFSET :Inicio");
				$sql_datos->bindValue(":B", $termino, PDO::PARAM_STR);
				$sql_datos->bindValue(":Registros", $registros, PDO::PARAM_INT);
				$sql_datos->bindValue(":Inicio", $inicio, PDO::PARAM_INT);
				$sql_datos->execute();
				$datos = $sql_datos->fetchAll();

				$sql_total = $conexion->prepare("SELECT COUNT(item_id) FROM item WHERE (LOWER(item_codigo) LIKE LOWER(:B) OR LOWER(item_nombre) LIKE LOWER(:B))");
				$sql_total->bindValue(":B", $termino, PDO::PARAM_STR);
				$sql_total->execute();
				$total = (int)$sql_total->fetchColumn();
			}else{
				$sql_datos = $conexion->prepare("SELECT * FROM item ORDER BY item_nombre ASC LIMIT :Registros OFFSET :Inicio");
				$sql_datos->bindValue(":Registros", $registros, PDO::PARAM_INT);
				$sql_datos->bindValue(":Inicio", $inicio, PDO::PARAM_INT);
				$sql_datos->execute();
				$datos = $sql_datos->fetchAll();

				$total = (int)$conexion->query("SELECT COUNT(item_id) FROM item")->fetchColumn();
			}

			$Npaginas = ceil($total/$registros);

			$tabla.='<div class="table-responsive">
				<table class="table table-dark table-sm">
					<thead>
						<tr class="text-center roboto-medium">
							<th>#</th>
							<th>CÓDIGO</th>
							<th>NOMBRE</th>
							<th>STOCK</th>
							<th>ESTADO</th>
							<th>DETALLE</th>';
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
					$estado_badge=($rows['item_estado']=="Habilitado")
						? '<span class="badge badge-info">Habilitado</span>'
						: '<span class="badge badge-danger">Deshabilitado</span>';

					$tabla.='<tr class="text-center">
						<td>'.$contador.'</td>
						<td>'.$rows['item_codigo'].'</td>
						<td>'.$rows['item_nombre'].'</td>
						<td>'.$rows['item_stock'].'</td>
						<td>'.$estado_badge.'</td>
						<td>
							<button type="button" class="btn btn-info" data-toggle="popover" data-trigger="hover" title="'.htmlspecialchars($rows['item_nombre'],ENT_QUOTES,'UTF-8').'" data-content="'.htmlspecialchars($rows['item_detalle'],ENT_QUOTES,'UTF-8').'">
								<i class="fas fa-info-circle"></i>
							</button>
						</td>';
						if($privilegio==1 || $privilegio==2){
							$tabla.='<td>
								<a href="'.SERVERURL.'item-update/'.mainModel::encryption($rows['item_id']).'/" class="btn btn-success">
									<i class="fas fa-sync-alt"></i>
								</a>
							</td>';
						}
						if($privilegio==1){
							$tabla.='<td>
								<form class="FormularioAjax" action="'.SERVERURL.'ajax/itemAjax.php" method="POST" data-form="delete" autocomplete="off">
									<input type="hidden" name="item_id_del" value="'.mainModel::encryption($rows['item_id']).'">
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
					$tabla.='<tr class="text-center"><td colspan="8">
						<a href="'.$url.'" class="btn btn-raised btn-primary btn-sm">Haga clic acá para recargar el listado</a>
					</td></tr>';
				}else{
					$tabla.='<tr class="text-center"><td colspan="8">No hay registros en el sistema</td></tr>';
				}
			}

			$tabla.='</tbody></table></div>';

			if($total>=1 && $pagina<=$Npaginas){
				$tabla.='<p class="text-right">Mostrando item '.$reg_inicio.' al '.$reg_final.' de un total de '.$total.'</p>';
				$tabla.=mainModel::paginador_tablas($pagina,$Npaginas,$url,7);
			}

			return $tabla;
		}

		/*--------- Controlador eliminar item ---------*/
		public function eliminar_item_controlador(){
			$id=mainModel::decryption($_POST['item_id_del']);
			$id=mainModel::limpiar_cadena($id);

			$check_item=mainModel::ejecutar_consulta_simple("SELECT item_id FROM item WHERE item_id='$id'");
			if($check_item->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El item que intenta eliminar no existe en el sistema",
					"Tipo"=>"error"
				]);
				exit();
			}

			$check_detalle=mainModel::ejecutar_consulta_simple("SELECT item_id FROM detalle WHERE item_id='$id' LIMIT 1");
			if($check_detalle->rowCount()>0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No podemos eliminar este item debido a que tiene préstamos asociados",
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

			$eliminar_item=itemModelo::eliminar_item_modelo($id);
			if($eliminar_item->rowCount()==1){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Item eliminado",
					"Texto"=>"El item ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido eliminar el item, por favor intente nuevamente",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Controlador datos item ---------*/
		public function datos_item_controlador($tipo,$id){
			$tipo=mainModel::limpiar_cadena($tipo);
			$id=mainModel::decryption($id);
			$id=mainModel::limpiar_cadena($id);
			return itemModelo::datos_item_modelo($tipo,$id);
		}

		/*--------- Controlador actualizar item ---------*/
		public function actualizar_item_controlador(){
			$id=mainModel::decryption($_POST['item_id_up']);
			$id=mainModel::limpiar_cadena($id);

			$check_item=mainModel::ejecutar_consulta_simple("SELECT * FROM item WHERE item_id='$id'");
			if($check_item->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos encontrado el item en el sistema",
					"Tipo"=>"error"
				]);
				exit();
			}else{
				$campos=$check_item->fetch();
			}

			$codigo=mainModel::limpiar_cadena($_POST['item_codigo_up']);
			$nombre=mainModel::limpiar_cadena($_POST['item_nombre_up']);
			$stock=mainModel::limpiar_cadena($_POST['item_stock_up']);
			$estado=mainModel::limpiar_cadena($_POST['item_estado_up'] ?? '');
			$detalle=mainModel::limpiar_cadena($_POST['item_detalle_up'] ?? '');

			if($codigo=="" || $nombre=="" || $stock=="" || $estado==""){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has llenado todos los campos que son obligatorios",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-Z0-9-]{1,45}",$codigo)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El CÓDIGO no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ0-9 ]{1,140}",$nombre)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El NOMBRE no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9]{1,9}",$stock)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El STOCK no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($estado!="Habilitado" && $estado!="Deshabilitado"){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El ESTADO del item no es válido",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($detalle!=""){
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{1,190}",$detalle)){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El DETALLE no coincide con el formato solicitado",
						"Tipo"=>"error"
					]);
					exit();
				}
			}

			if($codigo!=$campos['item_codigo']){
				$check_codigo=mainModel::ejecutar_consulta_simple("SELECT item_codigo FROM item WHERE item_codigo='$codigo'");
				if($check_codigo->rowCount()>0){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El CÓDIGO ingresado ya se encuentra registrado en el sistema",
						"Tipo"=>"error"
					]);
					exit();
				}
			}

			if($nombre!=$campos['item_nombre']){
				$check_nombre=mainModel::ejecutar_consulta_simple("SELECT item_nombre FROM item WHERE item_nombre='$nombre'");
				if($check_nombre->rowCount()>0){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"El NOMBRE del item ingresado ya se encuentra registrado en el sistema",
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

			$datos_item_up=[
				"Codigo"=>$codigo,
				"Nombre"=>$nombre,
				"Stock"=>$stock,
				"Estado"=>$estado,
				"Detalle"=>$detalle,
				"ID"=>$id
			];

			if(itemModelo::actualizar_item_modelo($datos_item_up)){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Datos actualizados",
					"Texto"=>"Los datos del item han sido actualizados con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido actualizar los datos del item",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}
	}
