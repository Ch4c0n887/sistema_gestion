<?php
    require_once __DIR__ . "/mainModel.php";

    /*------------ Modelo de login ------------------*/
    class loginModel extends mainModel{
        protected static function log_in_model($data){
            $sql = self::conectar()->prepare(
                "SELECT * FROM usuario
                WHERE usuario_username=:Username
                    AND usuario_password=:Password
                    AND usuario_estatus=1
                LIMIT 1"
            );
            $sql->bindParam(":Username", $data['username']);
            $sql->bindParam(":Password", $data['password']);
            $sql->execute();
            return $sql;
        }
    }