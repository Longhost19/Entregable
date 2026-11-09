<?php
if($peticionAS){
    require_once "../modelos/cajaModelo.php";
}else{
    require_once "./modelos/cajaModelo.php";
}

class cajaControlador extends cajaModelo {

    /*--- 1. Agregar movimiento ---*/
    public function agregar_caja_controlador(){
        $fecha = mainModel::limpiar_cadena($_POST['caja_fecha_reg']);
        $concepto = mainModel::limpiar_cadena($_POST['caja_concepto_reg']);
        $tipo = mainModel::limpiar_cadena($_POST['caja_tipo_reg']);
        $monto = mainModel::limpiar_cadena($_POST['caja_monto_reg']);
        $responsable = mainModel::limpiar_cadena($_POST['caja_responsable_reg']);
        $estado = mainModel::limpiar_cadena($_POST['caja_estado_reg']);

        if($fecha=="" || $concepto=="" || $tipo=="" || $monto=="" || $responsable==""){
            $alerta = [
                "Alerta" => "simple",
                "Titulo" => "Ocurrió un error inesperado",
                "Texto" => "No has llenado todos los campos que son obligatorios",
                "Tipo" => "error"
            ];
            echo json_encode($alerta);
            exit();
        }

        $datos_caja_reg = [
            "Fecha" => $fecha,
            "Concepto" => $concepto,
            "Tipo" => $tipo,
            "Monto" => $monto,
            "Responsable" => $responsable,
            "Estado" => $estado
        ];

        $agregar_caja = cajaModelo::agregar_caja_modelo($datos_caja_reg);
        if($agregar_caja->rowCount() == 1){
            $alerta = [
                "Alerta" => "limpiar",
                "Titulo" => "Movimiento registrado",
                "Texto" => "El movimiento de caja se guardó con éxito",
                "Tipo" => "success"
            ];
        }else{
            $alerta = [
                "Alerta" => "simple",
                "Titulo" => "Ocurrió un error inesperado",
                "Texto" => "No hemos podido registrar el movimiento",
                "Tipo" => "error"
            ];
        }
        echo json_encode($alerta);
    }

    /*--- 2. Paginador de caja ---*/
    public function paginador_caja_controlador($pagina, $registros, $url){
        $pagina = mainModel::limpiar_cadena($pagina);
        $registros = mainModel::limpiar_cadena($registros);
        $url = mainModel::limpiar_cadena($url);
        $url = SERVERURL . $url . "/";
        $tabla = "";

        $pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
        $inicio = ($pagina > 0) ? (($pagina * $registros) - $registros) : 0;

        $conexion = mainModel::conectar();

        $datos = $conexion->query("SELECT * FROM caja ORDER BY fecha DESC LIMIT $inicio,$registros");
        $datos = $datos->fetchAll();

        $total = $conexion->query("SELECT COUNT(id) FROM caja");
        $total = (int) $total->fetchColumn();
        $Npaginas = ceil($total / $registros);

        $total_ingresos = $conexion->query("SELECT SUM(monto) FROM caja WHERE tipo='ingreso'")->fetchColumn() ?: 0;
        $total_egresos = $conexion->query("SELECT SUM(monto) FROM caja WHERE tipo='egreso'")->fetchColumn() ?: 0;
        $total_caja = $total_ingresos - $total_egresos;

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
            foreach($datos as $rows){
                $tipo_badge = ($rows['tipo'] == 'ingreso') ? '<span class="badge badge-success">Ingreso</span>' : '<span class="badge badge-danger">Egreso</span>';
                $estado_txt = ($rows['estado'] == 1) ? 'Activo' : 'Inactivo';

                $tabla .= '<tr class="text-center">
                    <td>'.$contador.'</td>
                    <td>'.date("d/m/Y", strtotime($rows['fecha'])).'</td>
                    <td>'.$rows['concepto'].'</td>
                    <td>'.$tipo_badge.'</td>
                    <td>$'.number_format($rows['monto'], 2).'</td>
                    <td>'.$rows['responsable'].'</td>
                    <td>'.$estado_txt.'</td>
                    <td>
                        <a href="'.SERVERURL.'caja-update/'.mainModel::encryption($rows['id']).'/" class="btn btn-success"><i class="fas fa-sync-alt"></i></a>
                    </td>
                    <td>
                        <form class="FormularioAjax" action="'.SERVERURL.'ajax/cajaAjax.php" method="POST" data-form="delete">
                            <input type="hidden" name="caja_id_del" value="'.mainModel::encryption($rows['id']).'">
                            <button type="submit" class="btn btn-warning"><i class="far fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>';
                $contador++;
            }
        }else{
            $tabla .= '<tr class="text-center"><td colspan="9">No hay registros en el sistema</td></tr>';
        }

