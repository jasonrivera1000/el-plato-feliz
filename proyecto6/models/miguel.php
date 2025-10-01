<?php
    class manejoPagina{

        public static function mostrarpagina($enlace){
            if($enlace == "inicio" ||
                $enlace == "galeria" ||
                $enlace == "nosotros" ||
                $enlace == "servicios"){
                    $nombrePagina = "views/modules/".$enlace.".php";

            }elseif($enlace=="index"){
                $nombrePagina = "views/modules/inicio.php";
            }
            return $nombrePagina;
        }

        
        public static function obtenerImagenes(){

            $imagenes = array();

            
            $projectRoot = realpath(__DIR__ . '/..'); 
            $candidates = array();

            if($projectRoot && is_dir($projectRoot)){
               
                $candidates[] = array('disk' => $projectRoot, 'public' => 'proyecto6/');
                
                $candidates[] = array('disk' => $projectRoot . DIRECTORY_SEPARATOR . 'img', 'public' => 'proyecto6/img/');
                
                $candidates[] = array('disk' => $projectRoot . DIRECTORY_SEPARATOR . 'images', 'public' => 'proyecto6/images/');
            }

           
            $rootImg = realpath(__DIR__ . '/../../img');
            if($rootImg && is_dir($rootImg)){
                $candidates[] = array('disk' => $rootImg, 'public' => 'img/');
            }

            
            foreach($candidates as $cand){
                $disk = $cand['disk'];
                $pub = $cand['public'];
                if(!$disk || !is_dir($disk)) continue;
                $files = scandir($disk);
                foreach($files as $f){
                    if(in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), array('jpg','jpeg','png','gif'))){
                        $imagenes[] = $pub . $f; 
                    }
                }
            }

           
            if(empty($imagenes)){
                return array('proyecto6/helado.jpg', 'proyecto6/carne.jpg', 'proyecto6/pollo.jpg', 'proyecto6/1.jpg');
            }

            $imagenes = array_values(array_unique($imagenes));
            return $imagenes;
        }

      
        public static function obtenerImagenesConMeta(){
            $items = array();

            
            $files = self::obtenerImagenes(); 

            
            $defaults = array(
                'helado.jpg'  => array('title'=>'Helado', 'price'=>'2.50', 'description'=>'Helado artesanal, cremoso y delicioso.', 'order'=>1),
                'carne.jpg'  => array('title'=>'Carne',  'price'=>'8.99', 'description'=>'Carne a la parrilla, jugosa y sabrosa.', 'order'=>2),
                'pollo.jpg'  => array('title'=>'Pollo',  'price'=>'6.50', 'description'=>'Pollo asado con especias caseras.', 'order'=>3),
                '1.jpg'      => array('title'=>'Ensalada', 'price'=>'4.00', 'description'=>'Ensalada fresca de la casa.', 'order'=>4),
                
            );

            $i = 1;
            foreach($files as $f){
                $meta = array('file'=>$f, 'title'=>pathinfo($f, PATHINFO_FILENAME), 'price'=>'Consultar', 'description'=>'', 'order'=>$i);

                
                if(isset($defaults[$f])){
                    $meta['title'] = $defaults[$f]['title'];
                    $meta['price'] = $defaults[$f]['price'];
                    $meta['description'] = $defaults[$f]['description'];
                    $meta['order'] = $defaults[$f]['order'];
                }

                $items[] = $meta;
                $i++;
            }

          
            usort($items, function($a, $b){
                return $a['order'] <=> $b['order'];
            });

            return $items;
        }
    }
?>