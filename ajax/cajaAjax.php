<?php
$peticionAS = true;
require_once "../config/SERVERURL.php";

if(isset($_POST['caja_concepto_reg'])){
    require_once "../controladores/cajaControlador.php";
    $ins_caja = new cajaControlador();
    echo $ins_caja->agregar_caja_controlador();
}else{
    session_start(['name'=>'SPM']);
    session_unset();
    session_destroy();
    header("Location: ".SERVERURL."login/");
    exit();
}