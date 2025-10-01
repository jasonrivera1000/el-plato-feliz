<?php
    class cargaTemplate{

        public function mostrartemplate(){
            include "views/template.php";
        }

        public function mostrarEnlace(){
            if(isset($_GET["action"])){
                  $enlace = $_GET["action"];
            }else{
                $enlace = "index";
            }
          
            
            $respuesta = manejoPagina::mostrarpagina($enlace);

            include $respuesta;
        }

    }


?>