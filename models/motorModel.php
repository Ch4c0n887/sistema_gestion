<?php
    require_once 'mainModel.php';

    /*------------ Modelo de Motor ------------------*/
    class motorModel extends mainModel {
        
        // Registrar motor
        protected function add_motor_model($data){
            $pdo = mainModel::conectar();
            $sql = $pdo->prepare("INSERT INTO motor_asociado(codigo, nombre, descripcion, estado)
            VALUES(:Codigo, :Nombre, :Descripcion, :Estado)");
            
            $sql->bindParam(":Codigo", $data['Codigo']);
            $sql->bindParam(":Nombre", $data['Nombre']);
            $sql->bindParam(":Descripcion", $data['Descripcion']);
            $sql->bindParam(":Estado", $data['Estado']);
            
            $sql->execute();
            self::guardar_codigo_autoincremental($pdo, "motor_asociado", "codigo", "codigo_motor", $pdo->lastInsertId());
            return $sql;
        }

        // Actualizar motor
        protected function update_motor_model($data){
            $sql = mainModel::conectar()->prepare("UPDATE motor_asociado SET nombre=:Nombre, descripcion=:Descripcion, estado=:Estado WHERE codigo_motor=:CodigoMotor");
            
            $sql->bindParam(":CodigoMotor", $data['CodigoMotor']);
            $sql->bindParam(":Nombre", $data['Nombre']);
            $sql->bindParam(":Descripcion", $data['Descripcion']);
            $sql->bindParam(":Estado", $data['Estado']);
            
            $sql->execute();
            return $sql;
        }

        // Deshabilitar / Cambiar estado de motor (En lugar de eliminar)
        protected function deshabilitar_motor_model($data){
            $sql = mainModel::conectar()->prepare("UPDATE motor_asociado SET estado=:Estado WHERE codigo_motor=:CodigoMotor");
            $sql->bindParam(":CodigoMotor", $data['CodigoMotor']);
            $sql->bindParam(":Estado", $data['Estado']);
            $sql->execute();
            return $sql;
        }

        // Consultar datos de motor
        public function data_motor_model($type, $codigo_motor){
            $sql = null;
            if($type == "Only"){
                $sql = mainModel::conectar()->prepare("SELECT * FROM motor_asociado WHERE codigo_motor=:CodigoMotor");
                $sql->bindParam(":CodigoMotor", $codigo_motor);
            }elseif($type == "Count"){
                $sql = mainModel::conectar()->prepare("SELECT codigo_motor FROM motor_asociado");
            }elseif($type == "All"){
                $sql = mainModel::conectar()->prepare("SELECT * FROM motor_asociado ORDER BY nombre ASC");
            }elseif($type == "Active"){
                $sql = mainModel::conectar()->prepare("SELECT * FROM motor_asociado WHERE estado='Activo' ORDER BY nombre ASC");
            }
            
            if($sql){
                $sql->execute();
            }
            return $sql;
        }
    }