<?php
    require_once 'mainModel.php';

    /*------------ Modelo de Estudiante ------------------*/
    class estudianteModel extends mainModel {
        
        // INSERT INTO Tabla(campo1,campo2...) VALUES(:marcador1,:marcador2...)
        protected function add_estudiante_model($data){
            $sql = mainModel::conectar()->prepare("INSERT INTO estudiante(cedula, nombres, apellidos, fecha_nacimiento, sexo, lugar_nacimiento, telefono, direccion_habitacion, correo, profesion_oficio, trabaja, lugar_trabajo, carga_familiar, religion, estudia, institucion, grado_instruccion, edad) 
            VALUES(:Cedula, :Nombres, :Apellidos, :FechaNacimiento, :Sexo, :LugarNacimiento, :Telefono, :DireccionHabitacion, :Correo, :ProfesionOficio, :Trabaja, :LugarTrabajo, :CargaFamiliar, :Religion, :Estudia, :Institucion, :GradoInstruccion, :Edad)");
            
            $sql->bindParam(":Cedula", $data['Cedula']);
            $sql->bindParam(":Nombres", $data['Nombres']);
            $sql->bindParam(":Apellidos", $data['Apellidos']);
            $sql->bindParam(":FechaNacimiento", $data['FechaNacimiento']);
            $sql->bindParam(":Sexo", $data['Sexo']);
            $sql->bindParam(":LugarNacimiento", $data['LugarNacimiento']);
            $sql->bindParam(":Telefono", $data['Telefono']);
            $sql->bindParam(":DireccionHabitacion", $data['DireccionHabitacion']);
            $sql->bindParam(":Correo", $data['Correo']);
            $sql->bindParam(":ProfesionOficio", $data['ProfesionOficio']);
            $sql->bindParam(":Trabaja", $data['Trabaja']);
            $sql->bindParam(":LugarTrabajo", $data['LugarTrabajo']);
            $sql->bindParam(":CargaFamiliar", $data['CargaFamiliar']);
            $sql->bindParam(":Religion", $data['Religion']);
            $sql->bindParam(":Estudia", $data['Estudia']);
            $sql->bindParam(":Institucion", $data['Institucion']);
            $sql->bindParam(":GradoInstruccion", $data['GradoInstruccion']);
            $sql->bindParam(":Edad", $data['Edad']);
            
            $sql->execute();
            return $sql;
        }

        // UPDATE estudiante SET campo1=:Marcador1... WHERE cedula=:Cedula
        protected function update_estudiante_model($data){
            $sql=mainModel::conectar()->prepare("UPDATE estudiante SET nombres=:Nombres, apellidos=:Apellidos, fecha_nacimiento=:FechaNacimiento, sexo=:Sexo, lugar_nacimiento=:LugarNacimiento, telefono=:Telefono, direccion_habitacion=:DireccionHabitacion, correo=:Correo, profesion_oficio=:ProfesionOficio, trabaja=:Trabaja, lugar_trabajo=:LugarTrabajo, carga_familiar=:CargaFamiliar, religion=:Religion, estudia=:Estudia, institucion=:Institucion, grado_instruccion=:GradoInstruccion, edad=:Edad WHERE cedula=:Cedula");
            
            $sql->bindParam(":Cedula", $data['Cedula']);
            $sql->bindParam(":Nombres", $data['Nombres']);
            $sql->bindParam(":Apellidos", $data['Apellidos']);
            $sql->bindParam(":FechaNacimiento", $data['FechaNacimiento']);
            $sql->bindParam(":Sexo", $data['Sexo']);
            $sql->bindParam(":LugarNacimiento", $data['LugarNacimiento']);
            $sql->bindParam(":Telefono", $data['Telefono']);
            $sql->bindParam(":DireccionHabitacion", $data['DireccionHabitacion']);
            $sql->bindParam(":Correo", $data['Correo']);
            $sql->bindParam(":ProfesionOficio", $data['ProfesionOficio']);
            $sql->bindParam(":Trabaja", $data['Trabaja']);
            $sql->bindParam(":LugarTrabajo", $data['LugarTrabajo']);
            $sql->bindParam(":CargaFamiliar", $data['CargaFamiliar']);
            $sql->bindParam(":Religion", $data['Religion']);
            $sql->bindParam(":Estudia", $data['Estudia']);
            $sql->bindParam(":Institucion", $data['Institucion']);
            $sql->bindParam(":GradoInstruccion", $data['GradoInstruccion']);
            $sql->bindParam(":Edad", $data['Edad']);
            
            $sql->execute();
            return $sql;
        }

        // DELETE FROM estudiante WHERE cedula=:Cedula
        protected function delete_estudiante_model($cedula){
            $sql = mainModel::conectar()->prepare("DELETE FROM estudiante WHERE cedula=:Cedula");
            $sql->bindParam(":Cedula", $cedula);
            $sql->execute();
            return $sql;
        }

        // SELECT FROM estudiante
        protected function data_estudiante_model($type, $cedula){
            if($type == "Only"){
                $sql = mainModel::conectar()->prepare("SELECT * FROM estudiante WHERE cedula=:Cedula");
                $sql->bindParam(":Cedula", $cedula);
            }elseif($type == "Count"){
                $sql = mainModel::conectar()->prepare("SELECT cedula FROM estudiante");
            }elseif($type == "All"){
                $sql = mainModel::conectar()->prepare("SELECT * FROM estudiante ORDER BY apellidos ASC"); // Mejor ordenar alfabéticamente por apellidos
            }
            $sql->execute();
            return $sql;
        }
    }