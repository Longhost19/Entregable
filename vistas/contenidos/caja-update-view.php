<?php
    require_once "./controladores/cajaControlador.php";
    $ins_caja = new cajaControlador();
    $datos_caja = $ins_caja->datos_caja_controlador("Unico", $pagina[1] ?? '');

    if($datos_caja->rowCount() == 1){
        $campos = $datos_caja->fetch();
?>
<div class="full-box page-header">
    <h3 class="text-left"><i class="fas fa-sync-alt fa-fw"></i> &nbsp; ACTUALIZAR MOVIMIENTO DE CAJA</h3>
</div>

<div class="container-fluid mb-3">
    <a href="<?php echo SERVERURL; ?>caja-list/" class="btn btn-raised btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> &nbsp; VOLVER AL LISTADO</a>
</div>

<div class="container-fluid mb-4">
    <form class="FormularioAjax" action="<?php echo SERVERURL; ?>ajax/cajaAjax.php" method="POST" data-form="update" autocomplete="off">
        <input type="hidden" name="caja_id_up" value="<?php echo mainModel::encryption($campos['id']); ?>">
        <div class="row">
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="caja_fecha">Fecha</label>
                    <input type="date" class="form-control" name="caja_fecha_up" id="caja_fecha" required value="<?php echo $campos['fecha']; ?>">
                </div>
            </div>
            <div class="col-12 col-md-5">
                <div class="form-group">
                    <label for="caja_concepto">Concepto</label>
                    <input type="text" class="form-control" name="caja_concepto_up" id="caja_concepto" maxlength="120" required value="<?php echo htmlspecialchars($campos['concepto'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label for="caja_tipo">Tipo</label>
                    <select class="form-control" name="caja_tipo_up" id="caja_tipo" required>
                        <option value="ingreso" <?php if($campos['tipo']=="ingreso"){ echo "selected"; } ?>>Ingreso</option>
                        <option value="egreso" <?php if($campos['tipo']=="egreso"){ echo "selected"; } ?>>Egreso</option>
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label for="caja_monto">Monto (<?php echo MONEDA; ?>)</label>
                    <input type="number" step="0.01" min="0.01" class="form-control" name="caja_monto_up" id="caja_monto" required value="<?php echo $campos['monto']; ?>">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label for="caja_responsable">Responsable</label>
                    <input type="text" class="form-control" name="caja_responsable_up" id="caja_responsable" maxlength="80" required value="<?php echo htmlspecialchars($campos['responsable'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label for="caja_estado">Estado</label>
                    <select class="form-control" name="caja_estado_up" id="caja_estado">
                        <option value="1" <?php if($campos['estado']==1){ echo "selected"; } ?>>Activo</option>
                        <option value="0" <?php if($campos['estado']==0){ echo "selected"; } ?>>Inactivo</option>
                    </select>
                </div>
            </div>
        </div>
        <p class="text-center" style="margin-top: 15px;">
            <button type="submit" class="btn btn-raised btn-success btn-sm"><i class="fas fa-sync-alt"></i> &nbsp; ACTUALIZAR</button>
        </p>
    </form>
</div>
<?php }else{ ?>
<div class="alert alert-danger text-center" role="alert">
    <p><i class="fas fa-exclamation-triangle fa-5x"></i></p>
    <h4 class="alert-heading">¡Ocurrió un error inesperado!</h4>
    <p class="mb-0">No hemos encontrado la información del movimiento seleccionado.</p>
</div>
<?php } ?>