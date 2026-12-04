<div class="full-box page-header">
    <h3 class="text-left"><i class="fas fa-wallet fa-fw"></i> &nbsp; GESTIÓN DE CAJA</h3>
</div>

<div class="container-fluid mb-4">
    <form class="FormularioAjax" action="<?php echo SERVERURL; ?>ajax/cajaAjax.php" method="POST" data-form="save" autocomplete="off">
        <div class="row">
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="caja_fecha">Fecha</label>
                    <input type="date" class="form-control" name="caja_fecha_reg" id="caja_fecha" required value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
            <div class="col-12 col-md-5">
                <div class="form-group">
                    <label for="caja_concepto">Concepto</label>
                    <input type="text" class="form-control" name="caja_concepto_reg" id="caja_concepto" maxlength="120" required>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label for="caja_tipo">Tipo de Movimiento</label>
                    <select class="form-control" name="caja_tipo_reg" id="caja_tipo" required>
                        <option value="ingreso">Ingreso</option>
                        <option value="egreso">Egreso</option>
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label for="caja_monto">Monto (<?php echo MONEDA; ?>)</label>
                    <input type="number" step="0.01" min="0.01" class="form-control" name="caja_monto_reg" id="caja_monto" required>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label for="caja_responsable">Responsable</label>
                    <input type="text" class="form-control" name="caja_responsable_reg" id="caja_responsable" maxlength="80" required value="<?php echo $_SESSION['usuario_spm']; ?>">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label for="caja_estado">Estado</label>
                    <select class="form-control" name="caja_estado_reg" id="caja_estado">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
            </div>
        </div>
        <p class="text-center" style="margin-top: 15px;">
            <button type="submit" class="btn btn-raised btn-info btn-sm"><i class="far fa-save"></i> &nbsp; GUARDAR MOVIMIENTO</button>
        </p>
    </form>
</div>

<div class="container-fluid">
    <?php
        require_once "./controladores/cajaControlador.php";
        $ins_caja = new cajaControlador();
        $pag_actual = isset($pagina[1]) ? $pagina[1] : 1;
        echo $ins_caja->paginador_caja_controlador($pag_actual, 10, $pagina[0]);
    ?>
</div>