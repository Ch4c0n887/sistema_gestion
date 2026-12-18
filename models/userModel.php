<?php
    require_once __DIR__ . '/mainModel.php';

    /*------------ Modelo de usuario ------------------*/
    class userModel extends mainModel{

        protected function asegurar_columna_foto_model($connection = null){
            try{
                $pdo = $connection ?: $this->conectar();
                $st = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM information_schema.columns
                    WHERE table_schema = DATABASE()
                      AND table_name = 'usuario'
                      AND column_name = 'usuario_foto'
                ");
                $st->execute();
                if((int)$st->fetchColumn() === 0){
                    $pdo->exec("ALTER TABLE usuario ADD COLUMN usuario_foto VARCHAR(255) DEFAULT NULL AFTER usuario_bloqueado");
                }
            }catch(Throwable $e){}
        }

        protected function obtener_roles_model(){
            $sql = $this->conectar()->prepare(
                "SELECT rol_id, rol_descripcion
                FROM rol
                WHERE rol_estatus=1
                    AND rol_descripcion IN ('Administrador', 'Director', 'Administrativo')
                ORDER BY FIELD(rol_descripcion, 'Administrador', 'Director', 'Administrativo')"
            );
            $sql->execute();
            return $sql;
        }

        protected function add_user_model($data){
            $db = $this->conectar();
            $db->beginTransaction();
            try {
                $sql = $this->insert_user_record_model($db, $data, null);
                $userId = (int)$db->lastInsertId();
                $this->save_security_questions_model($userId, $data['SecurityQuestions'], $db);
                $db->commit();
                return ["stmt" => $sql, "id" => $userId];
            } catch (PDOException $e) {
                if($db->inTransaction()){
                    $db->rollBack();
                }
                if(strpos($e->getMessage(), 'usuario_equipo') !== false){
                    $equipoDefault = 1;
                    try {
                        $q = $db->query("SELECT equipo_id FROM equipo LIMIT 1");
                        if($q && ($row = $q->fetch(PDO::FETCH_ASSOC))){
                            $equipoDefault = (int)$row['equipo_id'];
                        }
                    } catch (Throwable $ignore) {}

                    $db->beginTransaction();
                    try{
                        $sql = $this->insert_user_record_model($db, $data, $equipoDefault);
                        $userId = (int)$db->lastInsertId();
                        $this->save_security_questions_model($userId, $data['SecurityQuestions'], $db);
                        $db->commit();
                    }catch(Throwable $insertException){
                        if($db->inTransaction()){
                            $db->rollBack();
                        }
                        throw $insertException;
                    }
                    return ["stmt" => $sql, "id" => $userId];
                }
                throw $e;
            }catch(Throwable $e){
                if($db->inTransaction()){
                    $db->rollBack();
                }
                throw $e;
            }
        }

        private function insert_user_record_model($db, $data, $equipoDefault){
            $columns = "usuario_nombre,usuario_apellido,usuario_email,usuario_telefono,usuario_rol,usuario_username,usuario_password,usuario_estatus";
            $values = ":Nombre,:Apellido,:Email,:Telefono,:Rol,:Username,:Password,:Estatus";
            if($equipoDefault !== null){
                $columns .= ",usuario_equipo";
                $values .= ",:Equipo";
            }
            $sql = $db->prepare("INSERT INTO usuario($columns) VALUES($values)");
            $sql->bindValue(":Nombre", $data['Nombre']);
            $sql->bindValue(":Apellido", $data['Apellido']);
            $sql->bindValue(":Email", $data['Email']);
            $sql->bindValue(":Telefono", $data['Telefono']);
            $sql->bindValue(":Rol", $data['Rol'], PDO::PARAM_INT);
            $sql->bindValue(":Username", $data['Username']);
            $sql->bindValue(":Password", $data['Password']);
            $sql->bindValue(":Estatus", $data['Estatus'], PDO::PARAM_INT);
            if($equipoDefault !== null){
                $sql->bindValue(":Equipo", $equipoDefault, PDO::PARAM_INT);
            }
            $sql->execute();
            return $sql;
        }

        protected function save_security_questions_model($userId, $questions, $connection = null){
            $connection = $connection ?: $this->conectar();
            $sql = $connection->prepare(
                "INSERT INTO usuario_preguntas_seguridad
                    (usuario_id, pregunta_1, respuesta_1_hash, pregunta_2, respuesta_2_hash, pregunta_3, respuesta_3_hash)
                VALUES
                    (:ID, :Question1, :Answer1, :Question2, :Answer2, :Question3, :Answer3)
                ON DUPLICATE KEY UPDATE
                    pregunta_1=VALUES(pregunta_1),
                    respuesta_1_hash=VALUES(respuesta_1_hash),
                    pregunta_2=VALUES(pregunta_2),
                    respuesta_2_hash=VALUES(respuesta_2_hash),
                    pregunta_3=VALUES(pregunta_3),
                    respuesta_3_hash=VALUES(respuesta_3_hash)"
            );
            $sql->bindValue(":ID", (int)$userId, PDO::PARAM_INT);
            for($index = 1; $index <= 3; $index++){
                $sql->bindValue(":Question{$index}", (int)$questions["pregunta_{$index}"], PDO::PARAM_INT);
                $sql->bindValue(":Answer{$index}", $questions["respuesta_{$index}_hash"]);
            }
            $sql->execute();
            return $sql;
        }

        protected function update_user_model($data){
            $passwordSql = isset($data['Password']) ? ", usuario_password=:Password" : "";
            $connection = $this->conectar();
            $connection->beginTransaction();
            try{
                $sql = $connection->prepare(
                    "UPDATE usuario
                    SET usuario_nombre=:Nombre,
                        usuario_apellido=:Apellido,
                        usuario_email=:Email,
                        usuario_telefono=:Telefono,
                        usuario_rol=:Rol,
                        usuario_username=:Username,
                        usuario_estatus=:Estatus" . $passwordSql . "
                    WHERE usuario_id=:ID"
                );
                $sql->bindValue(":ID", $data['ID'], PDO::PARAM_INT);
                $sql->bindValue(":Nombre", $data['Nombre']);
                $sql->bindValue(":Apellido", $data['Apellido']);
                $sql->bindValue(":Email", $data['Email']);
                $sql->bindValue(":Telefono", $data['Telefono']);
                $sql->bindValue(":Rol", $data['Rol'], PDO::PARAM_INT);
                $sql->bindValue(":Username", $data['Username']);
                $sql->bindValue(":Estatus", $data['Estatus'], PDO::PARAM_INT);
                if(isset($data['Password'])){
                    $sql->bindValue(":Password", $data['Password']);
                }
                $sql->execute();
                if(isset($data['SecurityQuestions'])){
                    $this->save_security_questions_model($data['ID'], $data['SecurityQuestions'], $connection);
                }
                $connection->commit();
                return $sql;
            }catch(Throwable $exception){
                if($connection->inTransaction()){
                    $connection->rollBack();
                }
                throw $exception;
            }
        }

        protected function update_profile_model($data){
            $sql = $this->conectar()->prepare(
                "UPDATE usuario
                SET usuario_nombre=:Nombre,
                    usuario_apellido=:Apellido,
                    usuario_email=:Email,
                    usuario_telefono=:Telefono,
                    usuario_username=:Username
                WHERE usuario_id=:ID"
            );
            $sql->bindParam(":ID", $data['ID'], PDO::PARAM_INT);
            $sql->bindParam(":Nombre", $data['Nombre']);
            $sql->bindParam(":Apellido", $data['Apellido']);
            $sql->bindParam(":Email", $data['Email']);
            $sql->bindParam(":Telefono", $data['Telefono']);
            $sql->bindParam(":Username", $data['Username']);
            $sql->execute();
            return $sql;
        }

        protected function update_profile_photo_model($id, $fotoRuta){
            $this->asegurar_columna_foto_model();
            $sql = $this->conectar()->prepare("UPDATE usuario SET usuario_foto=:Foto WHERE usuario_id=:ID");
            if($fotoRuta === null || $fotoRuta === ''){
                $sql->bindValue(":Foto", null, PDO::PARAM_NULL);
            }else{
                $sql->bindValue(":Foto", $fotoRuta, PDO::PARAM_STR);
            }
            $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
            $sql->execute();
            return $sql;
        }

        protected function verify_profile_password_model($id, $password){
            $sql = $this->conectar()->prepare("SELECT usuario_id FROM usuario WHERE usuario_id=:ID AND usuario_password=:Password");
            $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            $sql->bindParam(":Password", $password);
            $sql->execute();
            return $sql;
        }

        protected function update_profile_password_model($id, $password){
            $sql = $this->conectar()->prepare("UPDATE usuario SET usuario_password=:Password WHERE usuario_id=:ID");
            $sql->bindParam(":Password", $password);
            $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql;
        }

        protected function list_users_by_status_model($estatus = null){
            $this->asegurar_columna_foto_model();
            if($estatus === null){
                $sql = $this->conectar()->prepare(
                    "SELECT u.usuario_id, u.usuario_nombre, u.usuario_apellido, u.usuario_email, u.usuario_telefono, u.usuario_rol, u.usuario_username, u.usuario_estatus, u.usuario_bloqueado, u.usuario_foto, r.rol_descripcion
                    FROM usuario u
                    LEFT JOIN rol r ON r.rol_id=u.usuario_rol
                    ORDER BY u.usuario_id DESC"
                );
            }else{
                $sql = $this->conectar()->prepare(
                    "SELECT u.usuario_id, u.usuario_nombre, u.usuario_apellido, u.usuario_email, u.usuario_telefono, u.usuario_rol, u.usuario_username, u.usuario_estatus, u.usuario_bloqueado, u.usuario_foto, r.rol_descripcion
                    FROM usuario u
                    LEFT JOIN rol r ON r.rol_id=u.usuario_rol
                    WHERE u.usuario_estatus=:Estatus
                    ORDER BY u.usuario_id DESC"
                );
                $sql->bindValue(":Estatus", (int)$estatus, PDO::PARAM_INT);
            }
            $sql->execute();
            return $sql;
        }

        protected function list_users_model(){
            return $this->list_users_by_status_model(1);
        }

        protected function list_inactive_users_model(){
            return $this->list_users_by_status_model(0);
        }

                protected function list_history_model($limite = 0){
            $pdo = $this->conectar();
            self::asegurar_tabla_historial_model($pdo);
            $limiteInt = (int)$limite;
            if($limiteInt > 0){
                $sql = $pdo->prepare(
                    "SELECT id_movimiento, usuario_id, usuario_username, usuario_nombre, modulo, accion, registro_id, detalle, ip_origen, fecha_hora
                    FROM historial_movimientos
                    ORDER BY id_movimiento DESC
                    LIMIT :Limite"
                );
                $sql->bindValue(":Limite", $limiteInt, PDO::PARAM_INT);
            }else{
                $sql = $pdo->prepare(
                    "SELECT id_movimiento, usuario_id, usuario_username, usuario_nombre, modulo, accion, registro_id, detalle, ip_origen, fecha_hora
                    FROM historial_movimientos
                    ORDER BY id_movimiento DESC"
                );
            }
            $sql->execute();
            return $sql;
        }

        protected function user_metrics_model(){
            $sql = $this->conectar()->prepare(
                "SELECT COUNT(*) AS total,
                        SUM(CASE WHEN usuario_estatus=1 THEN 1 ELSE 0 END) AS activos,
                        SUM(CASE WHEN usuario_estatus=0 THEN 1 ELSE 0 END) AS inactivos,
                        (SELECT COUNT(*) FROM rol
                         WHERE rol_estatus=1
                           AND rol_descripcion IN ('Administrador', 'Director', 'Administrativo')) AS roles
                FROM usuario"
            );
            $sql->execute();
            return $sql;
        }

        protected function get_user_model($id){
            $this->asegurar_columna_foto_model();
            $sql = $this->conectar()->prepare(
                "SELECT u.usuario_id, u.usuario_nombre, u.usuario_apellido, u.usuario_email, u.usuario_telefono, u.usuario_rol, u.usuario_username, u.usuario_estatus, u.usuario_bloqueado, u.usuario_foto, r.rol_descripcion
                FROM usuario u
                LEFT JOIN rol r ON r.rol_id=u.usuario_rol
                WHERE u.usuario_id=:ID"
            );
            $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql;
        }

        protected function user_exists_model($email, $username, $id){
            $sql = $this->conectar()->prepare(
                "SELECT usuario_id FROM usuario
                WHERE (usuario_email=:Email OR usuario_username=:Username) AND usuario_id!=:ID
                LIMIT 1"
            );
            $sql->bindParam(":Email", $email);
            $sql->bindParam(":Username", $username);
            $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql;
        }

        protected function active_role_model($id){
            $sql = $this->conectar()->prepare(
                "SELECT rol_id FROM rol
                WHERE rol_id=:ID AND rol_estatus=1
                    AND rol_descripcion IN ('Administrador', 'Director', 'Administrativo')"
            );
            $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql;
        }

        protected function role_description_model($id){
            $sql = $this->conectar()->prepare(
                "SELECT rol_descripcion FROM rol WHERE rol_id=:ID AND rol_estatus=1 LIMIT 1"
            );
            $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
            $sql->execute();
            return $sql->fetchColumn();
        }

        protected function update_user_status_model($id, $status){
            $sql = $this->conectar()->prepare("UPDATE usuario SET usuario_estatus=:Estatus WHERE usuario_id=:ID");
            $sql->bindParam(":Estatus", $status, PDO::PARAM_INT);
            $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql;
        }

        protected function data_user_model($type, $id){
            if($type == "Only"){
                $sql = $this->conectar()->prepare("SELECT * FROM usuario WHERE usuario_id=:ID");
                $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            }elseif($type == "Count"){
                $sql = $this->conectar()->prepare("SELECT usuario_id FROM usuario WHERE usuario_id!=1");
            }elseif($type == "All"){
                $sql = $this->conectar()->prepare("SELECT * FROM usuario WHERE usuario_estatus=1 ORDER BY usuario_id DESC");
            }
            $sql->execute();
            return $sql;
        }
    }