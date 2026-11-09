<?php
require_once "mainModel.php";

class cajaModelo extends mainModel {

    protected static function agregar_caja_modelo($datos){
        $sql = mainModel::conectar()->prepare("INSERT INTO caja(fecha, concepto, tipo, monto, responsable, estado) VALUES(:Fecha, :Concepto, :Tipo, :Monto, :Responsable, :Estado)");
        $sql->bindParam(":Fecha", $datos['Fecha']);
        $sql->bindParam(":Concepto", $datos['Concepto']);
        $sql->bindParam(":Tipo", $datos['Tipo']);
        $sql->bindParam(":Monto", $datos['Monto']);
        $sql->bindParam(":Responsable", $datos['Responsable']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        return $sql;
    }

    protected static function eliminar_caja_modelo($id){
        $sql = mainModel::conectar()->prepare("DELETE FROM caja WHERE id=:ID");
        $sql->bindParam(":ID", $id);
        $sql->execute();
        return $sql;
    }
}