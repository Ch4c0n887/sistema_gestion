<?php
    require_once 'mainModel.php';

    /*------------ Modelo de Curso ------------------*/
    class cursoModel extends mainModel {
        
        // Registrar curso en la tabla 'cursos'
        protected function add_curso_model($data){
            $pdo = mainModel::conectar();
            $sql = $pdo->prepare("INSERT INTO cursos(codigo, nombre_curso, seccion, codigo_programa, duracion, modalidad, turno, cupo_maximo, estado)
            VALUES(:Codigo, :NombreCurso, :Seccion, :CodigoPrograma, :Duracion, :Modalidad, :Turno, :CupoMaximo, :Estado)");
            
            $sql->bindParam(":Codigo", $data['Codigo']);
            $sql->bindParam(":NombreCurso", $data['NombreCurso']);
            $sql->bindParam(":Seccion", $data['Seccion']);
            $sql->bindParam(":CodigoPrograma", $data['CodigoPrograma']);
            $sql->bindParam(":Duracion", $data['Duracion']);
            $sql->bindParam(":Modalidad", $data['Modalidad']);
            $sql->bindParam(":Turno", $data['Turno']);
            $sql->bindParam(":CupoMaximo", $data['CupoMaximo']);
            $sql->bindParam(":Estado", $data['Estado']);
            
            $sql->execute();
            self::guardar_codigo_autoincremental($pdo, "cursos", "codigo", "codigo_curso", $pdo->lastInsertId());
            return $sql;
        }

        // Actualizar curso en la tabla 'cursos'
        protected function update_curso_model($data){
            $sql = mainModel::conectar()->prepare("UPDATE cursos SET codigo_programa=:CodigoPrograma, nombre_curso=:NombreCurso, seccion=:Seccion, duracion=:Duracion, modalidad=:Modalidad, turno=:Turno, cupo_maximo=:CupoMaximo, estado=:Estado WHERE codigo_curso=:IdCurso");
            
            $sql->bindParam(":IdCurso", $data['IdCurso']);
            $sql->bindParam(":CodigoPrograma", $data['CodigoPrograma']);
            $sql->bindParam(":NombreCurso", $data['NombreCurso']);
            $sql->bindParam(":Seccion", $data['Seccion']);
            $sql->bindParam(":Duracion", $data['Duracion']);
            $sql->bindParam(":Modalidad", $data['Modalidad']);
            $sql->bindParam(":Turno", $data['Turno']);
            $sql->bindParam(":CupoMaximo", $data['CupoMaximo']);
            $sql->bindParam(":Estado", $data['Estado']);
            
            $sql->execute();
            return $sql;
        }

        // Deshabilitar / Cambiar estado de curso
        protected function deshabilitar_curso_model($data){
            $sql = mainModel::conectar()->prepare("UPDATE cursos SET estado=:Estado WHERE codigo_curso=:IdCurso");
            $sql->bindParam(":IdCurso", $data['IdCurso']);
            $sql->bindParam(":Estado", $data['Estado']);
            $sql->execute();
            return $sql;
        }

        // Consultar datos de curso
        public function data_curso_model($type, $id_curso){
            if($type == "Only"){
                $sql = mainModel::conectar()->prepare("SELECT c.*, p.nombre_programa, p.estado as estado_programa, m.nombre as nombre_motor, m.codigo_motor, m.estado as estado_motor FROM cursos c LEFT JOIN programa p ON c.codigo_programa = p.codigo_programa LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE c.codigo_curso=:IdCurso");
                $sql->bindParam(":IdCurso", $id_curso);
            }elseif($type == "Count"){
                $sql = mainModel::conectar()->prepare("SELECT codigo_curso FROM cursos");
            }elseif($type == "All"){
                $sql = mainModel::conectar()->prepare("SELECT c.*, p.nombre_programa, p.estado as estado_programa, m.nombre as nombre_motor, m.codigo_motor, m.estado as estado_motor FROM cursos c LEFT JOIN programa p ON c.codigo_programa = p.codigo_programa LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor ORDER BY c.nombre_curso ASC, c.seccion ASC");
            }elseif($type == "Active"){
                $sql = mainModel::conectar()->prepare("SELECT c.*, p.nombre_programa, p.estado as estado_programa, m.nombre as nombre_motor, m.codigo_motor, m.estado as estado_motor FROM cursos c INNER JOIN programa p ON c.codigo_programa = p.codigo_programa INNER JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE c.estado='Activo' AND p.estado='Activo' AND m.estado='Activo' ORDER BY c.nombre_curso ASC, c.seccion ASC");
            }
            $sql->execute();
            return $sql;
        }
    }