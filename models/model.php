<?php
    require_once "conexion.php";

    class ManipularModelo extends conectar{
        public static function recibirModelo($manejarInformacion, $tabla){
            $stmt= conectar::conectando()->prepare("INSERT INTO $tabla(usuario, password, email) VALUES (:usuario, :password, :email)");
            $stmt->bindParam(":usuario",$manejarInformacion["usuario"],PDO::PARAM_STR);
            $stmt->bindParam(":password",$manejarInformacion["password"],PDO::PARAM_STR);
            $stmt->bindParam(":email",$manejarInformacion["email"],PDO::PARAM_STR);
            $stmt->execute();
             return $stmt->fetch();
        }

    }

    class manipularLogueo extends conectar{
        public static function recibirLogueo($logueoInformacion, $tabla){

            $stmt = conectar::conectando()->prepare("SELECT usuario, password FROM $tabla WHERE :usuario = usuario");

            $stmt->bindParam(":usuario",$logueoInformacion["usuario"],PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetch();

        }
    }



?>