        $tabla .= '</tbody>
            <tfoot>
                <tr class="text-center font-weight-bold">
                    <td colspan="4" class="text-right">TOTALES:</td>
                    <td style="color: #28a745;">Ingresos: $'.number_format($total_ingresos,2).'</td>
                    <td style="color: #dc3545;">Egresos: $'.number_format($total_egresos,2).'</td>
                    <td colspan="3" style="color: #17a2b8;">Total Caja: $'.number_format($total_caja,2).'</td>
                </tr>
            </tfoot>
        </table></div>';

        if($total >= 1 && $pagina <= $Npaginas){
            $tabla .= mainModel::paginador_tablas($pagina, $Npaginas, $url, 7);
        }

        return $tabla;
    }

    /*--- 3. Eliminar movimiento ---*/
    public function eliminar_caja_controlador(){
        $id = mainModel::decryption($_POST['caja_id_del']);
        $id = mainModel::limpiar_cadena($id);

        $check_caja = mainModel::ejecutar_consulta_simple("SELECT id FROM caja WHERE id='$id'");
        if($check_caja->rowCount() <= 0){
            $alerta = [
                "Alerta" => "simple",
                "Titulo" => "Ocurrió un error inesperado",
                "Texto" => "El movimiento que intenta eliminar no existe en el sistema",
                "Tipo" => "error"
            ];
            echo json_encode($alerta);
            exit();
        }

        $eliminar_caja = cajaModelo::eliminar_caja_modelo($id);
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
                "Texto" => "No hemos podido eliminar el movimiento",
                "Tipo" => "error"
            ];
        }
        echo json_encode($alerta);
    }

    /*--- 4. Datos movimiento ---*/
    public function datos_caja_controlador($tipo, $id){
        $tipo = mainModel::limpiar_cadena($tipo);
        $id = mainModel::decryption($id);
        $id = mainModel::limpiar_cadena($id);

        return cajaModelo::datos_caja_modelo($tipo, $id);
    }

    /*--- 5. Actualizar movimiento ---*/
    public function actualizar_caja_controlador(){
        $id = mainModel::decryption($_POST['caja_id_up']);
        $id = mainModel::limpiar_cadena($id);

        $fecha = mainModel::limpiar_cadena($_POST['caja_fecha_up']);
        $concepto = mainModel::limpiar_cadena($_POST['caja_concepto_up']);
        $tipo = mainModel::limpiar_cadena($_POST['caja_tipo_up']);
        $monto = mainModel::limpiar_cadena($_POST['caja_monto_up']);
        $responsable = mainModel::limpiar_cadena($_POST['caja_responsable_up']);
        $estado = mainModel::limpiar_cadena($_POST['caja_estado_up']);

        if($fecha=="" || $concepto=="" || $tipo=="" || $monto=="" || $responsable==""){
            $alerta = [
                "Alerta" => "simple",
                "Titulo" => "Ocurrió un error inesperado",
                "Texto" => "No has llenado todos los campos obligatorios",
                "Tipo" => "error"
            ];
            echo json_encode($alerta);
            exit();
        }

        $datos_caja_up = [
            "Fecha" => $fecha,
            "Concepto" => $concepto,
            "Tipo" => $tipo,
            "Monto" => $monto,
            "Responsable" => $responsable,
            "Estado" => $estado,
            "ID" => $id
        ];

        $actualizar_caja = cajaModelo::actualizar_caja_modelo($datos_caja_up);
        if($actualizar_caja->rowCount() == 1){
            $alerta = [
                "Alerta" => "recargar",
                "Titulo" => "Movimiento actualizado",
                "Texto" => "Los datos se actualizaron con éxito",
                "Tipo" => "success"
            ];
        }else{
            $alerta = [
                "Alerta" => "simple",
                "Titulo" => "Ocurrió un error inesperado",
                "Texto" => "No hemos podido actualizar los datos",
                "Tipo" => "error"
            ];
        }
        echo json_encode($alerta);
    }
}