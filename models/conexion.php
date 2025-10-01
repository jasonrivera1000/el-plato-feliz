<?php

    class conectar{

        public static function conectando(){

            $alta = new PDO("mysql:host=localhost; dbname=restaurante", "root", "");

            return $alta;

        }

    }

    $c = new conectar();
    $c->conectando();



?>