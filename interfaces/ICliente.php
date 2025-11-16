<?php 
    require_once '../entidades/Cliente.php';
    interface IFamilia{
        public function cargar();
        public function guardar(Cliente $cliente);
        public function borrar(Cliente $cliente);
        public function modificar(Cliente $cliente);
    }
?>