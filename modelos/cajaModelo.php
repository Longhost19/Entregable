<?php
	require_once "mainModel.php";

	class cajaModelo extends mainModel {

		/*--------- Modelo agregar movimiento de caja ---------*/
		protected static function agregar_caja_modelo($datos){
			$sql = mainModel::conectar()->prepare("INSERT INTO caja(fecha, concepto, tipo, monto, responsable, estado) VALUES(:Fecha, :Concepto, :Tipo, :Monto, :Responsable, :Estado)");
			$sql->bindParam(":Fecha", $datos['Fecha']);
			$sql->bindParam(":Concepto", $datos['Concepto']);
			$sql->bindParam(":Tipo", $datos['Tipo']);
			$sql->bindParam(":Monto", $datos['Monto']);
			$sql->bindParam(":Responsable", $datos['Responsable']);
			$sql->bindParam(":Estado", $datos['Estado'], PDO::PARAM_INT);
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo listar movimientos de caja paginados ---------*/
		protected static function listar_caja_modelo($inicio, $registros){
			$sql = mainModel::conectar()->prepare("SELECT * FROM caja ORDER BY fecha DESC, id DESC LIMIT :Registros OFFSET :Inicio");
			$sql->bindValue(":Registros", (int)$registros, PDO::PARAM_INT);
			$sql->bindValue(":Inicio", (int)$inicio, PDO::PARAM_INT);
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo contar registros de caja ---------*/
		protected static function contar_caja_modelo(){
			$sql = mainModel::conectar()->prepare("SELECT COUNT(id) FROM caja");
			$sql->execute();
			return (int)$sql->fetchColumn();
		}

		/*--------- Modelo totales generales de caja ---------*/
		protected static function totales_caja_modelo(){
			$sql = mainModel::conectar()->prepare("SELECT 
				COALESCE(SUM(CASE WHEN tipo='ingreso' THEN monto ELSE 0 END), 0) AS total_ingresos,
				COALESCE(SUM(CASE WHEN tipo='egreso' THEN monto ELSE 0 END), 0) AS total_egresos
				FROM caja");
			$sql->execute();
			return $sql->fetch(PDO::FETCH_ASSOC);
		}

		/*--------- Modelo datos movimiento de caja (obtener por id / conteo) ---------*/
		protected static function datos_caja_modelo($tipo, $id){
			if($tipo == "Unico"){
				$sql = mainModel::conectar()->prepare("SELECT * FROM caja WHERE id=:ID");
				$sql->bindParam(":ID", $id, PDO::PARAM_INT);
			}elseif($tipo == "Conteo"){
				$sql = mainModel::conectar()->prepare("SELECT id FROM caja");
			}
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo actualizar movimiento de caja ---------*/
		protected static function actualizar_caja_modelo($datos){
			$sql = mainModel::conectar()->prepare("UPDATE caja SET fecha=:Fecha, concepto=:Concepto, tipo=:Tipo, monto=:Monto, responsable=:Responsable, estado=:Estado WHERE id=:ID");
			$sql->bindParam(":Fecha", $datos['Fecha']);
			$sql->bindParam(":Concepto", $datos['Concepto']);
			$sql->bindParam(":Tipo", $datos['Tipo']);
			$sql->bindParam(":Monto", $datos['Monto']);
			$sql->bindParam(":Responsable", $datos['Responsable']);
			$sql->bindParam(":Estado", $datos['Estado'], PDO::PARAM_INT);
			$sql->bindParam(":ID", $datos['ID'], PDO::PARAM_INT);
			$sql->execute();
			return $sql;
		}

		/*--------- Modelo eliminar movimiento de caja ---------*/
		protected static function eliminar_caja_modelo($id){
			$sql = mainModel::conectar()->prepare("DELETE FROM caja WHERE id=:ID");
			$sql->bindParam(":ID", $id, PDO::PARAM_INT);
			$sql->execute();
			return $sql;
		}
	}
