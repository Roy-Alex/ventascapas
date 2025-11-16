<?php
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    require_once '../logica/LCliente.php';
    if ($_GET) {
        $cli = new Cliente();
        $cli->setIdCliente($_GET['idcli']);
        $log = new LCliente();
        $log->borrar($cli);
        header('location: cargarclientes.php');
    }
?>