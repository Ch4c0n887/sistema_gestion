<?php
    require_once 'mainModel.php';

    /*------------ Modelo de Programa ------------------*/
    class programaModel extends mainModel {
        
        // Registrar programa
        protected function add_programa_model($data){
            $sql = mainModel::conectar()->prepare("INSERT INTO programa(nombre_programa, codigo_motor_asociado, estado) 
            VALUES(:NombrePrograma, :CodigoMotorAsociado, :Estado)");
            
            $sql->bindParam(":NombrePrograma", $data['NombrePrograma']);
            $sql->bindParam(":CodigoMotorAsociado", $data['CodigoMotorAsociado']);
            $sql->bindParam(":Estado", $data['Estado']);
            
            $sql->execute();
            return $sql;
        }

        // Actualizar programa
        protected function update_programa_model($data){
            $sql = mainModel::conectar()->prepare("UPDATE programa SET nombre_programa=:NombrePrograma, codigo_motor_asociado=:CodigoMotorAsociado, estado=:Estado WHERE codigo_programa=:CodigoPrograma");
            
            $sql->bindParam(":CodigoPrograma", $data['CodigoPrograma']);
            $sql->bindParam(":NombrePrograma", $data['NombrePrograma']);
            $sql->bindParam(":CodigoMotorAsociado", $data['CodigoMotorAsociado']);
            $sql->bindParam(":Estado", $data['Estado']);
            
            $sql->execute();
            return $sql;
        }

        // Deshabilitar / Cambiar estado de programa
        protected function deshabilitar_programa_model($data){
            $sql = mainModel::conectar()->prepare("UPDATE programa SET estado=:Estado WHERE codigo_programa=:CodigoPrograma");
            $sql->bindParam(":CodigoPrograma", $data['CodigoPrograma']);
            $sql->bindParam(":Estado", $data['Estado']);
            $sql->execute();
            return $sql;
        }

        // Consultar datos de programa (CAMBIADO A PUBLIC para permitir acceso externo seguro)
        public function data_programa_model($type, $codigo_programa){
            if($type == "Only"){
                $sql = mainModel::conectar()->prepare("SELECT p.*, m.nombre as nombre_motor FROM programa p LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE p.codigo_programa=:CodigoPrograma");
                $sql->bindParam(":CodigoPrograma", $codigo_programa);
            }elseif($type == "Count"){
                $sql = mainModel::conectar()->prepare("SELECT codigo_programa FROM programa");
            }elseif($type == "All"){
                $sql = mainModel::conectar()->prepare("SELECT p.*, m.nombre as nombre_motor FROM programa p LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor ORDER BY p.nombre_programa ASC");
            }elseif($type == "Active"){
                $sql = mainModel::conectar()->prepare("SELECT p.*, m.nombre as nombre_motor FROM programa p LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE p.estado='Activo' ORDER BY p.nombre_programa ASC");
            }
            $sql->execute();
            return $sql;
        }
    }