<?php
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    if ($_GET) {
        $cat = new Categoria();
        $cat->setIdCategoria($_GET['idcat']);
        $log =new LCategoria();
        $log->borrar($cat);
        header('location: cargarcategorias.php');
    }
?>