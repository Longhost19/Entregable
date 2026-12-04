<?php
	if($peticionAjax){
		require_once "../modelos/cajaModelo.php";
	}else{
		require_once "./modelos/cajaModelo.php";
	}

	class cajaControlador extends cajaModelo {

		/*--------- Validar datos de caja en el servidor ---------*/
		private function validar_datos_caja($fecha, $concepto, $tipo, $monto, $responsable, $estado){
			if($fecha=="" || $concepto=="" || $tipo=="" || $monto=="" || $responsable=="" || ($estado!=="0" && $estado!=="1")){
				return "No has llenado todos los campos que son obligatorios";
			}

			if(mainModel::verificar_fecha($fecha)){
				return "La FECHA ingresada no es válida (use formato AAAA-MM-DD)";
			}

			if(mb_strlen($concepto, 'UTF-8') < 1 || mb_strlen($concepto, 'UTF-8') > 120){
				return "El CONCEPTO debe tener entre 1 y 120 caracteres";
			}

			if($tipo !== "ingreso" && $tipo !== "egreso"){
				return "El TIPO de movimiento debe ser ingreso o egreso";
			}

			if(!is_numeric($monto) || (float)$monto <= 0 || (float)$monto > 9999999999.99){
				return "El MONTO debe ser un número válido mayor a 0";
			}

			if(mb_strlen($responsable, 'UTF-8') < 1 || mb_strlen($responsable, 'UTF-8') > 80){
				return "El RESPONSABLE debe tener entre 1 y 80 caracteres";
			}

			return "";
		}

		/*--------- 1. Agregar movimiento de caja ---------*/
		public function agregar_caja_controlador(){
			$fecha = mainModel::limpiar_cadena($_POST['caja_fecha_reg'] ?? '');
			$concepto = mainModel::limpiar_cadena($_POST['caja_concepto_reg'] ?? '');
			$tipo = mainModel::limpiar_cadena($_POST['caja_tipo_reg'] ?? '');
			$monto = mainModel::limpiar_cadena($_POST['caja_monto_reg'] ?? '');
			$responsable = mainModel::limpiar_cadena($_POST['caja_responsable_reg'] ?? '');
			$estado = mainModel::limpiar_cadena($_POST['caja_estado_reg'] ?? '1');

			$error = $this->validar_datos_caja($fecha, $concepto, $tipo, $monto, $responsable, $estado);
			if($error !== ""){
				echo json_encode([
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => $error,
					"Tipo" => "error"
				]);
				exit();
			}

			$datos_caja_reg = [
				"Fecha" => $fecha,
				"Concepto" => $concepto,
				"Tipo" => $tipo,
				"Monto" => number_format((float)$monto, 2, '.', ''),
				"Responsable" => $responsable,
				"Estado" => (int)$estado
			];

			$agregar_caja = cajaModelo::agregar_caja_modelo($datos_caja_reg);
			if($agregar_caja->rowCount() == 1){
				$alerta = [
					"Alerta" => "recargar",
					"Titulo" => "Movimiento registrado",
					"Texto" => "El movimiento de caja se guardó con éxito",
					"Tipo" => "success"
				];
			}else{
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No hemos podido registrar el movimiento en la base de datos",
					"Tipo" => "error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- 2. Paginador de caja (10 registros por página) ---------*/
		public function paginador_caja_controlador($pagina, $registros, $url){
			$pagina = mainModel::limpiar_cadena($pagina);
			$registros = (int)mainModel::limpiar_cadena($registros);
			if($registros <= 0){ $registros = 10; }
			$url = mainModel::limpiar_cadena($url);
			$url = SERVERURL . $url . "/";
			$tabla = "";

			$pagina = (isset($pagina) && is_numeric($pagina) && (int)$pagina > 0) ? (int)$pagina : 1;
			$inicio = ($pagina > 0) ? (($pagina * $registros) - $registros) : 0;

			$total = cajaModelo::contar_caja_modelo();
			$Npaginas = ($total > 0) ? ceil($total / $registros) : 1;
			$datos = cajaModelo::listar_caja_modelo($inicio, $registros)->fetchAll();

			$ingresos_pagina = 0.0;
			$egresos_pagina = 0.0;

			$tabla .= '<div class="table-responsive">
				<table class="table table-dark table-sm">
					<thead>
						<tr class="text-center roboto-medium">
							<th>#</th>
							<th>FECHA</th>
							<th>CONCEPTO</th>
							<th>TIPO</th>
							<th>MONTO</th>
							<th>RESPONSABLE</th>
							<th>ESTADO</th>
							<th>ACTUALIZAR</th>
							<th>ELIMINAR</th>
						</tr>
					</thead>
					<tbody>';

			if($total >= 1 && $pagina <= $Npaginas){
				$contador = $inicio + 1;
				$reg_inicio = $inicio + 1;
				foreach($datos as $rows){
					$es_ingreso = ($rows['tipo'] === 'ingreso');
					$monto_val = (float)$rows['monto'];

					if($es_ingreso){
						$ingresos_pagina += $monto_val;
						$tipo_badge = '<span class="badge badge-success">Ingreso</span>';
						$monto_html = '<span class="font-weight-bold" style="color: #28a745;">+ '.MONEDA.number_format($monto_val, 2).'</span>';
					}else{
						$egresos_pagina += $monto_val;
						$tipo_badge = '<span class="badge badge-danger">Egreso</span>';
						$monto_html = '<span class="font-weight-bold" style="color: #dc3545;">- '.MONEDA.number_format($monto_val, 2).'</span>';
					}

					$estado_txt = ($rows['estado'] == 1)
						? '<span class="badge badge-info">Activo</span>'
						: '<span class="badge badge-secondary">Inactivo</span>';

					$tabla .= '<tr class="text-center">
						<td>'.$contador.'</td>
						<td>'.date("d/m/Y", strtotime($rows['fecha'])).'</td>
						<td>'.htmlspecialchars($rows['concepto'], ENT_QUOTES, 'UTF-8').'</td>
						<td>'.$tipo_badge.'</td>
						<td>'.$monto_html.'</td>
						<td>'.htmlspecialchars($rows['responsable'], ENT_QUOTES, 'UTF-8').'</td>
						<td>'.$estado_txt.'</td>
						<td>
							<a href="'.SERVERURL.'caja-update/'.mainModel::encryption($rows['id']).'/" class="btn btn-success"><i class="fas fa-sync-alt"></i></a>
						</td>
						<td>
							<form class="FormularioAjax" action="'.SERVERURL.'ajax/cajaAjax.php" method="POST" data-form="delete" autocomplete="off">
								<input type="hidden" name="caja_id_del" value="'.mainModel::encryption($rows['id']).'">
								<button type="submit" class="btn btn-warning"><i class="far fa-trash-alt"></i></button>
							</form>
						</td>
					</tr>';
					$contador++;
				}
				$reg_final = $contador - 1;
			}else{
				if($total >= 1){
					$tabla .= '<tr class="text-center"><td colspan="9">
						<a href="'.$url.'" class="btn btn-raised btn-primary btn-sm">Haga clic acá para recargar el listado</a>
					</td></tr>';
				}else{
					$tabla .= '<tr class="text-center"><td colspan="9">No hay registros en el sistema</td></tr>';
				}
			}

			$total_pagina = $ingresos_pagina - $egresos_pagina;
			$color_total_pagina = ($total_pagina >= 0) ? '#28a745' : '#dc3545';

			$tabla .= '</tbody>
				<tfoot>
					<tr class="text-center font-weight-bold">
						<td colspan="3" class="text-right">TOTALES DE LA PÁGINA:</td>
						<td colspan="2" style="color: #28a745;">Ingresos: '.MONEDA.number_format($ingresos_pagina, 2).'</td>
						<td colspan="2" style="color: #dc3545;">Egresos: '.MONEDA.number_format($egresos_pagina, 2).'</td>
						<td colspan="2" style="color: '.$color_total_pagina.';">Total Página: '.MONEDA.number_format($total_pagina, 2).'</td>
					</tr>
				</tfoot>
			</table></div>';

			if($total >= 1 && $pagina <= $Npaginas){
				$tabla .= '<p class="text-right">Mostrando movimientos '.$reg_inicio.' al '.$reg_final.' de un total de '.$total.'</p>';
				$tabla .= mainModel::paginador_tablas($pagina, $Npaginas, $url, 7);
			}

			return $tabla;
		}

		/*--------- 3. Eliminar movimiento de caja ---------*/
		public function eliminar_caja_controlador(){
			$id = mainModel::decryption($_POST['caja_id_del'] ?? '');
			$id = mainModel::limpiar_cadena($id);

			if($id == "" || !is_numeric($id)){
				echo json_encode([
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "El identificador del movimiento no es válido",
					"Tipo" => "error"
				]);
				exit();
			}

			$check_caja = cajaModelo::datos_caja_modelo("Unico", (int)$id);
			if($check_caja->rowCount() <= 0){
				echo json_encode([
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "El movimiento que intenta eliminar no existe en el sistema",
					"Tipo" => "error"
				]);
				exit();
			}

			$eliminar_caja = cajaModelo::eliminar_caja_modelo((int)$id);
			if($eliminar_caja->rowCount() == 1){
				$alerta = [
					"Alerta" => "recargar",
					"Titulo" => "Movimiento eliminado",
					"Texto" => "El movimiento ha sido eliminado del sistema satisfactoriamente",
					"Tipo" => "success"
				];
			}else{
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No hemos podido eliminar el movimiento, intente nuevamente",
					"Tipo" => "error"
				];
			}
			echo json_encode($alerta);
		}

		/*--------- 4. Datos movimiento de caja ---------*/
		public function datos_caja_controlador($tipo, $id){
			$tipo = mainModel::limpiar_cadena($tipo);
			$id = mainModel::decryption($id);
			$id = mainModel::limpiar_cadena($id);

			return cajaModelo::datos_caja_modelo($tipo, (int)$id);
		}

		/*--------- 5. Actualizar movimiento de caja ---------*/
		public function actualizar_caja_controlador(){
			$id = mainModel::decryption($_POST['caja_id_up'] ?? '');
			$id = mainModel::limpiar_cadena($id);

			if($id == "" || !is_numeric($id)){
				echo json_encode([
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "El identificador del movimiento no es válido",
					"Tipo" => "error"
				]);
				exit();
			}

			$check_caja = cajaModelo::datos_caja_modelo("Unico", (int)$id);
			if($check_caja->rowCount() <= 0){
				echo json_encode([
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No hemos encontrado el movimiento en el sistema",
					"Tipo" => "error"
				]);
				exit();
			}

			$fecha = mainModel::limpiar_cadena($_POST['caja_fecha_up'] ?? '');
			$concepto = mainModel::limpiar_cadena($_POST['caja_concepto_up'] ?? '');
			$tipo = mainModel::limpiar_cadena($_POST['caja_tipo_up'] ?? '');
			$monto = mainModel::limpiar_cadena($_POST['caja_monto_up'] ?? '');
			$responsable = mainModel::limpiar_cadena($_POST['caja_responsable_up'] ?? '');
			$estado = mainModel::limpiar_cadena($_POST['caja_estado_up'] ?? '1');

			$error = $this->validar_datos_caja($fecha, $concepto, $tipo, $monto, $responsable, $estado);
			if($error !== ""){
				echo json_encode([
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => $error,
					"Tipo" => "error"
				]);
				exit();
			}

			$datos_caja_up = [
				"Fecha" => $fecha,
				"Concepto" => $concepto,
				"Tipo" => $tipo,
				"Monto" => number_format((float)$monto, 2, '.', ''),
				"Responsable" => $responsable,
				"Estado" => (int)$estado,
				"ID" => (int)$id
			];

			if(cajaModelo::actualizar_caja_modelo($datos_caja_up)){
				$alerta = [
					"Alerta" => "recargar",
					"Titulo" => "Movimiento actualizado",
					"Texto" => "Los datos del movimiento se actualizaron con éxito",
					"Tipo" => "success"
				];
			}else{
				$alerta = [
					"Alerta" => "simple",
					"Titulo" => "Ocurrió un error inesperado",
					"Texto" => "No hemos podido actualizar los datos del movimiento",
					"Tipo" => "error"
				];
			}
			echo json_encode($alerta);
		}
	}
