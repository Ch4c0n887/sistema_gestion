<?php
    require_once __DIR__ . "/mainModel.php";

    /*------------ Modelo de login ------------------*/
    class loginModel extends mainModel{
        protected static function authenticate_user_model($data){
            $connection = self::conectar();
            $connection->beginTransaction();

            try{
                $sql = $connection->prepare(
                    "SELECT u.usuario_id, u.usuario_nombre, u.usuario_apellido, u.usuario_rol,
                            u.usuario_username, u.usuario_password, u.usuario_estatus,
                            u.usuario_intentos_fallidos, u.usuario_bloqueado, r.rol_descripcion
                    FROM usuario u
                    INNER JOIN rol r ON r.rol_id=u.usuario_rol AND r.rol_estatus=1
                    WHERE u.usuario_username=:Username
                    LIMIT 1
                    FOR UPDATE"
                );
                $sql->bindParam(":Username", $data['username']);
                $sql->execute();
                $user = $sql->fetch(PDO::FETCH_ASSOC);

                if(!$user || (int)$user['usuario_estatus'] !== 1){
                    $connection->commit();
                    return ["status" => "invalid"];
                }

                if((int)$user['usuario_bloqueado'] === 1){
                    $connection->commit();
                    return ["status" => "blocked"];
                }

                if(hash_equals((string)$user['usuario_password'], (string)$data['password'])){
                    $resetAttempts = $connection->prepare(
                        "UPDATE usuario SET usuario_intentos_fallidos=0 WHERE usuario_id=:ID"
                    );
                    $resetAttempts->bindValue(":ID", (int)$user['usuario_id'], PDO::PARAM_INT);
                    $resetAttempts->execute();
                    $connection->commit();
                    $user["status"] = "authenticated";
                    return $user;
                }

                $attempts = (int)$user['usuario_intentos_fallidos'] + 1;
                $locked = $attempts >= 4 ? 1 : 0;
                $updateAttempts = $connection->prepare(
                    "UPDATE usuario
                    SET usuario_intentos_fallidos=:Attempts, usuario_bloqueado=:Locked
                    WHERE usuario_id=:ID"
                );
                $updateAttempts->bindValue(":Attempts", $attempts, PDO::PARAM_INT);
                $updateAttempts->bindValue(":Locked", $locked, PDO::PARAM_INT);
                $updateAttempts->bindValue(":ID", (int)$user['usuario_id'], PDO::PARAM_INT);
                $updateAttempts->execute();
                $connection->commit();

                return [
                    "status" => $locked ? "blocked" : "invalid",
                    "attempts_remaining" => max(0, 4 - $attempts)
                ];
            }catch(Throwable $exception){
                if($connection->inTransaction()){
                    $connection->rollBack();
                }
                throw $exception;
            }
        }
    }