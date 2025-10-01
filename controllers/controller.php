<?php

    class manipularController{

        public function cargarTemplate(){
            include "views/template.php";
        }

        public function recibirInformacion(){
            if(isset($_POST["usuario"])){
                $manejarInformacion = array("usuario"=>$_POST["usuario"],
                    "password"=>$_POST["password"],
                    "email"=>$_POST["email"]);
                $respuesta = ManipularModelo::recibirModelo($manejarInformacion, "usuarios");

                  header("Location:../../index.php");
               
            }
        }

        public function recibirLogueo(){
            if(isset($_POST["usuario"])){
                $logueoInformacion = array("usuario"=>$_POST["usuario"], "password"=>$_POST["password"]);

                $respuesta = manipularLogueo::recibirLogueo($logueoInformacion, "usuarios");

                if($respuesta["usuario"]== $_POST["usuario"] && $respuesta["password"] == $_POST["password"]){

                    header("Location:proyecto6/index.php?action = inicio");
                }else{
                    header("Location:views/modules/registro.php");
                }
            }

        }

     
    }


?>