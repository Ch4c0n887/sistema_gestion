<?php
    require_once __DIR__ . '/mainModel.php';

    /*------------ Modelo de usuario ------------------*/
    class userModel extends mainModel{

        protected function obtener_roles_model(){
            $sql = $this->conectar()->prepare("SELECT rol_id, rol_descripcion FROM rol WHERE rol_estatus=1 ORDER BY rol_descripcion ASC");
            $sql->execute();
            return $sql;
        }

        protected function add_user_model($data){
            $db = $this->conectar();
            try {
                $sql = $db->prepare(
                    "INSERT INTO usuario(usuario_nombre,usuario_apellido,usuario_email,usuario_telefono,usuario_rol,usuario_username,usuario_password,usuario_estatus)
                    VALUES(:Nombre,:Apellido,:Email,:Telefono,:Rol,:Username,:Password,:Estatus)"
                );
                $sql->bindParam(":Nombre", $data['Nombre']);
                $sql->bindParam(":Apellido", $data['Apellido']);
                $sql->bindParam(":Email", $data['Email']);
                $sql->bindParam(":Telefono", $data['Telefono']);
                $sql->bindParam(":Rol", $data['Rol'], PDO::PARAM_INT);
                $sql->bindParam(":Username", $data['Username']);
                $sql->bindParam(":Password", $data['Password']);
                $sql->bindParam(":Estatus", $data['Estatus'], PDO::PARAM_INT);
                $sql->execute();
                return $sql;
            } catch (PDOException $e) {
                /* Si la tabla en BD aun tiene la columna usuario_equipo sin valor por defecto */
                if(strpos($e->getMessage(), 'usuario_equipo') !== false){
                    $equipoDefault = 1;
                    try {
                        $q = $db->query("SELECT equipo_id FROM equipo LIMIT 1");
                        if($q && ($row = $q->fetch(PDO::FETCH_ASSOC))){
                            $equipoDefault = (int)$row['equipo_id'];
                        }
                    } catch (Throwable $ignore) {}

                    $sql = $db->prepare(
                        "INSERT INTO usuario(usuario_nombre,usuario_apellido,usuario_email,usuario_telefono,usuario_rol,usuario_equipo,usuario_username,usuario_password,usuario_estatus)
                        VALUES(:Nombre,:Apellido,:Email,:Telefono,:Rol,:Equipo,:Username,:Password,:Estatus)"
                    );
                    $sql->bindParam(":Nombre", $data['Nombre']);
                    $sql->bindParam(":Apellido", $data['Apellido']);
                    $sql->bindParam(":Email", $data['Email']);
                    $sql->bindParam(":Telefono", $data['Telefono']);
                    $sql->bindParam(":Rol", $data['Rol'], PDO::PARAM_INT);
                    $sql->bindParam(":Equipo", $equipoDefault, PDO::PARAM_INT);
                    $sql->bindParam(":Username", $data['Username']);
                    $sql->bindParam(":Password", $data['Password']);
                    $sql->bindParam(":Estatus", $data['Estatus'], PDO::PARAM_INT);
                    $sql->execute();
                    return $sql;
                }
                throw $e;
            }
        }

        protected function update_user_model($data){
            $passwordSql = isset($data['Password']) ? ", usuario_password=:Password" : "";
            $sql = $this->conectar()->prepare(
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
            $sql->bindParam(":ID", $data['ID'], PDO::PARAM_INT);
            $sql->bindParam(":Nombre", $data['Nombre']);
            $sql->bindParam(":Apellido", $data['Apellido']);
            $sql->bindParam(":Email", $data['Email']);
            $sql->bindParam(":Telefono", $data['Telefono']);
            $sql->bindParam(":Rol", $data['Rol'], PDO::PARAM_INT);
            $sql->bindParam(":Username", $data['Username']);
            $sql->bindParam(":Estatus", $data['Estatus'], PDO::PARAM_INT);
            if(isset($data['Password'])){
                $sql->bindParam(":Password", $data['Password']);
            }
            $sql->execute();
            return $sql;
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

        protected function delete_user_model($id){
            $sql = $this->conectar()->prepare("DELETE FROM usuario WHERE usuario_id=:ID");
            $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql;
        }

        protected function list_users_model(){
            $sql = $this->conectar()->prepare(
                "SELECT u.usuario_id, u.usuario_nombre, u.usuario_apellido, u.usuario_email, u.usuario_telefono, u.usuario_rol, u.usuario_username, u.usuario_estatus, r.rol_descripcion
                FROM usuario u
                LEFT JOIN rol r ON r.rol_id=u.usuario_rol
                ORDER BY u.usuario_id DESC"
            );
            $sql->execute();
            return $sql;
        }

        protected function user_metrics_model(){
            $sql = $this->conectar()->prepare(
                "SELECT COUNT(*) AS total,
                        SUM(CASE WHEN usuario_estatus=1 THEN 1 ELSE 0 END) AS activos,
                        SUM(CASE WHEN usuario_estatus=0 THEN 1 ELSE 0 END) AS inactivos,
                        (SELECT COUNT(*) FROM rol WHERE rol_estatus=1) AS roles
                FROM usuario"
            );
            $sql->execute();
            return $sql;
        }

        protected function get_user_model($id){
            $sql = $this->conectar()->prepare(
                "SELECT u.usuario_id, u.usuario_nombre, u.usuario_apellido, u.usuario_email, u.usuario_telefono, u.usuario_rol, u.usuario_username, u.usuario_estatus, r.rol_descripcion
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
            $sql = $this->conectar()->prepare("SELECT rol_id FROM rol WHERE rol_id=:ID AND rol_estatus=1");
            $sql->bindParam(":ID", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql;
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