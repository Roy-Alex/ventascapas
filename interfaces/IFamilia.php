<?php
    require_once '../entidades/Familia.php';
    interface IFamilia{
        //Definimos nuestras firmas de métodos
        public function cargar();
        public function guardar(Familia $familia);
        //se agrego este metodo de borrar
        public function borrar(Familia $familia);
        //se agrego este metodo de modificar
        public function modificar(Familia $familia);
    }
?>