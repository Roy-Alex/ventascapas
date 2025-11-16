<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document de guardar</title>
    <link rel="stylesheet" href="../css/estilosG.css">
</head>
<body>
    <div>
        <h1>Insercion de Clientes</h1>
        <hr>
        <form action="" method="post">
            <h3>Nombres:</h3>
            <input type="text" name="txtNom" placeHolder="Ingrese Nombres">
            <h3>Apellidos:</h3>
            <input type="text" name="txtApe" placeHolder="Ingrese Apellidos">
            <h3>DNI:</h3>
            <input type="text" name="txtDni" placeHolder="Ingrese DNI">
            <br>
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    require_once '../logica/LCliente.php';
    if($_POST){
        $cli = new Cliente();
        $cli->setNombres($_POST['txtNom']);
        $cli->setApellidos($_POST['txtApe']);
        $cli->setDni($_POST['txtDni']);
        $log = new LCliente();
        $log->guardar($cli);
        header('location: cargarclientes.php');
    }
?>