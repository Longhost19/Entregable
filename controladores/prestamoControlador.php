<?php
	if($peticionAjax){
		require_once "../modelos/prestamoModelo.php";
	}else{
		require_once "./modelos/prestamoModelo.php";
	}

	class prestamoControlador extends prestamoModelo{

		/*--------- Buscar cliente para prestamo ---------*/
		public function buscar_cliente_prestamo_controlador(){
			$cliente=mainModel::limpiar_cadena($_POST['buscar_cliente'] ?? '');

			if($cliente==""){
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
						<i class="fas fa-exclamation-triangle fa-2x"></i><br>
						Debes introducir el DNI, Nombre, Apellido o Teléfono
					</p>
				</div>';
			}

			$conexion = mainModel::conectar();
			$termino = "%".$cliente."%";
			$datos_cliente = $conexion->prepare("SELECT * FROM cliente WHERE LOWER(cliente_dni) LIKE LOWER(:B) OR LOWER(cliente_nombre) LIKE LOWER(:B) OR LOWER(cliente_apellido) LIKE LOWER(:B) OR LOWER(cliente_telefono) LIKE LOWER(:B) ORDER BY cliente_nombre ASC");
			$datos_cliente->bindValue(":B", $termino, PDO::PARAM_STR);
			$datos_cliente->execute();

			if($datos_cliente->rowCount()>=1){
				$tabla='<div class="table-responsive"><table class="table table-hover table-bordered table-sm"><tbody>';
				foreach($datos_cliente->fetchAll() as $rows){
					$tabla.='<tr class="text-center">
						<td>'.$rows['cliente_nombre'].' '.$rows['cliente_apellido'].' - '.$rows['cliente_dni'].'</td>
						<td>
							<button type="button" class="btn btn-primary" onclick="agregar_cliente('.$rows['cliente_id'].')"><i class="fas fa-user-plus"></i></button>
						</td>
					</tr>';
				}
				$tabla.='</tbody></table></div>';
				return $tabla;
			}else{
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
						<i class="fas fa-exclamation-triangle fa-2x"></i><br>
						No hemos encontrado ningún cliente en el sistema que coincida con <strong>“'.htmlspecialchars($cliente,ENT_QUOTES,'UTF-8').'”</strong>
					</p>
				</div>';
			}
		}

		/*--------- Agregar cliente a sesion de prestamo ---------*/
		public function agregar_cliente_prestamo_controlador(){
			$id=mainModel::limpiar_cadena($_POST['id_agregar_cliente'] ?? '');
			$check_cliente=mainModel::ejecutar_consulta_simple("SELECT * FROM cliente WHERE cliente_id='$id'");
			if($check_cliente->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido encontrar el cliente en la base de datos",
					"Tipo"=>"error"
				]);
				exit();
			}else{
				$campos=$check_cliente->fetch();
			}

			session_start(['name'=>'SPM']);
			if(empty($_SESSION['datos_cliente'])){
				$_SESSION['datos_cliente']=[
					"ID"=>$campos['cliente_id'],
					"DNI"=>$campos['cliente_dni'],
					"Nombre"=>$campos['cliente_nombre'],
					"Apellido"=>$campos['cliente_apellido'],
					"Telefono"=>$campos['cliente_telefono']
				];
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Cliente agregado",
					"Texto"=>"El cliente se agregó para realizar un préstamo o reservación",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido agregar el cliente",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Eliminar cliente de sesion de prestamo ---------*/
		public function eliminar_cliente_prestamo_controlador(){
			session_start(['name'=>'SPM']);
			unset($_SESSION['datos_cliente']);
			if(empty($_SESSION['datos_cliente'])){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Cliente removido",
					"Texto"=>"Los datos del cliente se han removido con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido remover los datos del cliente",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Buscar item para prestamo ---------*/
		public function buscar_item_prestamo_controlador(){
			$item=mainModel::limpiar_cadena($_POST['buscar_item'] ?? '');

			if($item==""){
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
						<i class="fas fa-exclamation-triangle fa-2x"></i><br>
						Debes introducir el Código o Nombre del item
					</p>
				</div>';
			}

			$conexion = mainModel::conectar();
			$termino = "%".$item."%";
			$datos_item = $conexion->prepare("SELECT * FROM item WHERE (LOWER(item_codigo) LIKE LOWER(:B) OR LOWER(item_nombre) LIKE LOWER(:B)) AND item_estado='Habilitado' ORDER BY item_nombre ASC");
			$datos_item->bindValue(":B", $termino, PDO::PARAM_STR);
			$datos_item->execute();

			if($datos_item->rowCount()>=1){
				$tabla='<div class="table-responsive"><table class="table table-hover table-bordered table-sm"><tbody>';
				foreach($datos_item->fetchAll() as $rows){
					$tabla.='<tr class="text-center">
						<td>'.$rows['item_codigo'].' - '.$rows['item_nombre'].' (Stock: '.$rows['item_stock'].')</td>
						<td>
							<button type="button" class="btn btn-primary" onclick="modal_agregar_item('.$rows['item_id'].')"><i class="fas fa-box-open"></i></button>
						</td>
					</tr>';
				}
				$tabla.='</tbody></table></div>';
				return $tabla;
			}else{
				return '<div class="alert alert-warning" role="alert">
					<p class="text-center mb-0">
						<i class="fas fa-exclamation-triangle fa-2x"></i><br>
						No hemos encontrado ningún item habilitado en el sistema que coincida con <strong>“'.htmlspecialchars($item,ENT_QUOTES,'UTF-8').'”</strong>
					</p>
				</div>';
			}
		}

		/*--------- Agregar item a sesion de prestamo ---------*/
		public function agregar_item_prestamo_controlador(){
			$id=mainModel::limpiar_cadena($_POST['id_agregar_item'] ?? '');

			$check_item=mainModel::ejecutar_consulta_simple("SELECT * FROM item WHERE item_id='$id' AND item_estado='Habilitado'");
			if($check_item->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido seleccionar el item, por favor intente nuevamente",
					"Tipo"=>"error"
				]);
				exit();
			}else{
				$campos=$check_item->fetch();
			}

			$formato=mainModel::limpiar_cadena($_POST['detalle_formato'] ?? '');
			$cantidad=mainModel::limpiar_cadena($_POST['detalle_cantidad'] ?? '');
			$tiempo=mainModel::limpiar_cadena($_POST['detalle_tiempo'] ?? '');
			$costo=mainModel::limpiar_cadena($_POST['detalle_costo_tiempo'] ?? '');

			if($cantidad=="" || $tiempo=="" || $costo==""){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has llenado todos los campos obligatorios del item",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9]{1,7}",$cantidad) || (int)$cantidad<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"La CANTIDAD no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9]{1,7}",$tiempo) || (int)$tiempo<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El TIEMPO no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_datos("[0-9.]{1,15}",$costo) || !is_numeric($costo) || (float)$costo<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El COSTO no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($formato!="Horas" && $formato!="Dias" && $formato!="Evento" && $formato!="Mes"){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El FORMATO DE PRÉSTAMO no es válido",
					"Tipo"=>"error"
				]);
				exit();
			}

			if((int)$cantidad > (int)$campos['item_stock']){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"La cantidad solicitada supera el stock disponible (".$campos['item_stock'].")",
					"Tipo"=>"error"
				]);
				exit();
			}

			session_start(['name'=>'SPM']);
			if(empty($_SESSION['datos_item'][$id])){
				$costo=number_format((float)$costo,2,'.','');
				$_SESSION['datos_item'][$id]=[
					"ID"=>$campos['item_id'],
					"Codigo"=>$campos['item_codigo'],
					"Nombre"=>$campos['item_nombre'],
					"Detalle"=>$campos['item_detalle'],
					"Formato"=>$formato,
					"Cantidad"=>(int)$cantidad,
					"Tiempo"=>(int)$tiempo,
					"Costo"=>$costo,
					"Descripcion"=>$campos['item_codigo']." - ".$campos['item_nombre']
				];
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Item agregado",
					"Texto"=>"El item ha sido agregado para realizar un préstamo o reservación",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El item que intenta agregar ya se encuentra seleccionado",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Eliminar item de sesion de prestamo ---------*/
		public function eliminar_item_prestamo_controlador(){
			$id=mainModel::limpiar_cadena($_POST['id_eliminar_item'] ?? '');
			session_start(['name'=>'SPM']);
			unset($_SESSION['datos_item'][$id]);
			if(empty($_SESSION['datos_item'][$id])){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Item removido",
					"Texto"=>"El item se ha removido con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido remover el item",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Datos prestamo ---------*/
		public function datos_prestamo_controlador($tipo,$id){
			$tipo=mainModel::limpiar_cadena($tipo);
			$id=mainModel::decryption($id);
			$id=mainModel::limpiar_cadena($id);
			return prestamoModelo::datos_prestamo_modelo($tipo,$id);
		}

		/*--------- Agregar prestamo ---------*/
		public function agregar_prestamo_controlador(){
			session_start(['name'=>'SPM']);

			if(empty($_SESSION['datos_item']) || count($_SESSION['datos_item'])<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has seleccionado ningún item para realizar el préstamo",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(empty($_SESSION['datos_cliente'])){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has seleccionado ningún cliente para realizar el préstamo",
					"Tipo"=>"error"
				]);
				exit();
			}

			$fecha_inicio=mainModel::limpiar_cadena($_POST['prestamo_fecha_inicio_reg'] ?? '');
			$hora_inicio=mainModel::limpiar_cadena($_POST['prestamo_hora_inicio_reg'] ?? '');
			$fecha_final=mainModel::limpiar_cadena($_POST['prestamo_fecha_final_reg'] ?? '');
			$hora_final=mainModel::limpiar_cadena($_POST['prestamo_hora_final_reg'] ?? '');
			$estado=mainModel::limpiar_cadena($_POST['prestamo_estado_reg'] ?? '');
			$total_pagado=mainModel::limpiar_cadena($_POST['prestamo_pagado_reg'] ?? '0');
			$observacion=mainModel::limpiar_cadena($_POST['prestamo_observacion_reg'] ?? '');

			if($fecha_inicio=="" || $hora_inicio=="" || $fecha_final=="" || $hora_final=="" || $estado==""){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No has llenado todos los campos obligatorios del préstamo",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(mainModel::verificar_fecha($fecha_inicio) || mainModel::verificar_fecha($fecha_final)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"La fecha de préstamo o entrega no es válida",
					"Tipo"=>"error"
				]);
				exit();
			}

			if(strtotime($fecha_final) < strtotime($fecha_inicio)){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"La fecha de entrega no puede ser menor a la fecha de inicio",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($estado!="Reservacion" && $estado!="Prestamo" && $estado!="Finalizado"){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El estado del préstamo no es válido",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($total_pagado==""){ $total_pagado="0.00"; }
			if(!is_numeric($total_pagado) || (float)$total_pagado<0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El monto depositado no coincide con el formato solicitado",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($observacion!=""){
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ#().,\- ]{1,400}",$observacion)){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"La OBSERVACIÓN no coincide con el formato solicitado",
						"Tipo"=>"error"
					]);
					exit();
				}
			}

			$total_cantidad=0;
			$total_prestamo=0.0;
			foreach($_SESSION['datos_item'] as $item){
				$subtotal=$item['Cantidad']*($item['Costo']*$item['Tiempo']);
				$total_prestamo+=$subtotal;
				$total_cantidad+=$item['Cantidad'];
			}

			$total_prestamo=number_format($total_prestamo,2,'.','');
			$total_pagado=number_format((float)$total_pagado,2,'.','');

			if((float)$total_pagado > (float)$total_prestamo){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El total depositado no puede ser mayor al total a pagar (".MONEDA.$total_prestamo.")",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($estado=="Finalizado" && (float)$total_pagado < (float)$total_prestamo){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"Para registrar el préstamo como Finalizado debe estar cancelado en su totalidad",
					"Tipo"=>"error"
				]);
				exit();
			}

			$correlativo=mainModel::ejecutar_consulta_simple("SELECT prestamo_id FROM prestamo");
			$correlativo=($correlativo->rowCount())+1;
			$codigo=mainModel::generar_codigo_aleatorio("CP",7,$correlativo);

			$datos_prestamo_reg=[
				"Codigo"=>$codigo,
				"FechaInicio"=>$fecha_inicio,
				"HoraInicio"=>date("h:i a", strtotime($hora_inicio)),
				"FechaFinal"=>$fecha_final,
				"HoraFinal"=>date("h:i a", strtotime($hora_final)),
				"Cantidad"=>$total_cantidad,
				"Total"=>$total_prestamo,
				"Pagado"=>$total_pagado,
				"Estado"=>$estado,
				"Observacion"=>$observacion,
				"Usuario"=>$_SESSION['id_spm'],
				"Cliente"=>$_SESSION['datos_cliente']['ID']
			];

			$agregar_prestamo=prestamoModelo::agregar_prestamo_modelo($datos_prestamo_reg);
			if($agregar_prestamo->rowCount()!=1){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido registrar el préstamo, intente nuevamente",
					"Tipo"=>"error"
				]);
				exit();
			}

			/*-- Registrar pago inicial si aplica --*/
			if((float)$total_pagado>0){
				$datos_pago_reg=[
					"Total"=>$total_pagado,
					"Fecha"=>date("Y-m-d"),
					"Codigo"=>$codigo
				];
				$agregar_pago=prestamoModelo::agregar_pago_modelo($datos_pago_reg);
				if($agregar_pago->rowCount()!=1){
					prestamoModelo::eliminar_prestamo_modelo($codigo,"Prestamo");
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No hemos podido registrar el pago del préstamo",
						"Tipo"=>"error"
					]);
					exit();
				}
			}

			/*-- Registrar detalles --*/
			$errores_detalle=0;
			foreach($_SESSION['datos_item'] as $item){
				$datos_detalle_reg=[
					"Cantidad"=>$item['Cantidad'],
					"Formato"=>$item['Formato'],
					"Tiempo"=>$item['Tiempo'],
					"Costo"=>$item['Costo'],
					"Descripcion"=>$item['Descripcion'],
					"Prestamo"=>$codigo,
					"Item"=>$item['ID']
				];
				$agregar_detalle=prestamoModelo::agregar_detalle_modelo($datos_detalle_reg);
				if($agregar_detalle->rowCount()!=1){
					$errores_detalle++;
				}
			}

			if($errores_detalle==0){
				unset($_SESSION['datos_cliente']);
				unset($_SESSION['datos_item']);
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Préstamo registrado",
					"Texto"=>"Los datos del préstamo han sido registrados con éxito",
					"Tipo"=>"success"
				];
			}else{
				prestamoModelo::eliminar_prestamo_modelo($codigo,"Detalle");
				prestamoModelo::eliminar_prestamo_modelo($codigo,"Pago");
				prestamoModelo::eliminar_prestamo_modelo($codigo,"Prestamo");
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido registrar el detalle del préstamo",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Paginador prestamos ---------*/
		public function paginador_prestamo_controlador($pagina,$registros,$privilegio,$url,$tipo,$fecha_inicio,$fecha_final){
			$pagina=mainModel::limpiar_cadena($pagina);
			$registros=(int)mainModel::limpiar_cadena($registros);
			$privilegio=(int)mainModel::limpiar_cadena($privilegio);
			$url=mainModel::limpiar_cadena($url);
			$url=SERVERURL.$url."/";
			$tipo=mainModel::limpiar_cadena($tipo);
			$fecha_inicio=mainModel::limpiar_cadena($fecha_inicio);
			$fecha_final=mainModel::limpiar_cadena($fecha_final);
			$tabla="";

			$pagina= (isset($pagina) && is_numeric($pagina) && (int)$pagina>0) ? (int)$pagina : 1 ;
			$inicio= ($pagina>0) ? (($pagina*$registros)-$registros) : 0 ;

			$campos="prestamo.prestamo_id,prestamo.prestamo_codigo,prestamo.prestamo_fecha_inicio,prestamo.prestamo_fecha_final,prestamo.prestamo_total,prestamo.prestamo_pagado,prestamo.prestamo_estado,prestamo.usuario_id,prestamo.cliente_id,cliente.cliente_nombre,cliente.cliente_apellido";

			$conexion = mainModel::conectar();

			if($tipo=="Busqueda" && $fecha_inicio!="" && $fecha_final!=""){
				$sql_datos = $conexion->prepare("SELECT $campos FROM prestamo INNER JOIN cliente ON prestamo.cliente_id=cliente.cliente_id WHERE (prestamo.prestamo_fecha_inicio BETWEEN :FInicio AND :FFinal) ORDER BY prestamo.prestamo_id DESC LIMIT :Registros OFFSET :Inicio");
				$sql_datos->bindValue(":FInicio", $fecha_inicio, PDO::PARAM_STR);
				$sql_datos->bindValue(":FFinal", $fecha_final, PDO::PARAM_STR);
				$sql_datos->bindValue(":Registros", $registros, PDO::PARAM_INT);
				$sql_datos->bindValue(":Inicio", $inicio, PDO::PARAM_INT);
				$sql_datos->execute();
				$datos = $sql_datos->fetchAll();

				$sql_total = $conexion->prepare("SELECT COUNT(prestamo.prestamo_id) FROM prestamo WHERE (prestamo.prestamo_fecha_inicio BETWEEN :FInicio AND :FFinal)");
				$sql_total->bindValue(":FInicio", $fecha_inicio, PDO::PARAM_STR);
				$sql_total->bindValue(":FFinal", $fecha_final, PDO::PARAM_STR);
				$sql_total->execute();
				$total = (int)$sql_total->fetchColumn();
			}else{
				$sql_datos = $conexion->prepare("SELECT $campos FROM prestamo INNER JOIN cliente ON prestamo.cliente_id=cliente.cliente_id WHERE prestamo.prestamo_estado = :Tipo ORDER BY prestamo.prestamo_id DESC LIMIT :Registros OFFSET :Inicio");
				$sql_datos->bindValue(":Tipo", $tipo, PDO::PARAM_STR);
				$sql_datos->bindValue(":Registros", $registros, PDO::PARAM_INT);
				$sql_datos->bindValue(":Inicio", $inicio, PDO::PARAM_INT);
				$sql_datos->execute();
				$datos = $sql_datos->fetchAll();

				$sql_total = $conexion->prepare("SELECT COUNT(prestamo.prestamo_id) FROM prestamo WHERE prestamo.prestamo_estado = :Tipo");
				$sql_total->bindValue(":Tipo", $tipo, PDO::PARAM_STR);
				$sql_total->execute();
				$total = (int)$sql_total->fetchColumn();
			}

			$Npaginas = ceil($total/$registros);

			$tabla.='<div class="table-responsive">
				<table class="table table-dark table-sm">
					<thead>
						<tr class="text-center roboto-medium">
							<th>#</th>
							<th>CLIENTE</th>
							<th>FECHA DE PRÉSTAMO</th>
							<th>FECHA DE ENTREGA</th>
							<th>TIPO</th>
							<th>ESTADO</th>
							<th>FACTURA</th>';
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
					$tipo_badge='<span class="badge badge-dark">Finalizado</span>';
					if($rows['prestamo_estado']=="Reservacion"){
						$tipo_badge='<span class="badge badge-warning">Reservación</span>';
					}elseif($rows['prestamo_estado']=="Prestamo"){
						$tipo_badge='<span class="badge badge-info">Préstamo</span>';
					}

					if((float)$rows['prestamo_pagado'] < (float)$rows['prestamo_total']){
						$estado_pago='<span class="badge badge-danger">Pendiente ('.MONEDA.number_format($rows['prestamo_total']-$rows['prestamo_pagado'],2).')</span>';
					}else{
						$estado_pago='<span class="badge badge-primary">Cancelado</span>';
					}

					$tabla.='<tr class="text-center">
						<td>'.$contador.'</td>
						<td>'.$rows['cliente_nombre'].' '.$rows['cliente_apellido'].'</td>
						<td>'.date("d/m/Y",strtotime($rows['prestamo_fecha_inicio'])).'</td>
						<td>'.date("d/m/Y",strtotime($rows['prestamo_fecha_final'])).'</td>
						<td>'.$tipo_badge.'</td>
						<td>'.$estado_pago.'</td>
						<td>
							<a href="'.SERVERURL.'facturas/invoice.php?id='.mainModel::encryption($rows['prestamo_id']).'" class="btn btn-info" target="_blank">
								<i class="fas fa-file-pdf"></i>
							</a>
						</td>';
						if($privilegio==1 || $privilegio==2){
							$tabla.='<td>
								<a href="'.SERVERURL.'reservation-update/'.mainModel::encryption($rows['prestamo_id']).'/" class="btn btn-success">
									<i class="fas fa-sync-alt"></i>
								</a>
							</td>';
						}
						if($privilegio==1){
							$tabla.='<td>
								<form class="FormularioAjax" action="'.SERVERURL.'ajax/prestamoAjax.php" method="POST" data-form="delete" autocomplete="off">
									<input type="hidden" name="prestamo_codigo_del" value="'.mainModel::encryption($rows['prestamo_codigo']).'">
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
				$tabla.='<p class="text-right">Mostrando préstamo '.$reg_inicio.' al '.$reg_final.' de un total de '.$total.'</p>';
				$tabla.=mainModel::paginador_tablas($pagina,$Npaginas,$url,7);
			}

			return $tabla;
		}

		/*--------- Eliminar prestamo ---------*/
		public function eliminar_prestamo_controlador(){
			$codigo=mainModel::decryption($_POST['prestamo_codigo_del'] ?? '');
			$codigo=mainModel::limpiar_cadena($codigo);

			$check_prestamo=mainModel::ejecutar_consulta_simple("SELECT prestamo_codigo FROM prestamo WHERE prestamo_codigo='$codigo'");
			if($check_prestamo->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El préstamo que intenta eliminar no existe en el sistema",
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

			$check_pagos=mainModel::ejecutar_consulta_simple("SELECT prestamo_codigo FROM pago WHERE prestamo_codigo='$codigo'");
			$total_pagos=$check_pagos->rowCount();
			if($total_pagos>0){
				$del_pagos=prestamoModelo::eliminar_prestamo_modelo($codigo,"Pago");
				if($del_pagos->rowCount()!=$total_pagos){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No hemos podido eliminar los pagos del préstamo",
						"Tipo"=>"error"
					]);
					exit();
				}
			}

			$check_detalles=mainModel::ejecutar_consulta_simple("SELECT prestamo_codigo FROM detalle WHERE prestamo_codigo='$codigo'");
			$total_detalles=$check_detalles->rowCount();
			if($total_detalles>0){
				$del_detalles=prestamoModelo::eliminar_prestamo_modelo($codigo,"Detalle");
				if($del_detalles->rowCount()!=$total_detalles){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"No hemos podido eliminar los detalles del préstamo",
						"Tipo"=>"error"
					]);
					exit();
				}
			}

			$del_prestamo=prestamoModelo::eliminar_prestamo_modelo($codigo,"Prestamo");
			if($del_prestamo->rowCount()==1){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Préstamo eliminado",
					"Texto"=>"El préstamo ha sido eliminado del sistema satisfactoriamente",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido eliminar el préstamo",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Agregar pago a prestamo ---------*/
		public function agregar_pago_controlador(){
			$codigo=mainModel::decryption($_POST['pago_codigo_reg'] ?? '');
			$codigo=mainModel::limpiar_cadena($codigo);
			$monto=mainModel::limpiar_cadena($_POST['pago_monto_reg'] ?? '');

			$check_prestamo=mainModel::ejecutar_consulta_simple("SELECT * FROM prestamo WHERE prestamo_codigo='$codigo'");
			if($check_prestamo->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El préstamo al que intenta agregar el pago no existe",
					"Tipo"=>"error"
				]);
				exit();
			}else{
				$datos_prestamo=$check_prestamo->fetch();
			}

			if($monto=="" || !is_numeric($monto) || (float)$monto<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El monto del pago debe ser mayor a 0",
					"Tipo"=>"error"
				]);
				exit();
			}

			$monto=number_format((float)$monto,2,'.','');
			$pendiente=number_format((float)$datos_prestamo['prestamo_total']-(float)$datos_prestamo['prestamo_pagado'],2,'.','');

			if((float)$monto > (float)$pendiente){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El monto a pagar no puede superar el saldo pendiente (".MONEDA.$pendiente.")",
					"Tipo"=>"error"
				]);
				exit();
			}

			$datos_pago=[
				"Total"=>$monto,
				"Fecha"=>date("Y-m-d"),
				"Codigo"=>$codigo
			];

			$agregar_pago=prestamoModelo::agregar_pago_modelo($datos_pago);
			if($agregar_pago->rowCount()==1){
				$nuevo_pagado=number_format((float)$datos_prestamo['prestamo_pagado']+(float)$monto,2,'.','');
				$datos_up=[
					"Tipo"=>"Pago",
					"Monto"=>$nuevo_pagado,
					"Codigo"=>$codigo
				];
				prestamoModelo::actualizar_prestamo_modelo($datos_up);
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Pago registrado",
					"Texto"=>"El pago de ".MONEDA.$monto." se registró con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido registrar el pago",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- Actualizar prestamo ---------*/
		public function actualizar_prestamo_controlador(){
			$codigo=mainModel::decryption($_POST['prestamo_codigo_up'] ?? '');
			$codigo=mainModel::limpiar_cadena($codigo);

			$check_prestamo=mainModel::ejecutar_consulta_simple("SELECT * FROM prestamo WHERE prestamo_codigo='$codigo'");
			if($check_prestamo->rowCount()<=0){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos encontrado el préstamo en el sistema",
					"Tipo"=>"error"
				]);
				exit();
			}else{
				$datos_prestamo=$check_prestamo->fetch();
			}

			$estado=mainModel::limpiar_cadena($_POST['prestamo_estado_up'] ?? '');
			$observacion=mainModel::limpiar_cadena($_POST['prestamo_observacion_up'] ?? '');

			if($estado!="Reservacion" && $estado!="Prestamo" && $estado!="Finalizado"){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"El estado del préstamo no es válido",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($estado=="Finalizado" && (float)$datos_prestamo['prestamo_pagado'] < (float)$datos_prestamo['prestamo_total']){
				echo json_encode([
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No puedes finalizar el préstamo porque aún tiene un saldo pendiente de pago",
					"Tipo"=>"error"
				]);
				exit();
			}

			if($observacion!=""){
				if(mainModel::verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ#().,\- ]{1,400}",$observacion)){
					echo json_encode([
						"Alerta"=>"simple",
						"Titulo"=>"Ocurrió un error inesperado",
						"Texto"=>"La OBSERVACIÓN no coincide con el formato solicitado",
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

			$datos_up=[
				"Tipo"=>"Prestamo",
				"Estado"=>$estado,
				"Observacion"=>$observacion,
				"Codigo"=>$codigo
			];

			if(prestamoModelo::actualizar_prestamo_modelo($datos_up)){
				$alerta=[
					"Alerta"=>"recargar",
					"Titulo"=>"Préstamo actualizado",
					"Texto"=>"Los datos del préstamo se actualizaron con éxito",
					"Tipo"=>"success"
				];
			}else{
				$alerta=[
					"Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No hemos podido actualizar los datos del préstamo",
					"Tipo"=>"error"
				];
			}
			echo json_encode($alerta);
		}
	}
