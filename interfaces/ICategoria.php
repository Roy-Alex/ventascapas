<?php
    require_once '../entidades/Categoria.php';
    interface ICategoria {
        public function cargar();
        public function guardar(Categoria $categoria);
        public function borrar(Categoria $categoria);
        public function modificar(Categoria $categoria);
    }
?>